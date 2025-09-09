<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

use App\Models\NewsletterEmail;

class NewsletterEmailService
{
    public static function search(Request $request)
    {
        $newsletterEmails = NewsletterEmail::query();

        if($request->has('newsletterSearchInput') && $request->newsletterSearchInput !== null) {
            $newsletterSearchInput = $request->newsletterSearchInput;

            $newsletterEmails->where( function(Builder $query) use($newsletterSearchInput) {
                $query
                    ->where('email', 'like', "%$newsletterSearchInput%");
            });
        }

        return $newsletterEmails;
    }
}