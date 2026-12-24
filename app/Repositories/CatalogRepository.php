<?php

namespace App\Repositories;

use App\Models;
use Illuminate\Support\Collection;

/** Read queries shared by the website and the public API. Only active content leaves here. */
class CatalogRepository
{
    public function categories(): Collection
    {
        return Models\Category::active()->ordered()->get();
    }

    public function services(?string $category = null): Collection
    {
        return Models\Service::active()->ordered()->with('category')
            ->when($category, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->get();
    }

    public function service(string $slug): Models\Service
    {
        return Models\Service::active()->with('category')->where('slug', $slug)->firstOrFail();
    }

    public function projects(?string $category = null, ?string $event = null)
    {
        return Models\Project::active()->ordered()->with(['category', 'images'])
            ->when($category, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->when($event, fn ($q) => $q->where('event_type', $event))
            ->paginate(12)->withQueryString();
    }

    public function featuredProjects(int $limit = 6): Collection
    {
        return Models\Project::active()->where('is_featured', true)->ordered()->with(['category', 'images'])->limit($limit)->get();
    }

    public function project(string $slug): Models\Project
    {
        return Models\Project::active()->where('slug', $slug)->with([
            'category',
            'images' => fn ($q) => $q->where('is_active', true),
            'videos' => fn ($q) => $q->where('is_active', true),
        ])->firstOrFail();
    }

    public function gallery(?string $category = null, ?string $event = null)
    {
        return Models\GalleryItem::active()->ordered()
            ->when($category, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->when($event, fn ($q) => $q->where('event_type', $event))
            ->paginate(24)->withQueryString();
    }

    public function galleryCategories(): Collection
    {
        return Models\GalleryCategory::active()->ordered()->get();
    }

    public function featuredGallery(): Collection
    {
        return Models\GalleryItem::active()->where('is_featured', true)->ordered()->limit(8)->get();
    }

    public function videos(bool $featuredOnly = false): Collection
    {
        return Models\Video::active()->ordered()
            ->when($featuredOnly, fn ($q) => $q->where('is_featured', true)->limit(3))
            ->get();
    }

    public function testimonials(): Collection
    {
        return Models\Testimonial::active()->ordered()->get();
    }

    public function banner(): ?Models\Banner
    {
        return Models\Banner::active()->ordered()->first();
    }

    public function sections(string $page): Collection
    {
        return Models\PageSection::where('page_key', $page)->active()->orderBy('sort_order')->get()->keyBy('key');
    }
}
