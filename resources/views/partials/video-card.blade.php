<figure class="video">
    @if ($video->youtubeId())
        <button type="button" data-youtube="{{ $video->youtubeId() }}" aria-label="Play {{ $video->title }}">
            @include('partials.media', ['url' => $video->thumbnailUrl(), 'alt' => $video->title])
            <span class="play"></span>
        </button>
    @else
        <video controls preload="none" playsinline src="{{ $video->fileUrl() }}" @if ($video->thumbnailUrl()) poster="{{ $video->thumbnailUrl() }}" @endif></video>
    @endif
    <figcaption><strong>{{ $video->title }}</strong><span>{{ $video->type }}</span></figcaption>
</figure>
