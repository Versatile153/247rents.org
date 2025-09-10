<?php

namespace App\Mail;

use App\Models\Venue;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VenueListedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $venue;
    public $user;

    public function __construct(Venue $venue, User $user)
    {
        $this->venue = $venue;
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('Your Venue Has Been Listed!')
                    ->view('emails.venue-listed')
                    ->with([
                        'venue' => $this->venue,
                        'user' => $this->user,
                    ]);
    }
}