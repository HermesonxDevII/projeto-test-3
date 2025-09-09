<?php

namespace App\Mail\PropertyAlert;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertyAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    private $properties;
    private $finalityId;

    public function __construct($properties, $finalityId)
    {
        $this->properties = $properties;
        $this->finalityId = $finalityId;
    }

    public function build()
    {
        return $this->markdown('emails.property-alert.property-alert-mail')
            ->subject('Novos imóveis para você | Mirantte')
            ->with([
                'properties' => $this->properties,
                'finalityId' => $this->finalityId
            ]);
    }
}
