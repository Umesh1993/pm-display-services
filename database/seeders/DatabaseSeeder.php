<?php

namespace Database\Seeders;

use App\Models;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /** Safe to run again: existing rows are left as the owner edited them. */
    public function run(): void
    {
        $permissions = collect(config('admin.permissions'))->map(fn ($name) => Models\Permission::firstOrCreate(['name' => $name]));
        $owner = Models\Role::firstOrCreate(['name' => 'Owner']);
        $owner->permissions()->sync($permissions->pluck('id'));
        $editor = Models\Role::firstOrCreate(['name' => 'Editor']);
        $editor->permissions()->syncWithoutDetaching($permissions->whereNotIn('name', ['users', 'settings'])->pluck('id'));

        $email = config('admin.first_admin.email');
        if (! Models\User::where('email', $email)->exists()) {
            $password = config('admin.first_admin.password') ?: Str::password(16, symbols: false);
            Models\User::create(['name' => 'Owner', 'email' => $email, 'password' => $password, 'role_id' => $owner->id]);
            $this->command?->warn("Admin login: $email  password: $password  (change it after first login)");
        }

        $categories = [
            'Buffet Display' => 'Premium food presentation counters.',
            'Soup Station' => 'Custom soup display setups.',
            'Sweet Station' => 'Decorative dessert displays.',
            'Beverage Display' => 'Drink and beverage counters.',
            'Live Counters' => 'Live station display setups.',
            'Custom Display' => 'Counter designs made for your event.',
            'Welcome Display' => 'First impressions at the entrance.',
            'Salad Station' => 'Fresh, layered salad presentation.',
            'Starter Display' => 'Elegant starter counters.',
            'Dessert Counter' => 'Refined dessert presentation.',
            'Coffee / Tea Station' => 'Warm beverage corners with style.',
            'Themed Catering Displays' => 'Counters that follow your event theme.',
            'Corporate Event Displays' => 'Clean, branded setups for business events.',
            'Special Event Setups' => 'Complete presentation for special occasions.',
        ];
        $order = 0;
        foreach ($categories as $name => $description) {
            $category = Models\Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'description' => $description, 'sort_order' => ++$order]);
            if ($order <= 6) {
                Models\Service::firstOrCreate(['slug' => Str::slug($name)], ['title' => $name, 'summary' => $description, 'category_id' => $category->id, 'sort_order' => $order]);
            }
            Models\GalleryCategory::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'sort_order' => $order]);
        }

        Models\Banner::firstOrCreate(['heading' => 'Creating Exceptional Catering Display Experiences.'], [
            'eyebrow' => 'PM Display Services',
            'subheading' => 'Premium display counters and customized catering setups for weddings, receptions and special events.',
            'button_text' => 'Explore Our Designs', 'button_link' => '/projects',
            'button2_text' => 'Get a Quote', 'button2_link' => '/contact#enquiry',
        ]);

        $sections = [
            ['home', 'intro', 'Who we are', 'Presentation that makes food unforgettable', 'PM Display Services designs and sets up decorative display counters for catering. From illuminated buffet lines to sweet and beverage stations, every setup is planned around your event.'],
            ['home', 'services', 'What we do', 'Our display services', null],
            ['home', 'projects', 'Selected work', 'Featured display designs', null],
            ['home', 'categories', 'Browse', 'Popular catering counters', null],
            ['home', 'gallery', 'Gallery', 'From our latest events', null],
            ['home', 'videos', 'In motion', 'Video showcase', null],
            ['home', 'why', 'Why choose us', 'Why PM Display Services?', "Custom designs | Counters shaped around your theme, venue and menu.\nLighting and finish | Illuminated, wooden and golden decorative counters.\nComplete setup | We plan, deliver and arrange the display.\nCustom branding | Names and event details worked into the decoration."],
            ['home', 'testimonials', 'Kind words', 'What our customers say', null],
            ['home', 'enquiry', 'Plan your event', 'Tell us what you have in mind', 'Share your date, venue and guest count. We will get back with design ideas and a quotation.'],
            ['about', 'story', 'Our story', 'Displays designed around your celebration', 'PM Display Services focuses on premium decorative display counters and complete presentation setups for catering.'],
            ['about', 'process', 'How we work', 'Our work process', "Understand | We discuss your event, venue, menu and theme.\nDesign | We suggest counter designs, lighting and branding.\nQuote | You receive a clear quotation.\nSet up | We install and arrange the display before your guests arrive."],
            ['about', 'standards', 'Our standards', 'Quality and design', "Clean finishing | Surfaces and decor checked before every event.\nConsistent styling | One look across all counters.\nOn-time setup | Planned around your event schedule."],
        ];
        foreach ($sections as $i => [$page, $key, $subtitle, $title, $body]) {
            Models\PageSection::firstOrCreate(['page_key' => $page, 'key' => $key], compact('subtitle', 'title', 'body') + ['sort_order' => $i]);
        }

        Models\SeoSetting::firstOrCreate(['page_key' => 'home'], [
            'meta_title' => 'PM Display Services | Premium Catering Display Counters in Vadodara',
            'meta_description' => 'Premium catering display counters, buffet, sweet and beverage stations and event setups for weddings and receptions in Vadodara.',
        ]);
    }
}
