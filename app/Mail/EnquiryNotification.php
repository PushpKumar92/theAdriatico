<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\EnquiryData;

class EnquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;
    public $recipientType;

    /**
     * Create a new message instance.
     */
    public function __construct(EnquiryData $enquiry, string $recipientType = 'admin')
    {
        $this->enquiry = $enquiry;
        $this->recipientType = $recipientType;
    }

    /**
     * Email Subject / Envelope
     */
  public function envelope(): Envelope
{
    if ($this->recipientType === 'admin') {
        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address($this->enquiry->email, $this->enquiry->name),
            subject: 'New Enquiry Received - ' . $this->enquiry->name,
        );
    }

    return new Envelope(
        from: new \Illuminate\Mail\Mailables\Address('goldenarcwealth@gmail.com', 'Golden Arc Wealth'),
        subject: 'Thank You for Your Enquiry - Golden Arc Wealth',
    );
}


    /**
     * Email Body Content
     */
    public function content(): Content
    {
        // Admin will receive: emails.enquiry
        // User will receive: emails.enquiry-user
        $view = $this->recipientType === 'admin' 
            ? 'emails.enquiry'
            : 'emails.enquiry-user';

        return new Content(
            view: $view,
            with: [
                'enquiry' => $this->enquiry,  // <<< Correct Name for View
            ]
        );
    }

    /**
     * Attachments (none)
     */
    public function attachments(): array
    {
        return [];
    }
}
