<?php

namespace App\Console\Commands;

use App\Models\CRM\Imovel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateCRMImovelHistorico extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'crm:update-imovel-historico';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Atualização automática na tabela "imovel_historico"';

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
        $year = $this->ask('Deseja atualizar imóveis de qual ano?');

        if ($this->confirm("O histórico de todos os imóveis do ano de {$year} serão atualizados no CRM. Você deseja continuar?")) {
            $properties = Imovel::query()
                ->select('id', 'imovel_status_id')
                ->whereYear('created_at', $year)
                ->whereIn('situacao_id', [51, 52]);

            $this->withProgressBar($properties->lazy(), function ($property) {
                DB::connection('mysql_crm')
                    ->table('imovel_historico')
                    ->insert([
                        'imovel_status_id' => $property->imovel_status_id, 
                        'usuario_id' => 10667, // Smartlead
                        'info' => 'Atualização automática TI',
                        'imovel_id' => $property->id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
            });

            $this->newLine(2);
            $this->info('Atualização completa com sucesso!');
        }
    }
}
