@extends('layouts.admin')
@section('title', 'Website Settings')
@section('content')
    <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="panel">
        @csrf @method('PUT')
        @foreach ($fields as $key => [$label, $type])
            <label>{{ $label }}
                @if ($type === 'textarea')
                    <textarea name="{{ $key }}" rows="3">{{ old($key, $values[$key]) }}</textarea>
                @elseif ($type === 'image')
                    @if ($values[$key])<img src="{{ \App\Services\MediaService::url($values[$key]) }}" alt="" class="current">@endif
                    <input type="file" name="{{ $key }}" accept="image/png,image/jpeg,image/webp">
                @else
                    <input type="{{ $type }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}">
                @endif
            </label>
        @endforeach
        <button class="btn btn-gold">Save settings</button>
    </form>
@endsection
