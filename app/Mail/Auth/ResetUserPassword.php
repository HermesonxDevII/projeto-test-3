<?php

namespace App\Mail\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Services\UserService;
use App\Models\User;

class ResetUserPassword extends Mailable
{
    use Queueable, SerializesModels;

    private $user;
    private $token;
    
    public function __construct(User $user, $token)
    {
        $this->user = $user;
        $this->token = $token;
    }

    public function build()
    {
        $subject = 'Redefinição de Senha | Mirantte';

        $content = 'Olá, <strong>'.$this->user->name.'</strong><br>
        Uma redefinição de senha foi solicitada para a sua conta. Clique no botão abaixo para definir uma nova senha:';

        $resetPasswordUrl = route('cms.password.reset', $this->token);

        $buttonText = 'Redefinir Senha';

        if (UserService::userRoleIs($this->user, 'site')) {
            $resetPasswordUrl = route('site.password.reset', $this->token);
        }

        return $this->markdown('emails.auth.reset-user-password')
            ->subject($subject)
            ->with([
                'content' => $content,
                'resetPasswordUrl' => $resetPasswordUrl,
                'buttonText' => $buttonText
            ]);
    }
}
