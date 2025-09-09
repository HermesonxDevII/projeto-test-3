<?php

namespace App\Mail\Contact;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SiteContactMail extends Mailable
{
    use Queueable, SerializesModels;

    private $name;
    private $email;
    private $phone;
    private $messageSubject;
    private $message;

    public function __construct(
        $name,
        $email,
        $phone,
        $messageSubject,
        $message
    )
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->messageSubject = $messageSubject;
        $this->message = $message;
    }

    public function build()
    {
        return $this->markdown('emails.contact.site-contact-mail')
            ->subject('Novo contato - '.$this->messageSubject.' | Mirantte')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'message' => $this->message
            ]);
    }
}
