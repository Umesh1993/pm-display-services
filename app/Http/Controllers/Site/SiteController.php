<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnquiryRequest;
use App\Models;
use App\Repositories\CatalogRepository;
use App\Services\EnquiryService;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function __construct(private CatalogRepository $catalog) {}

    public function home()
    {
        return view('site.home', [
            'seo' => $this->seo('home'),
            'banner' => $this->catalog->banner(),
            'sections' => $this->catalog->sections('home'),
            'services' => $this->catalog->services()->take(6),
            'projects' => $this->catalog->featuredProjects(),
            'categories' => $this->catalog->categories(),
            'gallery' => $this->catalog->featuredGallery(),
            'videos' => $this->catalog->videos(featuredOnly: true),
            'testimonials' => $this->catalog->testimonials(),
        ]);
    }

    public function about()
    {
        return view('site.about', ['seo' => $this->seo('about', 'About Us'), 'sections' => $this->catalog->sections('about')]);
    }

    public function services()
    {
        return view('site.services', ['seo' => $this->seo('services', 'Our Services'), 'services' => $this->catalog->services(), 'categories' => $this->catalog->categories()]);
    }

    public function service(string $slug)
    {
        $service = $this->catalog->service($slug);

        return view('site.service', ['seo' => $this->meta($service, $service->summary), 'service' => $service]);
    }

    public function projects(Request $request)
    {
        return view('site.projects', [
            'seo' => $this->seo('projects', 'Our Projects'),
            'projects' => $this->catalog->projects($this->filter($request, 'category'), $this->filter($request, 'event')),
            'categories' => $this->catalog->categories(),
        ]);
    }

    public function project(string $slug)
    {
        $project = $this->catalog->project($slug);

        return view('site.project', ['seo' => $this->meta($project, $project->description) + ['image' => $project->coverUrl()], 'project' => $project]);
    }

    public function gallery(Request $request)
    {
        return view('site.gallery', [
            'seo' => $this->seo('gallery', 'Gallery'),
            'items' => $this->catalog->gallery($this->filter($request, 'category'), $this->filter($request, 'event')),
            'categories' => $this->catalog->galleryCategories(),
        ]);
    }

    public function videos()
    {
        return view('site.videos', ['seo' => $this->seo('videos', 'Videos'), 'videos' => $this->catalog->videos()]);
    }

    public function contact()
    {
        return view('site.contact', ['seo' => $this->seo('contact', 'Contact Us')]);
    }

    public function page(string $slug)
    {
        $page = Models\Page::where('is_active', true)->where('slug', $slug)->firstOrFail();

        return view('site.page', ['seo' => $this->meta($page, $page->body), 'page' => $page]);
    }

    public function enquire(EnquiryRequest $request, EnquiryService $enquiries)
    {
        $data = $request->safe()->except(['website', 'reference_image']);
        $enquiry = $enquiries->create($data, $request->file('reference_image'));

        return redirect()->to(url()->previous().'#enquiry')->with('enquiry_sent', $enquiry->id);
    }

    public function sitemap()
    {
        $urls = collect(['home', 'about', 'services', 'projects', 'gallery', 'videos', 'contact'])->map(fn ($name) => route($name))
            ->merge(Models\Service::active()->pluck('slug')->map(fn ($s) => route('services.show', $s)))
            ->merge(Models\Project::active()->pluck('slug')->map(fn ($s) => route('projects.show', $s)))
            ->merge(Models\Page::where('is_active', true)->pluck('slug')->map(fn ($s) => route('page', $s)));

        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
            .$urls->map(fn ($url) => '<url><loc>'.e($url).'</loc></url>')->implode('').'</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }

    private function filter(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return is_string($value) ? $value : null;
    }

    private function seo(string $page, ?string $fallback = null): array
    {
        $seo = Models\SeoSetting::where('page_key', $page)->first();

        return ['title' => $seo?->meta_title ?: $fallback, 'description' => $seo?->meta_description, 'keywords' => $seo?->meta_keywords];
    }

    private function meta($record, ?string $text): array
    {
        return [
            'title' => $record->meta_title ?: $record->title,
            'description' => $record->meta_description ?: str($text ?? '')->limit(155)->toString(),
        ];
    }
}
