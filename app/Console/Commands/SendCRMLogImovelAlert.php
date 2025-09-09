<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendCRMLogImovelAlert extends Command
{
    protected $signature = 'crmlogimovel:send-alerts';

    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        $response = Http::acceptJson()->get("http://app.mirantte.net.br/api/log/imovel_send_notification/Q9PB01RUXutmKTIyse0Hn410u")->json();
        Log::error("CRM send alert LOG:" . json_encode($response));
    }
}
