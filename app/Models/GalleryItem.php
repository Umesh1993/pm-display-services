<?php

namespace App\Models;

use App\Services\MediaService;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    use Concerns\Ordered;

    protected $table = 'gallery';
    protected $guarded = ['id'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    public function imageUrl(): ?string
    {
        return MediaService::url($this->image);
    }
}
