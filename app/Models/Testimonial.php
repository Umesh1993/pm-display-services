<?php

namespace App\Models;

use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use Concerns\Ordered;

    protected $guarded = ['id'];

    public function photoUrl(): ?string
    {
        return MediaService::url($this->photo);
    }
}
