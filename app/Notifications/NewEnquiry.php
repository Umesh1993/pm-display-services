<?php

namespace App\Notifications;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEnquiry extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Enquiry $enquiry) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New enquiry #'.$this->enquiry->id)
            ->line('A new enquiry arrived on the website.')
            ->line('Name: '.$this->enquiry->name)
            ->line('Mobile: '.$this->enquiry->mobile)
            ->line('Event: '.($this->enquiry->event_type ?: '-'))
            ->action('Open in admin panel', route('admin.enquiries.show', $this->enquiry));
    }
}
