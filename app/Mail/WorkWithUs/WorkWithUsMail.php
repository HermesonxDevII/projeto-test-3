<?php

namespace App\Mail\WorkWithUs;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class WorkWithUsMail extends Mailable
{
    use Queueable, SerializesModels;

    private $name;
    private $email;
    private $phone;
    private $message;
    private $resume;

    public function __construct($name, $email, $phone, $message, $resume) {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->message = $message;
        $this->resume = $resume;
    }

    public function build()
    {
        $mail = $this->markdown('emails.work-with-us.mail')
            ->subject('Novo Currículo - Trabalhe conosco | Portal Mirantte')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'message' => $this->message,
            ]);

        if (Storage::exists($this->resume)) {
            $mail->attach(storage_path('app/' . $this->resume));
        }

        return $mail;
    }
}
