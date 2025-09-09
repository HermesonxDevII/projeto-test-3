<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NewsletterEmail;

class NewsletterEmailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        NewsletterEmail::factory(20)->create();
    }
}
