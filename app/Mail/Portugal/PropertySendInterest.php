<?php

namespace App\Mail\Portugal;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertySendInterest extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $phone;
    public $url;

    public function __construct($name, $email, $phone, $url)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->url = $url;
    }

    public function build()
    {
        return $this->markdown('emails.portugal.interest')
            ->subject('Novo interessado(a) em um imóvel de Portugal  🇵🇹 | Mirantte')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'url' => $this->url,
            ]);
    }
}
