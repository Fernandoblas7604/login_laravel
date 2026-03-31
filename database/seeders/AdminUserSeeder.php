<?php

namespace Database\Seeders;

use App\Models\User; 
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@uptex.edu.mx'],
            [
                'name'     => 'Administrador UPTex',
                'password' => bcrypt('12345678'),
                'rol'      => 'admin',
            ]
        );
    }
}
