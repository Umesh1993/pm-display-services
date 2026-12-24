<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Services\ResourceService;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function __construct(private ResourceService $resources) {}

    public function index(string $resource)
    {
        $config = $this->resources->config($resource);
        $query = $config['model']::query();
        if (isset($config['fields']['sort_order'])) {
            $query->orderBy('sort_order');
        }
        if ($resource === 'projects') {
            $query->with('images');
        }

        return view('admin.resource.index', ['resource' => $resource, 'config' => $config, 'records' => $query->orderByDesc('id')->paginate(50)]);
    }

    public function create(string $resource)
    {
        $config = $this->resources->config($resource);
        $record = new $config['model'];
        $record->is_active = true;

        return $this->form($resource, $config, $record);
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->resources->config($resource);

        return $this->form($resource, $config, $config['model']::findOrFail($id));
    }

    public function store(Request $request, string $resource)
    {
        $record = $this->resources->save($resource, $request);

        // A new project goes straight to its edit screen so images can be added.
        $next = $resource === 'projects'
            ? redirect()->route('admin.resource.edit', [$resource, $record->id])
            : redirect()->route('admin.resource.index', $resource);

        return $next->with('status', 'Saved.');
    }

    public function update(Request $request, string $resource, int $id)
    {
        $config = $this->resources->config($resource);
        $this->resources->save($resource, $request, $config['model']::findOrFail($id));

        return back()->with('status', 'Saved.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $config = $this->resources->config($resource);
        $this->resources->delete($resource, $request, $config['model']::findOrFail($id));

        return redirect()->route('admin.resource.index', $resource)->with('status', 'Deleted.');
    }

    public function reorder(Request $request, string $resource)
    {
        $config = $this->resources->config($resource);
        abort_unless(isset($config['fields']['sort_order']), 404);
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => 'integer'])['ids'];
        $offset = (int) $request->input('offset', 0);
        foreach ($ids as $position => $id) {
            $config['model']::whereKey($id)->update(['sort_order' => $offset + $position]);
        }

        return response()->json(['success' => true]);
    }

    private function form(string $resource, array $config, $record)
    {
        $options = [];
        foreach ($config['fields'] as $name => $field) {
            if ($field[0] !== 'select') {
                continue;
            }
            $source = $field[3];
            if (is_array($source)) {
                $options[$name] = $source;
            } else {
                $label = str_ends_with($source, 'Project') ? 'title' : 'name';
                $options[$name] = $source::orderBy($label)->pluck($label, 'id')->all();
            }
        }

        return view('admin.resource.form', [
            'resource' => $resource, 'config' => $config, 'record' => $record, 'options' => $options,
            'permissions' => $resource === 'roles' ? Permission::orderBy('name')->pluck('name') : collect(),
        ]);
    }
}
