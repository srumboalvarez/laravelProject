<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\RolsEnum;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User Admin
        User::create([
            'name' => 'admin',
            'email' => 'admin@email.com',
            'password' => bcrypt('passwordadmin'),
            'rol' => RolsEnum::ADMIN,
            'tarifa_hora' => 50.00
        ]);

        // User Gestor
        User::create([
            'name' => 'Ana Gestora',
            'email' => 'anagestora@email.com',
            'password' => bcrypt('passwordanagestora'),
            'rol' => RolsEnum::GESTOR,
            'tarifa_hora' => 45.00
        ]);

        User::create([
            'name' => 'Paco Gestor',
            'email' => 'pacogestor@email.com',
            'password' => bcrypt('passwordpacogestor'),
            'rol' => RolsEnum::GESTOR,
            'tarifa_hora' => 45.00
        ]);

        // User Dev
        User::create([
            'name' => 'Pepe Dev',
            'email' => 'pepedev@email.com',
            'password' => bcrypt('passwordpepedev'),
            'rol' => RolsEnum::DESENVOLUPADOR,
            'tarifa_hora' => 35.00
        ]);

        // User Client
        User::create([
            'name' => 'Client Exemple',
            'email' => 'clientexemple@email.com',
            'password' => bcrypt('passwordclientexemple'),
            'rol' => RolsEnum::CLIENT,
            'tarifa_hora' => null
        ]);
    }
}
