<?php

use App\Models;

/*
 | Each entry is one admin module. The same definition drives the admin screens,
 | the validation rules and the admin API, so a new field is added in one place.
 | Field: name => [type, label, rules, options]
 */

$seo = [
    'meta_title' => ['text', 'SEO title', 'nullable|max:160'],
    'meta_description' => ['textarea', 'SEO description', 'nullable|max:320'],
];
$status = [
    'sort_order' => ['number', 'Display order', 'nullable|integer|min:0'],
    'is_active' => ['checkbox', 'Active (visible on website)', 'boolean'],
];
$events = ['Wedding' => 'Wedding', 'Reception' => 'Reception', 'Corporate' => 'Corporate', 'Special Event' => 'Special Event'];

return [
    'events' => $events,

    // Used once by the database seeder.
    'first_admin' => ['email' => env('ADMIN_EMAIL', 'admin@example.com'), 'password' => env('ADMIN_PASSWORD')],

    'resources' => [
        'categories' => [
            'label' => 'Categories', 'model' => Models\Category::class,
            'columns' => ['image', 'name', 'is_active'], 'slug_from' => 'name',
            'fields' => [
                'name' => ['text', 'Name', 'required|max:120'],
                'description' => ['textarea', 'Short description', 'nullable|max:500'],
                'image' => ['image', 'Image', null],
            ] + $status,
        ],
        'services' => [
            'label' => 'Services', 'model' => Models\Service::class,
            'columns' => ['image', 'title', 'is_active'], 'slug_from' => 'title',
            'fields' => [
                'title' => ['text', 'Title', 'required|max:160'],
                'category_id' => ['select', 'Category', 'nullable|exists:categories,id', Models\Category::class],
                'summary' => ['textarea', 'Summary', 'nullable|max:500'],
                'description' => ['textarea', 'Full description', 'nullable|max:10000'],
                'image' => ['image', 'Image', null],
            ] + $status + $seo,
        ],
        'projects' => [
            'label' => 'Projects', 'model' => Models\Project::class,
            'columns' => ['cover', 'title', 'event_type', 'is_featured', 'is_active'], 'slug_from' => 'title',
            'fields' => [
                'title' => ['text', 'Project name', 'required|max:180'],
                'category_id' => ['select', 'Category', 'required|exists:categories,id', Models\Category::class],
                'event_type' => ['select', 'Event type', 'nullable|max:60', $events],
                'location' => ['text', 'Location (optional)', 'nullable|max:160'],
                'description' => ['textarea', 'Description', 'nullable|max:10000'],
                'design_details' => ['textarea', 'Display design details', 'nullable|max:5000'],
                'customization' => ['textarea', 'Customization information', 'nullable|max:5000'],
                'is_featured' => ['checkbox', 'Featured on home page', 'boolean'],
            ] + $status + $seo,
        ],
        'gallery-categories' => [
            'label' => 'Gallery Categories', 'model' => Models\GalleryCategory::class, 'permission' => 'gallery',
            'columns' => ['name', 'is_active'], 'slug_from' => 'name',
            'fields' => ['name' => ['text', 'Name', 'required|max:120']] + $status,
        ],
        'gallery' => [
            'label' => 'Gallery', 'model' => Models\GalleryItem::class,
            'columns' => ['image', 'title', 'event_type', 'is_active'],
            'fields' => [
                'image' => ['image', 'Image', 'required'],
                'title' => ['text', 'Title', 'nullable|max:160'],
                'description' => ['textarea', 'Description', 'nullable|max:500'],
                'gallery_category_id' => ['select', 'Gallery category', 'nullable|exists:gallery_categories,id', Models\GalleryCategory::class],
                'event_type' => ['select', 'Event type', 'nullable|max:60', $events],
                'is_featured' => ['checkbox', 'Show in home gallery preview', 'boolean'],
            ] + $status,
        ],
        'videos' => [
            'label' => 'Videos', 'model' => Models\Video::class,
            'columns' => ['thumbnail', 'title', 'type', 'is_featured', 'is_active'],
            'fields' => [
                'title' => ['text', 'Title', 'required|max:180'],
                'type' => ['select', 'Video type', 'required|max:40', ['Event Setup' => 'Event Setup', 'Counter Installation' => 'Counter Installation', 'Final Decoration' => 'Final Decoration', 'Project Showcase' => 'Project Showcase', 'Promotional' => 'Promotional']],
                'project_id' => ['select', 'Project (optional)', 'nullable|exists:projects,id', Models\Project::class],
                'youtube_url' => ['text', 'YouTube link', ['nullable', 'max:255', 'regex:~^https://(www\.)?(youtube\.com/(watch\?v=|shorts/|embed/)|youtu\.be/)[A-Za-z0-9_-]{11}~']],
                'file' => ['video', 'or upload video (MP4 / WebM)', null],
                'thumbnail' => ['image', 'Thumbnail', null],
                'is_featured' => ['checkbox', 'Featured on home page', 'boolean'],
            ] + $status,
        ],
        'banners' => [
            'label' => 'Home Banner', 'model' => Models\Banner::class,
            'columns' => ['image', 'heading', 'is_active'],
            'fields' => [
                'eyebrow' => ['text', 'Small text above heading', 'nullable|max:120'],
                'heading' => ['text', 'Heading', 'required|max:180'],
                'subheading' => ['textarea', 'Subheading', 'nullable|max:400'],
                'image' => ['image', 'Banner image', null],
                'video' => ['video', 'Banner video (optional, plays muted)', null],
                'button_text' => ['text', 'Button 1 text', 'nullable|max:60'],
                'button_link' => ['text', 'Button 1 link', ['nullable', 'max:255', 'regex:~^(/(?!/)|https://|#)~']],
                'button2_text' => ['text', 'Button 2 text', 'nullable|max:60'],
                'button2_link' => ['text', 'Button 2 link', ['nullable', 'max:255', 'regex:~^(/(?!/)|https://|#)~']],
            ] + $status,
        ],
        'sections' => [
            'label' => 'Page Sections', 'model' => Models\PageSection::class, 'permission' => 'about',
            'columns' => ['page_key', 'key', 'title', 'is_active'],
            'fields' => [
                'page_key' => ['select', 'Page', 'required|in:home,about', ['home' => 'Home', 'about' => 'About Us']],
                'key' => ['text', 'Section key', 'required|alpha_dash|max:60'],
                'title' => ['text', 'Title', 'nullable|max:180'],
                'subtitle' => ['text', 'Small label', 'nullable|max:180'],
                'body' => ['textarea', 'Text (lists: one item per line as "Title | Detail")', 'nullable|max:10000'],
                'image' => ['image', 'Image', null],
            ] + $status,
        ],
        'pages' => [
            'label' => 'Extra Pages', 'model' => Models\Page::class, 'permission' => 'about',
            'columns' => ['title', 'is_active'], 'slug_from' => 'title',
            'fields' => [
                'title' => ['text', 'Title', 'required|max:180'],
                'body' => ['textarea', 'Content', 'nullable|max:30000'],
                'is_active' => ['checkbox', 'Published', 'boolean'],
            ] + $seo,
        ],
        'testimonials' => [
            'label' => 'Testimonials', 'model' => Models\Testimonial::class,
            'columns' => ['name', 'event_type', 'is_active'],
            'fields' => [
                'name' => ['text', 'Customer name', 'required|max:120'],
                'event_type' => ['text', 'Event', 'nullable|max:120'],
                'message' => ['textarea', 'Review', 'required|max:1000'],
                'rating' => ['number', 'Rating (1-5)', 'nullable|integer|between:1,5'],
                'photo' => ['image', 'Photo', null],
            ] + $status,
        ],
        'social-links' => [
            'label' => 'Social Media', 'model' => Models\SocialLink::class, 'permission' => 'settings',
            'columns' => ['platform', 'url', 'is_active'],
            'fields' => [
                'platform' => ['select', 'Platform', 'required|max:40', ['Instagram' => 'Instagram', 'Facebook' => 'Facebook', 'YouTube' => 'YouTube', 'LinkedIn' => 'LinkedIn']],
                'url' => ['text', 'Profile URL', 'required|url:https|max:255'],
            ] + $status,
        ],
        'seo' => [
            'label' => 'SEO Settings', 'model' => Models\SeoSetting::class,
            'columns' => ['page_key', 'meta_title'],
            'fields' => [
                'page_key' => ['select', 'Page', 'required|in:home,about,services,projects,gallery,videos,contact', array_combine($k = ['home', 'about', 'services', 'projects', 'gallery', 'videos', 'contact'], $k)],
                'meta_keywords' => ['text', 'Keywords', 'nullable|max:255'],
            ] + $seo,
        ],
        'users' => [
            'label' => 'Admin Users', 'model' => Models\User::class,
            'columns' => ['name', 'email', 'is_active'],
            'fields' => [
                'name' => ['text', 'Name', 'required|max:120'],
                'email' => ['email', 'Email', 'required|email|max:180'],
                'password' => ['password', 'Password (blank = no change)', 'nullable|min:10'],
                'role_id' => ['select', 'Role', 'required|exists:roles,id', Models\Role::class],
                'is_active' => ['checkbox', 'Can log in', 'boolean'],
            ],
        ],
        'roles' => [
            'label' => 'Roles & Permissions', 'model' => Models\Role::class, 'permission' => 'users',
            'columns' => ['name'],
            'fields' => [
                'name' => ['text', 'Role name', 'required|max:80'],
                'permissions' => ['permissions', 'Permissions', 'array'],
            ],
        ],
    ],

    'permissions' => ['categories', 'services', 'projects', 'gallery', 'videos', 'banners', 'about', 'testimonials', 'enquiries', 'seo', 'settings', 'users'],
];
