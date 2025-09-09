<?php

namespace App\Http\Controllers\CMS\NewsletterEmail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Exports\NewsletterEmailsExport;
use Maatwebsite\Excel\Facades\Excel;

class NewsletterEmailExportController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        return Excel::download(new NewsletterEmailsExport, 'newsletter_emails.xlsx');
    }
}
