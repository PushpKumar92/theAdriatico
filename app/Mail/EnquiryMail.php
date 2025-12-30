<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnquiryMail extends Mailable
{
    public $enquiry;

    public function __construct(EnquiryData $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    public function build()
    {
        return $this->markdown('emails.enquiry')
            ->subject('Thanks for contacting us');
    }
}
