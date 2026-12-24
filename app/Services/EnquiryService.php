<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Notifications\NewEnquiry;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class EnquiryService
{
    public function __construct(private SiteSettings $settings) {}

    public function create(array $data, ?UploadedFile $reference = null): Enquiry
    {
        $enquiry = DB::transaction(function () use ($data, $reference) {
            $enquiry = Enquiry::create($data);
            if ($reference) {
                // Private disk: customer uploads are only reachable through the admin panel.
                $enquiry->attachments()->create([
                    'path' => $reference->store('enquiries', 'local'),
                    'original_name' => mb_substr($reference->getClientOriginalName(), 0, 200),
                ]);
            }

            return $enquiry;
        });

        if ($email = $this->settings->all()['email']) {
            rescue(fn () => Notification::route('mail', $email)->notify(new NewEnquiry($enquiry)));
        }

        return $enquiry;
    }
}
