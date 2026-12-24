<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\EnquiryRequest;
use App\Repositories\CatalogRepository;
use App\Services\EnquiryService;
use App\Services\MediaService;
use App\Services\SiteSettings;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function __construct(private CatalogRepository $catalog) {}

    public function home()
    {
        return $this->ok([
            'banner' => $this->withUrls($this->catalog->banner()?->toArray()),
            'services' => $this->withUrls($this->catalog->services()->toArray()),
            'featured_projects' => $this->withUrls($this->catalog->featuredProjects()->toArray()),
        ]);
    }

    public function about()
    {
        return $this->ok($this->withUrls($this->catalog->sections('about')->values()->toArray()));
    }

    public function categories()
    {
        return $this->ok($this->withUrls($this->catalog->categories()->toArray()), 'Categories fetched successfully.');
    }

    public function services(Request $request)
    {
        return $this->ok($this->withUrls($this->catalog->services($request->string('category')->toString() ?: null)->toArray()));
    }

    public function projects(Request $request)
    {
        $page = $this->catalog->projects($request->string('category')->toString() ?: null, $request->string('event')->toString() ?: null);

        return $this->ok($this->withUrls($page->toArray()), 'Projects fetched successfully.');
    }

    public function project(string $slug)
    {
        return $this->ok($this->withUrls($this->catalog->project($slug)->toArray()));
    }

    public function gallery(Request $request)
    {
        $page = $this->catalog->gallery($request->string('category')->toString() ?: null, $request->string('event')->toString() ?: null);

        return $this->ok($this->withUrls($page->toArray()));
    }

    public function videos()
    {
        return $this->ok($this->withUrls($this->catalog->videos()->toArray()));
    }

    public function testimonials()
    {
        return $this->ok($this->withUrls($this->catalog->testimonials()->toArray()));
    }

    public function contact(SiteSettings $settings)
    {
        return $this->ok(collect($settings->all())->only(['phone', 'whatsapp', 'email', 'address', 'map_url', 'service_areas']));
    }

    public function enquire(EnquiryRequest $request, EnquiryService $enquiries)
    {
        $enquiry = $enquiries->create($request->safe()->except(['website', 'reference_image']), $request->file('reference_image'));

        return $this->ok(['id' => $enquiry->id], 'Enquiry received.', 201);
    }

    /** Turns stored file paths into full URLs. */
    private function withUrls(?array $data): ?array
    {
        if ($data === null) {
            return null;
        }
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->withUrls($value);
            } elseif (in_array($key, ['image', 'video', 'file', 'thumbnail', 'photo'], true) && $value) {
                $data[$key] = MediaService::url($value);
            }
        }

        return $data;
    }
}
