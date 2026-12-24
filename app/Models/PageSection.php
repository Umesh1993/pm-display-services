<?php

namespace App\Models;

use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    use Concerns\Ordered;

    protected $guarded = ['id'];

    public function imageUrl(): ?string
    {
        return MediaService::url($this->image);
    }

    /** Lines written as "Title | Detail" become pairs. */
    public function items(): array
    {
        return collect(preg_split('/\R/', (string) $this->body))
            ->filter(fn ($line) => trim($line) !== '')
            ->map(fn ($line) => array_pad(array_map('trim', explode('|', $line, 2)), 2, ''))
            ->values()->all();
    }
}
