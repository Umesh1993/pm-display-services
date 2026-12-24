<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\MediaService;
use Illuminate\Http\Request;

class ProjectImageController extends Controller
{
    public function __construct(private MediaService $media) {}

    public function store(Request $request, Project $project)
    {
        $this->validateFiles($request);
        $order = (int) $project->images()->max('sort_order');
        foreach ($request->file('images') as $file) {
            $project->images()->create(['image' => $this->media->storeImage($file, 'projects'), 'sort_order' => ++$order]);
        }

        return back()->with('status', 'Images uploaded.');
    }

    /** Saves titles, type, order, visibility, featured choice and replaced files. */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.title' => 'nullable|max:160',
            'items.*.type' => 'required|in:normal,before,after',
            'items.*.is_active' => 'nullable|boolean',
            'items.*.file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:'.config('media.image_max_kb'),
            'featured' => 'nullable|integer',
        ]);

        $position = 0;
        foreach ($data['items'] as $id => $item) {
            $image = $project->images()->find($id);
            if (! $image) {
                continue;
            }
            if ($request->hasFile("items.$id.file")) {
                $this->media->delete($image->image);
                $image->image = $this->media->storeImage($request->file("items.$id.file"), 'projects');
            }
            $image->fill([
                'title' => $item['title'] ?? null,
                'type' => $item['type'],
                'is_active' => ! empty($item['is_active']),
                'is_featured' => (int) ($data['featured'] ?? 0) === $image->id,
                'sort_order' => ++$position,
            ])->save();
        }

        return back()->with('status', 'Images updated.');
    }

    public function destroy(ProjectImage $image)
    {
        $this->media->delete($image->image);
        $image->delete();

        return back()->with('status', 'Image deleted.');
    }

    public function bulkGallery(Request $request)
    {
        $data = $this->validateFiles($request, [
            'gallery_category_id' => 'nullable|exists:gallery_categories,id',
            'event_type' => 'nullable|max:60',
        ]);
        foreach ($request->file('images') as $file) {
            GalleryItem::create([
                'image' => $this->media->storeImage($file, 'gallery'),
                'gallery_category_id' => $data['gallery_category_id'] ?? null,
                'event_type' => $data['event_type'] ?? null,
            ]);
        }

        return back()->with('status', 'Images added to gallery.');
    }

    private function validateFiles(Request $request, array $extra = []): array
    {
        return $request->validate($extra + [
            'images' => 'required|array|max:20',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|dimensions:max_width=6000,max_height=6000|max:'.config('media.image_max_kb'),
        ]);
    }
}
