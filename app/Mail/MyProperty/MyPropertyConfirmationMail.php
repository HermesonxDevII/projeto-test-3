<?php

namespace App\Mail\MyProperty;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MyPropertyConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    private $userName;
    private $confirmationUrl;
   
    public function __construct($userName, $confirmationUrl)
    {
        $this->userName = $userName;
        $this->confirmationUrl = $confirmationUrl;
    }

    public function build()
    {
        return $this->markdown('emails.my-properties.confirmation-mail')
            ->subject('Confirmação de identidade | Mirantte')
            ->with([
                'userName' => $this->userName,
                'confirmationUrl' => $this->confirmationUrl
            ]);
    }
}
