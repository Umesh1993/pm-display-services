<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Validation and saving for every module listed in config/admin.php. */
class ResourceService
{
    public function __construct(private MediaService $media) {}

    public function config(string $resource): array
    {
        return config("admin.resources.$resource") ?? abort(404);
    }

    public function save(string $resource, Request $request, ?Model $record = null): Model
    {
        $config = $this->config($resource);
        $record ??= new $config['model'];
        $data = $request->validate($this->rules($resource, $config, $record));
        $this->guardAccess($resource, $request, $record, $data);

        $permissions = null;
        foreach ($config['fields'] as $name => $field) {
            [$type] = $field;

            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($type === 'permissions') {
                $permissions = $data[$name] ?? [];
                unset($data[$name]);
            } elseif ($type === 'password' && blank($data[$name] ?? null)) {
                unset($data[$name]);
            } elseif (in_array($type, ['image', 'video'])) {
                unset($data[$name]);
                if ($request->hasFile($name)) {
                    $this->media->delete($record->{$name});
                    $data[$name] = $type === 'image'
                        ? $this->media->storeImage($request->file($name), $resource)
                        : $this->media->storeFile($request->file($name), $resource);
                } elseif ($request->boolean("remove_$name") && ! in_array('required', $this->baseRules($field))) {
                    $this->media->delete($record->{$name});
                    $data[$name] = null;
                }
            }
        }

        if (array_key_exists('sort_order', $data)) {
            $data['sort_order'] ??= 0;
        }
        if (isset($config['slug_from']) && ! $record->exists) {
            $data['slug'] = $this->uniqueSlug($config['model'], $data[$config['slug_from']]);
        }

        $record->fill($data)->save();

        if ($permissions !== null) {
            $record->permissions()->sync(Permission::whereIn('name', $permissions)->pluck('id'));
        }

        return $record;
    }

    public function delete(string $resource, Request $request, Model $record): void
    {
        if ($record instanceof User && $record->is($request->user())) {
            throw ValidationException::withMessages(['delete' => 'You cannot delete your own account.']);
        }
        if ($record instanceof Role && User::where('role_id', $record->id)->exists()) {
            throw ValidationException::withMessages(['delete' => 'This role is still assigned to users.']);
        }

        if ($resource === 'projects') {
            $record->images->each(fn ($image) => $this->media->delete($image->image));
        }
        foreach ($this->config($resource)['fields'] as $name => $field) {
            if (in_array($field[0], ['image', 'video'])) {
                $this->media->delete($record->{$name});
            }
        }
        $record->delete();
    }

    private function baseRules(array $field): array
    {
        $rules = $field[2] ?? [];

        return is_array($rules) ? $rules : explode('|', $rules);
    }

    private function rules(string $resource, array $config, Model $record): array
    {
        $rules = [];
        foreach ($config['fields'] as $name => $field) {
            [$type] = $field;
            $base = array_values(array_filter($this->baseRules($field)));

            if ($type === 'image') {
                $required = in_array('required', $base) && ! $record->{$name} ? 'required' : 'nullable';
                $base = [$required, 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('media.image_max_kb'), 'dimensions:max_width=6000,max_height=6000'];
            } elseif ($type === 'video') {
                $base = ['nullable', 'mimetypes:video/mp4,video/webm', 'max:'.config('media.video_max_kb')];
            } elseif ($type === 'password' && ! $record->exists) {
                $base = ['required', 'min:10'];
            }
            $rules[$name] = $base ?: ['nullable'];
        }

        if ($resource === 'videos' && ! $record->file) {
            $rules['youtube_url'][] = 'required_without:file';
        }

        $table = $record->getTable();
        $unique = [
            'users' => 'email', 'roles' => 'name', 'seo' => 'page_key',
        ];
        if (isset($unique[$resource])) {
            $rules[$unique[$resource]][] = Rule::unique($table, $unique[$resource])->ignore($record->id);
        }
        if ($resource === 'sections') {
            $rules['key'][] = Rule::unique($table, 'key')->where('page_key', request('page_key'))->ignore($record->id);
        }

        return $rules;
    }

    /** Stops an admin from locking themselves out or granting rights they do not have. */
    private function guardAccess(string $resource, Request $request, Model $record, array $data): void
    {
        $user = $request->user();

        if ($resource === 'users' && $record->exists && $record->is($user)
            && ((int) $data['role_id'] !== (int) $user->role_id || ! $request->boolean('is_active'))) {
            throw ValidationException::withMessages(['role_id' => 'You cannot change your own role or disable yourself.']);
        }

        $granted = match ($resource) {
            'roles' => $data['permissions'] ?? [],
            'users' => Role::find($data['role_id'])->permissions->pluck('name')->all(),
            default => [],
        };
        foreach ($granted as $permission) {
            if (! $user->hasPermission($permission)) {
                throw ValidationException::withMessages(['permissions' => 'You cannot grant a permission you do not have.']);
            }
        }
        if ($resource === 'roles' && $record->exists && $record->id === $user->role_id) {
            throw ValidationException::withMessages(['name' => 'You cannot edit your own role.']);
        }
        if ($record instanceof User && $record->exists && ! $record->is($user)) {
            $missing = $record->role?->permissions->pluck('name')->contains(fn ($p) => ! $user->hasPermission($p));
            if ($missing) {
                throw ValidationException::withMessages(['role_id' => 'This user has more access than you.']);
            }
        }
    }

    private function uniqueSlug(string $model, string $value): string
    {
        $base = Str::slug($value) ?: Str::lower(Str::random(8));
        $slug = $base;
        for ($i = 2; $model::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
