<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        '/integrations/loft/receive-visitors-homolog',
        '/integrations/loft/receive-visitors',
        '/integrations/lastro/crm-lead-creation',
        '/integrations/talklead/send-fac-created-message-to-broker',
        '/grupozap/lead/*',
        '/integrations/cnm/*'
    ];
}
