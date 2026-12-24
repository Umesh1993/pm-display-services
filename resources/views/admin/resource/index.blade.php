@extends('layouts.admin')
@section('title', $config['label'])
@section('content')
    <p><a class="btn btn-gold" href="{{ route('admin.resource.create', $resource) }}">Add new</a></p>

    @if ($resource === 'gallery')
        <form method="post" action="{{ route('admin.gallery.bulk') }}" enctype="multipart/form-data" class="panel">
            @csrf
            <h2>Upload many photos at once</h2>
            <div class="dropzone" data-dropzone>
                <p>Drag and drop images here, or click to choose (up to 20)</p>
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required>
                <div class="previews"></div>
            </div>
            <div class="row">
                <label>Gallery category
                    <select name="gallery_category_id"><option value="">None</option>
                        @foreach (\App\Models\GalleryCategory::orderBy('name')->get() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Event type
                    <select name="event_type"><option value="">None</option>
                        @foreach (config('admin.events') as $event)<option>{{ $event }}</option>@endforeach
                    </select>
                </label>
            </div>
            <button class="btn btn-dark">Upload</button>
        </form>
    @endif

    <div class="panel">
        @if (isset($config['fields']['sort_order']))<p class="muted">Drag rows to change the display order.</p>@endif
        <div class="table-wrap"><table>
            <thead><tr>@foreach ($config['columns'] as $column)<th>{{ str($column)->replace('_', ' ')->title() }}</th>@endforeach<th></th></tr></thead>
            <tbody @if (isset($config['fields']['sort_order'])) data-sortable="{{ route('admin.resource.reorder', $resource) }}" data-offset="{{ ($records->currentPage() - 1) * $records->perPage() }}" @endif>
                @forelse ($records as $record)
                    <tr data-id="{{ $record->id }}" draggable="{{ isset($config['fields']['sort_order']) ? 'true' : 'false' }}">
                        @foreach ($config['columns'] as $column)
                            <td>
                                @if (in_array($column, ['image', 'thumbnail', 'cover']))
                                    @php($url = $column === 'cover' ? $record->coverUrl() : ($column === 'thumbnail' ? $record->thumbnailUrl() : $record->imageUrl()))
                                    @if ($url)<img src="{{ $url }}" alt="" class="thumb">@else<span class="muted">None</span>@endif
                                @elseif (str_starts_with($column, 'is_'))
                                    <span @class(['tag', 'off' => ! $record->$column])>{{ $record->$column ? 'Yes' : 'No' }}</span>
                                @else
                                    {{ str($record->$column)->limit(60) }}
                                @endif
                            </td>
                        @endforeach
                        <td class="actions">
                            <a href="{{ route('admin.resource.edit', [$resource, $record->id]) }}">Edit</a>
                            <form method="post" action="{{ route('admin.resource.destroy', [$resource, $record->id]) }}" data-confirm="Delete this item permanently?">
                                @csrf @method('DELETE')<button class="link danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="muted">Nothing here yet. Use "Add new".</td></tr>
                @endforelse
            </tbody>
        </table></div>
        {{ $records->links() }}
    </div>
@endsection
