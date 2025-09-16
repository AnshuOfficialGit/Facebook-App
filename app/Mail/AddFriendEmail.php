<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AddFriendEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // Data passed to the view

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('New Friend Request!!')
                    ->view('emails.friend-request');
    }
}
