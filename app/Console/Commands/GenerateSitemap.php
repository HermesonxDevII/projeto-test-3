<?php

namespace App\Console\Commands;

use App\Models\CRM\Imovel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate the sitemap.';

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
        $sitemap = App::make('sitemap');
        
        $sitemap->add(config('app.url'), "2022-03-21T14:00:00-03:00", '1.0', 'daily');
        $sitemap->add(URL::to('/contato'), "2022-03-21T14:00:00-03:00", '0.8', 'never');
        $sitemap->add(URL::to('/imoveis/venda'), "2022-03-21T14:00:00-03:00", '0.9', 'daily');
        $sitemap->add(URL::to('/imoveis/aluguel'), "2022-03-21T14:00:00-03:00", '0.9', 'daily');
        $sitemap->add(URL::to('/quem-somos'), "2022-03-21T14:00:00-03:00", '0.8', 'never');
        $sitemap->add(URL::to('/blog'), "2022-03-21T14:00:00-03:00", '0.8', 'never');
        $sitemap->add(URL::to('/anuncie'), "2022-03-21T14:00:00-03:00", '0.8', 'never');
        $sitemap->add(URL::to('/administracao'), "2022-03-21T14:00:00-03:00", '0.8', 'never');

        $properties = Imovel::disponivelNoSite()->semDescartados();

        $bar = $this->output->createProgressBar($properties->count());
 
        $bar->start();

        foreach ($properties->cursor() as $property) {
            $sitemap->add($property->show_link, $property->updated_at, '0.9', 'never');

            $bar->advance();
        }

        $sitemap->store('xml', 'sitemap');

        $bar->finish();

        $this->newLine();
        $this->info('Sitemap gerado com sucesso!');
    }
}
