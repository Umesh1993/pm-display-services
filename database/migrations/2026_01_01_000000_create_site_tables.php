<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $status = function (Blueprint $t) {
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true)->index();
        };
        $seo = function (Blueprint $t) {
            $t->string('meta_title', 160)->nullable();
            $t->string('meta_description', 320)->nullable();
        };

        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });
        Schema::create('permissions', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });
        Schema::create('permission_role', function (Blueprint $t) {
            $t->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $t->foreignId('role_id')->constrained()->cascadeOnDelete();
            $t->primary(['permission_id', 'role_id']);
        });
        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('role_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('is_active')->default(true);
        });

        Schema::create('categories', function (Blueprint $t) use ($status) {
            $t->id();
            $t->string('name', 120);
            $t->string('slug')->unique();
            $t->string('description', 500)->nullable();
            $t->string('image')->nullable();
            $status($t);
            $t->timestamps();
        });
        Schema::create('services', function (Blueprint $t) use ($status, $seo) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 160);
            $t->string('slug')->unique();
            $t->string('summary', 500)->nullable();
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $status($t);
            $seo($t);
            $t->timestamps();
        });
        Schema::create('projects', function (Blueprint $t) use ($status, $seo) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 180);
            $t->string('slug')->unique();
            $t->string('event_type', 60)->nullable()->index();
            $t->string('location', 160)->nullable();
            $t->text('description')->nullable();
            $t->text('design_details')->nullable();
            $t->text('customization')->nullable();
            $t->boolean('is_featured')->default(false)->index();
            $status($t);
            $seo($t);
            $t->timestamps();
        });
        Schema::create('project_images', function (Blueprint $t) use ($status) {
            $t->id();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->string('image');
            $t->string('title', 160)->nullable();
            $t->string('type', 10)->default('normal'); // normal, before, after
            $t->boolean('is_featured')->default(false);
            $status($t);
            $t->timestamps();
        });
        Schema::create('project_videos', function (Blueprint $t) use ($status) {
            $t->id();
            $t->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 180);
            $t->string('type', 40);
            $t->string('youtube_url')->nullable();
            $t->string('file')->nullable();
            $t->string('thumbnail')->nullable();
            $t->boolean('is_featured')->default(false);
            $status($t);
            $t->timestamps();
        });
        Schema::create('gallery_categories', function (Blueprint $t) use ($status) {
            $t->id();
            $t->string('name', 120);
            $t->string('slug')->unique();
            $status($t);
            $t->timestamps();
        });
        Schema::create('gallery', function (Blueprint $t) use ($status) {
            $t->id();
            $t->foreignId('gallery_category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('image');
            $t->string('title', 160)->nullable();
            $t->string('description', 500)->nullable();
            $t->string('event_type', 60)->nullable()->index();
            $t->boolean('is_featured')->default(false);
            $status($t);
            $t->timestamps();
        });
        Schema::create('banners', function (Blueprint $t) use ($status) {
            $t->id();
            $t->string('eyebrow', 120)->nullable();
            $t->string('heading', 180);
            $t->string('subheading', 400)->nullable();
            $t->string('image')->nullable();
            $t->string('video')->nullable();
            foreach (['button_text', 'button_link', 'button2_text', 'button2_link'] as $column) {
                $t->string($column)->nullable();
            }
            $status($t);
            $t->timestamps();
        });
        Schema::create('testimonials', function (Blueprint $t) use ($status) {
            $t->id();
            $t->string('name', 120);
            $t->string('event_type', 120)->nullable();
            $t->text('message');
            $t->unsignedTinyInteger('rating')->nullable();
            $t->string('photo')->nullable();
            $status($t);
            $t->timestamps();
        });
        Schema::create('enquiries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name', 120);
            $t->string('mobile', 20);
            $t->string('email', 180)->nullable();
            $t->string('event_type', 60)->nullable();
            $t->date('event_date')->nullable();
            $t->string('event_location', 200)->nullable();
            $t->string('required_display', 180)->nullable();
            $t->unsignedInteger('guest_count')->nullable();
            $t->text('message')->nullable();
            $t->string('status', 20)->default('new')->index();
            $t->text('admin_notes')->nullable();
            $t->timestamps();
        });
        Schema::create('enquiry_attachments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->string('original_name');
            $t->timestamps();
        });
        Schema::create('pages', function (Blueprint $t) use ($seo) {
            $t->id();
            $t->string('title', 180);
            $t->string('slug')->unique();
            $t->longText('body')->nullable();
            $t->boolean('is_active')->default(true);
            $seo($t);
            $t->timestamps();
        });
        Schema::create('page_sections', function (Blueprint $t) use ($status) {
            $t->id();
            $t->string('page_key', 40);
            $t->string('key', 60);
            $t->string('title', 180)->nullable();
            $t->string('subtitle', 180)->nullable();
            $t->text('body')->nullable();
            $t->string('image')->nullable();
            $status($t);
            $t->timestamps();
            $t->unique(['page_key', 'key']);
        });
        Schema::create('website_settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });
        Schema::create('social_links', function (Blueprint $t) use ($status) {
            $t->id();
            $t->string('platform', 40);
            $t->string('url');
            $status($t);
            $t->timestamps();
        });
        Schema::create('seo_settings', function (Blueprint $t) use ($seo) {
            $t->id();
            $t->string('page_key', 40)->unique();
            $seo($t);
            $t->string('meta_keywords')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['seo_settings', 'social_links', 'website_settings', 'page_sections', 'pages', 'enquiry_attachments', 'enquiries', 'testimonials', 'banners', 'gallery', 'gallery_categories', 'project_videos', 'project_images', 'projects', 'services', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('role_id');
            $t->dropColumn('is_active');
        });
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
