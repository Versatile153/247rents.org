<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class IndividualEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $recipient;
    public $subject;
    public $message;

    public function __construct($recipient, $subject, $message)
    {
        $this->recipient = $recipient;
        $this->subject = $subject;
        $this->message = $message;
    }

    public function build()
    {
        return $this->subject($this->subject)
                    ->markdown('emails.individual')
                    ->with([
                        'recipient' => $this->recipient,
                        'message' => $this->message,
                    ]);
    }
}