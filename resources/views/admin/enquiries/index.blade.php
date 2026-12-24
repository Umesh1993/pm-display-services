@extends('layouts.admin')
@section('title', 'Enquiries')
@section('content')
    <p class="chips">
        <a href="{{ route('admin.enquiries.index') }}">All</a>
        @foreach (['new', 'contacted', 'quoted', 'confirmed', 'closed'] as $status)
            <a href="{{ route('admin.enquiries.index', ['status' => $status]) }}" @class(['on' => request('status') === $status])>{{ ucfirst($status) }}</a>
        @endforeach
    </p>
    <div class="panel">
        <div class="table-wrap"><table>
            <thead><tr><th>Name</th><th>Mobile</th><th>Event</th><th>Event date</th><th>Status</th><th>Received</th></tr></thead>
            @forelse ($enquiries as $enquiry)
                <tr>
                    <td><a href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->name }}</a></td>
                    <td>{{ $enquiry->mobile }}</td>
                    <td>{{ $enquiry->event_type }}</td>
                    <td>{{ $enquiry->event_date?->format('d M Y') }}</td>
                    <td><span class="tag">{{ $enquiry->status }}</span></td>
                    <td>{{ $enquiry->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">No enquiries yet.</td></tr>
            @endforelse
        </table></div>
        {{ $enquiries->links() }}
    </div>
@endsection
