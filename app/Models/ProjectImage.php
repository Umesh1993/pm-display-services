<?php

namespace App\Models;

use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;

class ProjectImage extends Model
{
    protected $guarded = ['id'];

    public function imageUrl(): ?string
    {
        return MediaService::url($this->image);
    }
}
