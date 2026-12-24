<?php

namespace App\Models;

use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use Concerns\Ordered;

    protected $guarded = ['id'];

    public function imageUrl(): ?string
    {
        return MediaService::url($this->image);
    }

    public function videoUrl(): ?string
    {
        return MediaService::url($this->video);
    }
}
