<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceGenerated extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $filename;

    public function __construct($booking, $filename)
    {
        $this->booking = $booking;
        $this->filename = $filename;
    }

    public function build()
    {
        return $this->subject('Your Booking Invoice')
                    ->view('emails.invoice')
                    ->attach(storage_path('app/public/' . $this->filename), [
                        'as' => 'invoice_booking_' . $this->booking->id . '.pdf',
                        'mime' => 'application/pdf',
                    ]);
    }
}