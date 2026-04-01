<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminPaymentNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $application;
    public $documentNames;
    protected $documentPaths;

    public function __construct($application, $documentPaths = [], $documentNames = [])
    {
        $this->application = $application;
        $this->documentPaths = $documentPaths;
        $this->documentNames = $documentNames;
    }

    public function build()
    {
        $mail = $this->subject('New ITR Payment Request – #' . $this->application->id)
            ->view('emails.admin-itr-payment');

        // Attach each uploaded document
        foreach ($this->documentPaths as $filePath) {
            if (file_exists($filePath)) {
                $mail->attach($filePath);
            }
        }

        return $mail;
    }
}
