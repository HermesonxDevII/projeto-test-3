<?php

namespace App\Console\Commands;

use App\Models\IncomingLead;
use App\Models\LeadConvertedFac;
use App\Services\FacService;
use App\Services\IncomingLeadChannelsService;
use App\Services\TalkLeadService;
use App\Services\VistaService;
use Illuminate\Console\Command;
use DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CreateLeadConvertedToFac extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'createlead:converted-to-fac';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Storage Converted Lead to Fac';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::today();
        //Retorna os leads que foram criados em um intervalo máximo de 1h, com mais que 30 minutos
        $incomingLeads = IncomingLead::where('created_at', '>=', now()->subMinutes(60))
            ->where('created_at', '<=', now()->subMinutes(30))
            ->whereNotNull('email')->whereNotNull('property_id')
            ->where('incoming_leads.email', 'not like', "%testing%")
            ->where('incoming_leads.email', 'not like', "%example%")
            ->where('incoming_leads.email', 'not like', "%kicozinho%")
            ->where('incoming_leads.email', 'not like', "%jacintorego%")
            ->where('incoming_leads.email', 'not like', "%inaciopinto%")
            //->where('incoming_leads.obs', 'not like', "%uma nova visualização de telefone%")
            ->get();
        foreach ($incomingLeads as $value) {
            $facLeadExists = LeadConvertedFac::where('email', '=', $value->email)
                ->where('property_id', '=', $value->property_id)
                ->whereDate('created_at', $today)
                ->exists();

            if (!$facLeadExists) {
                DB::beginTransaction();
                try {
                    $phone = $value->phone;
                    if ($value->phone) {
                        $phone = cleanMask($value->phone, ['(', ')', ' ', '-']);
                    }
                    $facCreated = FacService::create([
                        'imovel_id' => $value->property_id,
                        'tipo_midia_id' => $value->type_media_id,
                        'midia_id' => $value->media_id,
                        'finalidade_id' => $value->purpose_id,
                        'corretor_id' => $value->broker_id,
                        'name' => $value->name,
                        'email' => $value->email,
                        'phone' => $phone,
                        'obs' => $value->obs
                    ]);
                    if ($facCreated) {
                        $data['property_id'] = $value->property_id;
                        $data['broker_id'] = $value->broker_id;
                        $data['number'] = $value->phone;
                        $data['name'] = $value->name;
                        $data['email'] = $value->email;
                        $data['origin'] = $value->lead_origin;
                        $data['fac_id'] = $facCreated->id;
                        $data['obs'] = $value->obs;
                        $data['midia_id'] = $value->media_id;
                        LeadConvertedFac::create($data);
                        //IncomingLeadChannelsService::sendWhatsAppMessageToBroker($data);
                        TalkLeadService::sendWhatsAppMessageToManagerAndBroker($data);
                        VistaService::createRealEstateBusinessByFac($facCreated);
                    }
                    DB::commit();
                } catch (\Throwable $th) {
                    Log::alert($th);
                }
            }
        }
    }
}
