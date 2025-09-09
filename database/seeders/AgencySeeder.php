<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// use App\Models\{Agency, AgencyDepartment};

class AgencySeeder extends Seeder
{
    public function run()
    {
        // $agencies = Agency::factory(10)->make()->toArray();

        // foreach ($agencies as $agency) {
        //     $agency = Agency::create($agency);

        //     $departments = AgencyDepartment::factory(4)->make()->toArray();

        //     foreach ($departments as $department) {
        //         $agency->departments()->create($department);
        //     }
        // }

        DB::table('agencies')->insert([
            [
                'id' => 1,
                'agency_crm_id' => 1,
                'name' => 'Agência Santana',
                'address' => 'Rua Francisca Julia ,75 - Santana - São Paulo',
                'whatsapp' => '(11) 2971-7963',
                'email' => 'mirantte@mirantte.com.br'
            ],
            [
                'id' => 2,
                'agency_crm_id' => 2,
                'name' => 'Agência Cantareira',
                'address' => 'Av. Nova Cantareira 3015 - Jardim França - São Paulo',
                'whatsapp' => '(11) 2997-7940',
                'email' => 'cantareira@mirantte.com.br'
            ],
            [
                'id' => 3,
                'agency_crm_id' => 5,
                'name' => 'Agência São Bento',
                'address' => 'Rua Leão XIII, 146 - Jardim São Bento - São Paulo',
                'whatsapp' => '(11) 3871-8446',
                'email' => 'saobento@mirantte.com.br'
            ],
            [
                'id' => 4,
                'agency_crm_id' => 3,
                'name' => 'Agência Serra',
                'address' => 'Av Belarmino Pereira de Carvalho, 8072 - São Paulo',
                'whatsapp' => '(11) 4485-4345',
                'email' => 'serra@mirantte.com.br'
            ],
            [
                'id' => 5,
                'agency_crm_id' => 12,
                'name' => 'Agência Guarulhos',
                'address' => 'Av. Dr. Timóteo Penteado, 4037 - Vila Galvao, Guarulhos - SP, 07063-110',
                'whatsapp' => '(11) 2086-4545',
                'email' => 'guarulhos@mirantte.com.br'
            ]
        ]);
    }
}
