<?php

namespace Database\Seeders;

use App\Models\Projecte;
use App\Models\User;
use App\Models\Client;
use App\RolsEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjecteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * Si se la ID: $gestor1 = User::find(1); Id 1
         *
         * Si quiero todos: $gestors = User::where('rol', RolsEnum::Gestor)->get(); Hacemos un foreach para recorrer
         * todos los gestores y crear los proyectos
         */
        $gestor1 = User::where('rol', RolsEnum::GESTOR)->first();
        $gestor2 = User::where('rol', RolsEnum::GESTOR)->skip(1)->first();

        Projecte::create([

        ]);


    }
}
