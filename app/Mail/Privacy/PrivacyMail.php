<?php

namespace App\Mail\Privacy;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PrivacyMail extends Mailable
{
    use Queueable, SerializesModels;

    private $name;
    private $email;
    private $phone;

    public function __construct($name, $email, $phone) {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    public function build()
    {
        $mail = $this->markdown('emails.privacy.mail')
            ->subject('Solicitação de exclusão de dados | Portal Mirantte')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
            ]);

        return $mail;
    }
}
