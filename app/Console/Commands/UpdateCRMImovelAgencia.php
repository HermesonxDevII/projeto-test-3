<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateCRMImovelAgencia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'crm:update-imovel-agency';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Atualização automática do campo "agencia_id" na tabela "imóveis" com indicadores da equipe "Fenícios"';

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
        if ($this->confirm('Será atualizar o campo "agencia_id" na tabela "imoveis" no banco do CRM. Você deseja continuar?')) {
            $properties = DB::connection('mysql_crm')
                ->table('imoveis')
                ->where('agencia_id', 5) /* 5 - AGÊNCIA SÃO BENTO */
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('imovel_indicadores')
                        ->whereColumn('imovel_indicadores.imovel_id', 'imoveis.id')
                        ->whereExists(function ($query) {
                            $query->select(DB::raw(1))
                                ->from('equipe_membros')
                                ->whereColumn('equipe_membros.user_id', 'imovel_indicadores.usuario_id')
                                ->where('equipe_id', 75); /* 75 - EQUIPE FENÍCIOS */
                        });
                });

            $propertiesCount = $properties->count();

            /* 15 - AGÊNCIA COLLECTION */
            if ($properties->update(['agencia_id' => 15])) {
                $this->info("{$propertiesCount} imóveis atualizados com sucesso!");
            }

        }
    }
}
