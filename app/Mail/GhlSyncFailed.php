<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent once, after the last GHL retry failed. No personal details: only the enquiry number and a link to the admin. */
class GhlSyncFailed extends Mailable
{
    public function __construct(public int $enquiryId, public string $error)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Action needed: enquiry #'.$this->enquiryId.' did not reach GoHighLevel');
    }

    public function content(): Content
    {
        $url = url('/admin/enquiries/'.$this->enquiryId);

        return new Content(htmlString: '<p>Enquiry #'.$this->enquiryId.' was saved on the website but could not be sent to GoHighLevel after 5 tries.</p>'
            .'<p>Last error: '.e($this->error).'</p>'
            .'<p>Open it in the admin and press "Retry sync": <a href="'.e($url).'">'.e($url).'</a></p>');
    }
}
