<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CreateCmsUser extends Command
{
    protected $signature = 'cms-user:create {name} {email} {password}';

    protected $description = 'Create CMS user';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        User::create([
            'name' => $this->argument('name'),
            'email' => $this->argument('email'),
            'password' => $this->argument('password'),
            'role_id' => config('constants.roles.cms')
        ]);

        $this->info('Usuário do CMS criado com sucesso!');
    }
}
