<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\EnquiryAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('admin.enquiries.index', [
            'enquiries' => Enquiry::latest()->when(is_string($status), fn ($q) => $q->where('status', $status))->paginate(30)->withQueryString(),
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', ['enquiry' => $enquiry->load(['attachments', 'project'])]);
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($request->validate(['status' => 'required|in:new,contacted,quoted,confirmed,closed', 'admin_notes' => 'nullable|max:3000']));

        return back()->with('status', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->attachments->each(fn ($a) => Storage::disk('local')->delete($a->path));
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry deleted.');
    }

    public function attachment(EnquiryAttachment $attachment)
    {
        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
