<div id="enquiry" class="enquiry">
    @if (session('enquiry_sent'))
        <div class="success" role="status">
            <h3>Thank you. Your enquiry has reached us.</h3>
            <p>Reference number #{{ session('enquiry_sent') }}. We will contact you soon.</p>
            @if ($settings['whatsapp'])
                <a class="btn btn-gold" target="_blank" rel="noopener" href="https://wa.me/{{ $settings['whatsapp'] }}?text={{ rawurlencode('Hello, I just sent enquiry #'.session('enquiry_sent').'.') }}">Continue on WhatsApp</a>
            @endif
        </div>
    @endif
    <form method="post" action="{{ route('enquiry') }}" enctype="multipart/form-data">
        @csrf
        @if ($errors->any())<div class="errors" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        @if (! empty($enquiryProject))<input type="hidden" name="project_id" value="{{ $enquiryProject }}">@endif
        <label>Name *<input name="name" value="{{ old('name') }}" required></label>
        <label>Mobile number *<input name="mobile" type="tel" value="{{ old('mobile') }}" required></label>
        <label>Email<input name="email" type="email" value="{{ old('email') }}"></label>
        <label>Event type
            <select name="event_type"><option value="">Select</option>
                @foreach (config('admin.events') as $event)<option @selected(old('event_type') === $event)>{{ $event }}</option>@endforeach
            </select>
        </label>
        <label>Event date<input name="event_date" type="date" min="{{ date('Y-m-d') }}" value="{{ old('event_date') }}"></label>
        <label>Event location<input name="event_location" value="{{ old('event_location') }}"></label>
        <label>Required display<input name="required_display" value="{{ old('required_display', $display ?? '') }}"></label>
        <label>Approximate guests<input name="guest_count" type="number" min="1" value="{{ old('guest_count') }}"></label>
        <label class="full">Custom requirement<textarea name="message" rows="4">{{ old('message') }}</textarea></label>
        <label class="full">Reference image (optional, max 5 MB)<input type="file" name="reference_image" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn btn-gold full">Send enquiry</button>
    </form>
</div>
