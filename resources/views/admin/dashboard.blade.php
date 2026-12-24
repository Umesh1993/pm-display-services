@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <div class="stats">
        @foreach ($stats as $label => $value)
            <div class="panel stat"><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
        @endforeach
    </div>
    @if ($recent->isNotEmpty())
        <div class="panel">
            <h2>Latest enquiries</h2>
            <div class="table-wrap"><table>
                @foreach ($recent as $enquiry)
                    <tr>
                        <td><a href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->name }}</a></td>
                        <td>{{ $enquiry->mobile }}</td>
                        <td>{{ $enquiry->event_type }}</td>
                        <td><span class="tag">{{ $enquiry->status }}</span></td>
                        <td>{{ $enquiry->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </table></div>
        </div>
    @endif
@endsection
