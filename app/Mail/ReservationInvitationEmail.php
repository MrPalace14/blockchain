<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationInvitationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $link; // The registration link with the token

    /**
     * Create a new message instance.
     *
     * @param string $link
     * @return void
     */
    public function __construct($link)
    {
        $this->link = $link;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Your Reservation Invitation')
                    ->view('emails.reservation_invitation'); // The email view file
    }
}
