<?php

namespace App\Mail\PropertyAlert;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertyOldAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->markdown('emails.property-alert.property-old-alert-mail')
            ->subject('Solicitação de Visita | Mirantte')
            ->with([
                'data' => $this->data
            ]);
    }
}
