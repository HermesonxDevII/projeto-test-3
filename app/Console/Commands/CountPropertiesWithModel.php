<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CRM\Imovel;
use Carbon\Carbon;

class CountPropertiesWithModel extends Command
{
    protected $signature = 'properties:count-model';
    protected $description = 'Conta imóveis usando o Model Imovel com diferentes filtros';

    public function handle()
    {
        $dateLimit = Carbon::now()->subDays(181);

        $comMidia = Imovel::whereHas('imovelMidia', function($query) {
                $query->where('tipo_midia_id', 29)
                      ->whereNull('deleted_at');
            })
            ->where('imovel_status_id', 4)
            ->whereIn('situacao_id', [51, 52])
            // ->where('updated_at', '>=', $dateLimit)
            ->where(function($query) {
                $query->where('valor_venda', '!=', 0)
                      ->orWhere('valor_locacao', '!=', 0);
            })
            ->count();

        $semMidia = Imovel::where('imovel_status_id', 4)
            ->whereIn('situacao_id', [51, 52])
            // ->where('updated_at', '>=', $dateLimit)
            ->where(function($query) {
                $query->where('valor_venda', '!=', 0)
                      ->orWhere('valor_locacao', '!=', 0);
            })
            ->count();

        $apenasAtivos = Imovel::where('imovel_status_id', 4)
            ->where('updated_at', '>=', $dateLimit)
            ->where(function($query) {
                $query->where('valor_venda', '!=', 0)
                      ->orWhere('valor_locacao', '!=', 0);
            })
            ->count();

        $usandoScope = Imovel::disponivelNoSite()
            ->semDescartados()
            ->count();

        $this->table(
            ['Filtro', 'Quantidade', 'Observação'],
            [
                ['Com mídia internet', $comMidia, 'Usando whereHas'],
                ['Sem mídia internet', $semMidia, 'Mas com outros filtros'],
                ['Diferença', $semMidia - $comMidia, 'Ativos não publicados'],
                ['Total ativos', $apenasAtivos, 'Apenas status e data'],
                ['Usando scope', $usandoScope, 'disponivelNoSite() + semDescartados()']
            ]
        );

        return 0;
    }
}