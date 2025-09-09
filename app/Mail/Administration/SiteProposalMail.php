<?php

namespace App\Mail\Administration;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SiteProposalMail extends Mailable
{
    use Queueable, SerializesModels;

    private $name;
    private $email;
    private $phone;
    private $addressStreet;
    private $addressNumber;
    private $addressDistrict;
    private $addressCity;
    private $description;

    public function __construct(
        $name,
        $email,
        $phone,
        $addressStreet,
        $addressNumber,
        $addressDistrict,
        $addressCity,
        $description
    )
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->addressStreet = $addressStreet;
        $this->addressNumber = $addressNumber;
        $this->addressDistrict = $addressDistrict;
        $this->addressCity = $addressCity;
        $this->description = $description;
    }

    public function build()
    {
        return $this->markdown('emails.administration.proposal')
            ->subject('Solicitação de proposta - Site | Mirantte')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'addressStreet' => $this->addressStreet,
                'addressNumber' => $this->addressNumber,
                'addressDistrict' => $this->addressDistrict,
                'addressCity' => $this->addressCity,
                'description' => $this->description
            ]);
    }
}
