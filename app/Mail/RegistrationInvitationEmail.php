<?php

namespace App\Mail;

use App\Models\RegistrationInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationInvitationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $invitation;
    public $registrationLink;

    public function __construct(RegistrationInvitation $invitation, string $registrationLink)
    {
        $this->invitation = $invitation;
        $this->registrationLink = $registrationLink;
    }

    public function build()
    {
        return $this->subject('Create Your UB Credential Account')
                    ->view('emails.registration-invitation');
    }
}