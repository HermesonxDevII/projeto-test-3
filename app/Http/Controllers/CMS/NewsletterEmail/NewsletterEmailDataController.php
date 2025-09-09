<?php

namespace App\Http\Controllers\CMS\NewsletterEmail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;

use App\Models\NewsletterEmail;
use App\Services\NewsletterEmailService;


class NewsletterEmailDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $newsletterEmails = NewsletterEmailService::search($request);

        return DataTables::of($newsletterEmails)
            ->editColumn('created_at', function($siteUser) {
                return date('d/m/Y', strtotime($siteUser->created_at));
            })
            ->addColumn('edit_route', function($newsletterEmail) {
                return route('cms.newsletters.edit', $newsletterEmail->id);
            })
            ->addColumn('delete_route', function($newsletterEmail) {
                return route('cms.newsletters.destroy', $newsletterEmail->id);
            })
            ->make(true);
    }
}
