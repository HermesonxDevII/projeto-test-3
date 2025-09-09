<?php

namespace App\Console\Commands;

use App\Models\CRM\Imovel;
use App\Services\FeedXmlService;
use Illuminate\Console\Command;

class GenerateFeed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'feed:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate the feed.';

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
        $properties = Imovel::disponivelNoSite()->semDescartados()->limit(12);

        FeedXmlService::init();

        $bar = $this->output->createProgressBar($properties->count());
 
        $bar->start();

        foreach ($properties->cursor() as $property) {
            $propertyFotos = $property->imovelFotos()->select('arquivo as url')->take(8)->get()->toArray();

            $propertyImgs = [];

            foreach ($propertyFotos as $propertyFoto) {
                $propertyImgs[] = [
                    'url' => "https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{$propertyFoto['url']}"
                ];
            }

            FeedXmlService::add([
                'home_listing_id' => $property->id,
                'name' => $property->titulo_imovel,
                'availability' => $property->finalidade_id === 2 ? 'for_rent' : 'for_sale',
                'description' => $property->descricao_completa,
                'address' => [
                    'addr1' => "{$property->endereco_logradouro}, {$property->endereco_numero}",
                    'city' => $property->cidade->nome,
                    'region' => $property->cidade->uf,
                    'country' => "Brasil",
                    'postal_code' => $property->endereco_cep,
                ],
                'latitude' => $property->endereco_map_lat,
                'longitude' => $property->endereco_map_long,
                'neighborhood' => $property->bairro->nome,
                'image' => $propertyImgs,
                'price' => $property->finalidade_id === 2 ? $property->valor_locacao : $property->valor_venda,
                'url' => $property->show_link,
            ]);

            $bar->advance();
        }

        FeedXmlService::record();

        $bar->finish();

        $this->newLine();
        $this->info('Feed gerado com sucesso!');
    }
}
