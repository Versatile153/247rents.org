<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $status;

    public function __construct(Booking $booking, $status)
    {
        $this->booking = $booking;
        $this->status = $status;
    }

    public function build()
    {
        $subject = "Your Booking Has Been " . ucfirst($this->status);
        return $this->subject($subject)
                    ->view('emails.booking_status_updated')
                    ->with([
                        'booking' => $this->booking,
                        'status' => $this->status,
                    ]);
    }
}