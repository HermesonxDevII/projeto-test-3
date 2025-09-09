<?php

namespace App\Mail\Announce;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SiteAnnounceMail extends Mailable
{
    use Queueable, SerializesModels;

    private $name;
    private $email;
    private $phone;
    private $property_type;
    private $qt_bedrooms;
    private $city;
    private $district;

    public function __construct(
        $name,
        $email,
        $phone,
        $property_type,
        $qt_bedrooms,
        $city,
        $district
    )
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->property_type = $property_type;
        $this->qt_bedrooms = $qt_bedrooms;
        $this->city = $city;
        $this->district = $district;
    }

    public function build()
    {
        return $this->markdown('emails.announce.site-announce-mail')
            ->subject('Novo pedido de anúncio | Mirantte')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'property_type' => $this->property_type,
                'qt_bedrooms' => $this->qt_bedrooms,
                'city' => $this->city,
                'district' => $this->district,
            ]);
    }
}
