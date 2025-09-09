<?php

namespace App\Http\Controllers\QrCode;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class QrCodePageController extends Controller
{
    public function __invoke($agency = null)
    {
        return redirect()->to("/contato/{$agency}");
    }
}
