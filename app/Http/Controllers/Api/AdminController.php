<?php

namespace App\Http\Controllers\Api;

use App\Models\Enquiry;
use App\Services\DashboardService;
use App\Services\ResourceService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(private ResourceService $resources) {}

    public function dashboard(DashboardService $dashboard)
    {
        return $this->ok($dashboard->stats());
    }

    public function enquiries()
    {
        return $this->ok(Enquiry::latest()->paginate(30));
    }

    public function index(string $resource)
    {
        return $this->ok($this->resources->config($resource)['model']::latest('id')->paginate(50));
    }

    public function show(string $resource, int $id)
    {
        return $this->ok($this->resources->config($resource)['model']::findOrFail($id));
    }

    public function store(Request $request, string $resource)
    {
        return $this->ok($this->resources->save($resource, $request), 'Created.', 201);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $model = $this->resources->config($resource)['model'];

        return $this->ok($this->resources->save($resource, $request, $model::findOrFail($id)), 'Updated.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $model = $this->resources->config($resource)['model'];
        $this->resources->delete($resource, $request, $model::findOrFail($id));

        return $this->ok([], 'Deleted.');
    }
}
