<?php

namespace App\Services;

use App\Models;

class DashboardService
{
    public function stats(): array
    {
        return [
            'Total Projects' => Models\Project::count(),
            'Total Enquiries' => Models\Enquiry::count(),
            'New Enquiries' => Models\Enquiry::where('status', 'new')->count(),
            'Categories' => Models\Category::count(),
            'Gallery Images' => Models\GalleryItem::count(),
            'Videos' => Models\Video::count(),
        ];
    }
}
