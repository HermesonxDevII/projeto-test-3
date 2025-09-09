<?php

namespace App\Mail\MyProperty;

use App\Models\CRM\Imovel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MyPropertyRequestChangeMail extends Mailable
{
    use Queueable, SerializesModels;

    private $property;
    private $message;

    public function __construct(Imovel $property, $message)
    {
        $this->property = $property;
        $this->message = $message;
    }

    public function build()
    {
        return $this->markdown('emails.my-properties.request-change-mail')
            ->subject('Solicitação de modificação | Mirantte')
            ->with([
                'property' => $this->property,
                'message' => $this->message
            ]);
    }
}
