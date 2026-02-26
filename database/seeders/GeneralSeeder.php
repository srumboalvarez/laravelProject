<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Projecte;
use App\Models\User;
use App\RolsEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use SebastianBergmann\CodeCoverage\Report\Xml\Project;

class GeneralSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1) Pool d'usuaris
       $gestors = User::factory()->gestor()->count(3)->create();
       $devs = User::factory()->desenvolupador()->count(8)->create();

       // 2) Clients
        $clients = Client::factory()->count(4)->create();

        // 3) Projectes (assignant client i gestor aleatoris)
        $projectes = Projecte::factory()
            ->count(10)
            ->make()
            ->each(function ($p) use ($clients, $gestors) {
                $p->client_id = $clients->random()->id;
                $p->gestor_id = $gestors->random()->id;
                $p->save();
            });

        // 4) Equips: assignar 2-4 devs aleatoris a cada projecte (pivot projecte_user)
        foreach ($projectes as $projecte) {
            $projecte->desenvolupadors()->attach(
                $devs->random(rand(2, 4))->pluck('id')->all()
            );
        }

        // 5) Assignar Clients a usuaris
        foreach ($clients as $client) {
            $client->client_id = $clients->random()->id;
            $client->save();
        }
    }
}
