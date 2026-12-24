<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dashboard)
    {
        return view('admin.dashboard', [
            'stats' => $dashboard->stats(),
            'recent' => $request->user()->hasPermission('enquiries') ? Enquiry::latest()->limit(8)->get() : collect(),
        ]);
    }
}
