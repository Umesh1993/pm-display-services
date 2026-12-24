@extends('layouts.admin')
@section('title', ($record->exists ? 'Edit: ' : 'Add: ').$config['label'])
@section('content')
    <form method="post" enctype="multipart/form-data" class="panel"
          action="{{ $record->exists ? route('admin.resource.update', [$resource, $record->id]) : route('admin.resource.store', $resource) }}">
        @csrf
        @if ($record->exists) @method('PUT') @endif

        @foreach ($config['fields'] as $name => $field)
            @php([$type, $label] = $field)
            @php($value = old($name, $type === 'password' ? '' : $record->$name))
            @if ($type === 'checkbox')
                <label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked($value)> {{ $label }}</label>
            @elseif ($type === 'permissions')
                <fieldset><legend>{{ $label }}</legend>
                    @foreach ($permissions as $permission)
                        <label class="check"><input type="checkbox" name="permissions[]" value="{{ $permission }}" @checked($record->exists && $record->permissions->contains('name', $permission))> {{ ucfirst($permission) }}</label>
                    @endforeach
                </fieldset>
            @elseif ($type === 'textarea')
                <label>{{ $label }}<textarea name="{{ $name }}" rows="5">{{ $value }}</textarea></label>
            @elseif ($type === 'select')
                <label>{{ $label }}
                    <select name="{{ $name }}"><option value="">Choose</option>
                        @foreach ($options[$name] as $key => $text)<option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $text }}</option>@endforeach
                    </select>
                </label>
            @elseif ($type === 'image' || $type === 'video')
                <label>{{ $label }}</label>
                @if ($record->$name)
                    @if ($type === 'image')
                        <img src="{{ \App\Services\MediaService::url($record->$name) }}" alt="" class="current">
                    @else
                        <video src="{{ \App\Services\MediaService::url($record->$name) }}" class="current" controls preload="metadata"></video>
                    @endif
                    <label class="check"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove current file</label>
                @endif
                <div class="dropzone" data-dropzone>
                    <p>Drag and drop, or click to choose</p>
                    <input type="file" name="{{ $name }}" accept="{{ $type === 'image' ? 'image/jpeg,image/png,image/webp' : 'video/mp4,video/webm' }}">
                    <div class="previews"></div>
                </div>
            @else
                <label>{{ $label }}<input type="{{ $type }}" name="{{ $name }}" value="{{ $value }}"></label>
            @endif
        @endforeach

        <button class="btn btn-gold">Save</button>
        <a href="{{ route('admin.resource.index', $resource) }}">Back to list</a>
    </form>

    @if ($resource === 'projects' && $record->exists)
        <form method="post" action="{{ route('admin.images.store', $record) }}" enctype="multipart/form-data" class="panel">
            @csrf
            <h2>Add project photos</h2>
            <div class="dropzone" data-dropzone>
                <p>Drag and drop images here, or click to choose (up to 20)</p>
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>
                <div class="previews"></div>
            </div>
            <button class="btn btn-dark">Upload</button>
        </form>

        @if ($record->images->isNotEmpty())
            <form method="post" action="{{ route('admin.images.update', $record) }}" enctype="multipart/form-data" class="panel">
                @csrf @method('PUT')
                <h2>Project photos</h2>
                <p class="muted">Drag the cards to reorder, then save. Choose one as the cover.</p>
                <div class="image-grid" data-sortable>
                    @foreach ($record->images as $image)
                        <div class="image-card" draggable="true" data-id="{{ $image->id }}">
                            <img src="{{ $image->imageUrl() }}" alt="">
                            <input name="items[{{ $image->id }}][title]" value="{{ $image->title }}" placeholder="Title / alt text">
                            <select name="items[{{ $image->id }}][type]">
                                @foreach (['normal' => 'Normal', 'before' => 'Before', 'after' => 'After'] as $key => $text)<option value="{{ $key }}" @selected($image->type === $key)>{{ $text }}</option>@endforeach
                            </select>
                            <label class="check"><input type="radio" name="featured" value="{{ $image->id }}" @checked($image->is_featured)> Cover photo</label>
                            <label class="check"><input type="checkbox" name="items[{{ $image->id }}][is_active]" value="1" @checked($image->is_active)> Active</label>
                            <label>Replace<input type="file" name="items[{{ $image->id }}][file]" accept="image/jpeg,image/png,image/webp"></label>
                            <button class="link danger" form="delete-image-{{ $image->id }}">Delete</button>
                        </div>
                    @endforeach
                </div>
                <button class="btn btn-gold">Save photos</button>
            </form>
            @foreach ($record->images as $image)
                <form id="delete-image-{{ $image->id }}" method="post" action="{{ route('admin.images.destroy', $image) }}" data-confirm="Delete this photo?">@csrf @method('DELETE')</form>
            @endforeach
        @endif
    @endif
@endsection
