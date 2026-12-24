<?php

namespace App\Models;

use App\Services\MediaService;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use Concerns\Ordered;

    protected $table = 'project_videos';
    protected $guarded = ['id'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function fileUrl(): ?string
    {
        return MediaService::url($this->file);
    }

    public function youtubeId(): ?string
    {
        preg_match('~(?:v=|youtu\.be/|shorts/|embed/)([A-Za-z0-9_-]{11})~', (string) $this->youtube_url, $m);

        return $m[1] ?? null;
    }

    public function thumbnailUrl(): ?string
    {
        if ($this->thumbnail) {
            return MediaService::url($this->thumbnail);
        }

        return $this->youtubeId() ? "https://i.ytimg.com/vi/{$this->youtubeId()}/hqdefault.jpg" : null;
    }
}
