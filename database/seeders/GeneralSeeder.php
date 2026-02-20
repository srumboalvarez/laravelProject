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
        $users = User::factory()->count(20)->create();
        $clients = Client::factory()->count(20)->create();

        $desenvolupadors = $users->where('rol', RolsEnum::DESENVOLUPADOR);

        $gestors_id = $users->where('rol', RolsEnum::GESTOR)->pluck('id');
        $clients_id = $clients->pluck('id');

        $projectes  = Projecte::factory()->count(10)->make();

        foreach ($projectes as $projecte) {
            $projecte->client_id = $clients_id->random();
            $projecte->gestor_id = $gestors_id->random();
            $projecte->save();
        }

        foreach ($projectes as $projecte) {
            if($desenvolupadors->isEmpty()) {
                continue;
            }

            $desenvolupadors_ids = $desenvolupadors
                ->random(min(3, $desenvolupadors->count()))
                ->pluck('id')
                ->toArray();

            $projecte->desenvolupadors()->attach($desenvolupadors_ids);
        }
    }
}
