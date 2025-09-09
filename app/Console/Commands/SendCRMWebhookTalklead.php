<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendCRMWebhookTalklead extends Command
{
    protected $signature = 'crmwebhooktalklead:facs';

    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        $url = "http://app.mirantte.net.br/api/webhook/outgoing";
        Http::get($url, ['company_id' => '5e5afa32-49b2-4d4b-b2bc-6fbd117b9079']);
    }
}
