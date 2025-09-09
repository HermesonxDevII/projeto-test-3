<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgencyDepartmentSeeder extends Seeder
{
    public function run()
    {
        DB::table('agency_departments')->insert([
            [
                'name' => 'Administração',
                'phone' => '(11) 2971-7900',
                'email' => 'administracao@mirantteadm.com.br',
                'agency_id' => 1
            ],
            [
                'name' => 'Depto Rescisão',
                'phone' => '(11) 2971-7900',
                'email' => 'rescisao@mirantteadm.com.br',
                'agency_id' => 1
            ],
            [
                'name' => 'Depto Renovação',
                'phone' => '(11) 2971-7900',
                'email' => 'renovacao@mirantteadm.com.br',
                'agency_id' => 1
            ],
            [
                'name' => 'Depto de Cobrança',
                'phone' => '(11) 2971-7900',
                'email' => 'cobranca@mirantteadm.com.br',
                'agency_id' => 1
            ],
            [
                'name' => 'Depto Jurídico',
                'phone' => '(11) 2971-7900',
                'email' => 'juridico@mirantteadm.com.br',
                'agency_id' => 1
            ],
            [
                'name' => 'Administração',
                'phone' => '(11) 2997-7940',
                'email' => 'cantareira@mirantte.com.br',
                'agency_id' => 2
            ],
            [
                'name' => 'Administração',
                'phone' => '(11) 3871-8446',
                'email' => 'saobento@mirantte.com.br',
                'agency_id' => 3
            ],
            [
                'name' => 'Administração',
                'phone' => '(11) 4485-4345',
                'email' => 'serra@mirantte.com.br',
                'agency_id' => 4
            ],
            [
                'name' => 'Administração',
                'phone' => '(11) 2086-4545',
                'email' => 'guarulhos@mirantte.com.br',
                'agency_id' => 5
            ]
        ]);
    }
}
