<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Item;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $item;

    /**
     * Create a new message instance.
     *
     * @param Booking $booking
     * @param Item $item
     * @return void
     */
    public function __construct(Booking $booking, Item $item)
    {
        $this->booking = $booking;
        $this->item = $item;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Your Booking Confirmation for ' . $this->booking->name)
                    ->view('emails.booking_confirmation')
                    ->with([
                        'booking' => $this->booking,
                        'item' => $this->item,
                    ]);
    }
}