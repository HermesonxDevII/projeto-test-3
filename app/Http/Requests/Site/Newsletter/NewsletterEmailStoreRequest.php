<?php

namespace App\Http\Requests\Site\Newsletter;

use Illuminate\Foundation\Http\FormRequest;

class NewsletterEmailStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email_newsletter' => ['required', 'email', 'unique:newsletter_emails,email,NULL,id,deleted_at,NULL']
        ];
    }

    public function attributes()
    {
        return [
            'email' => 'e-mail'
        ];
    }

    
}
