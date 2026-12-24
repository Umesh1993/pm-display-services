@extends('layouts.admin')
@section('title', 'Enquiry #'.$enquiry->id)
@section('content')
    <div class="panel">
        <dl class="details">
            @foreach ([
                'Name' => $enquiry->name, 'Mobile' => $enquiry->mobile, 'Email' => $enquiry->email,
                'Event type' => $enquiry->event_type, 'Event date' => $enquiry->event_date?->format('d M Y'),
                'Location' => $enquiry->event_location, 'Required display' => $enquiry->required_display,
                'Project' => $enquiry->project?->title, 'Guests' => $enquiry->guest_count, 'Message' => $enquiry->message,
            ] as $label => $value)
                <dt>{{ $label }}</dt><dd>{{ $value ?: '-' }}</dd>
            @endforeach
            @foreach ($enquiry->attachments as $attachment)
                <dt>Reference image</dt><dd><a href="{{ route('admin.enquiries.attachment', $attachment) }}">Download {{ $attachment->original_name }}</a></dd>
            @endforeach
        </dl>
        <p><a class="btn btn-dark" href="tel:{{ $enquiry->mobile }}">Call</a>
            @php($digits = preg_replace('/\D/', '', $enquiry->mobile))
            <a class="btn btn-gold" target="_blank" rel="noopener" href="https://wa.me/{{ strlen($digits) === 10 ? '91'.$digits : $digits }}">WhatsApp</a></p>
    </div>
    <form method="post" action="{{ route('admin.enquiries.update', $enquiry) }}" class="panel">
        @csrf @method('PUT')
        <label>Status
            <select name="status">@foreach (['new', 'contacted', 'quoted', 'confirmed', 'closed'] as $status)<option value="{{ $status }}" @selected($enquiry->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select>
        </label>
        <label>Private notes<textarea name="admin_notes" rows="4">{{ $enquiry->admin_notes }}</textarea></label>
        <button class="btn btn-gold">Save</button>
    </form>
    <form method="post" action="{{ route('admin.enquiries.destroy', $enquiry) }}" data-confirm="Delete this enquiry permanently?">
        @csrf @method('DELETE')<button class="link danger">Delete enquiry</button>
    </form>
@endsection
