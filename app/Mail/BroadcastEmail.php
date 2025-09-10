<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BroadcastEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $recipientName;
    public $subject;
    public $body;

    public function __construct($recipientName, $subject, $body)
    {
        $this->recipientName = $recipientName;
        $this->subject = $subject;
        $this->body = $body;
    }

    public function build()
    {
        return $this->view('emails.broadcast')
                    ->subject($this->subject);
    }
}