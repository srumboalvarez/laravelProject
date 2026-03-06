<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Comentari;
use App\Models\Projecte;
use App\Models\Ticket;
use App\Models\User;
use App\RolsEnum;
use Database\Factories\TicketFactory;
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
       $usersGestors = User::factory()->gestor()->count(2)->create();
       $usersDevs = User::factory()->desenvolupador()->count(4)->create();
       $usersClients = User::factory()->client()->count(8)->create();

       User::factory()->admin()->count(1)->create();

       // 2) Clients
        $clients = Client::factory()->count(4)->create();
        $clients->last()->update(['actiu' => false]);

        // 3) Projectes (assignant client i gestor aleatoris)
        $projectes = Projecte::factory()
            ->count(10)
            ->make()
            ->each(function ($p) use ($clients, $usersGestors) {
                $p->client_id = $clients->random()->id;
                $p->gestor_id = $usersGestors->random()->id;
                $p->save();
            });

        // 4) Equips: assignar 2-4 devs aleatoris a cada projecte (pivot projecte_user)
        foreach ($projectes as $projecte) {
            $devAssignats = $usersDevs->random(rand(2,4));
            $projecte->desenvolupadors()->attach(
                $devAssignats->pluck('id')->all()
            );

            for($i = 0; $i < rand(2,3); $i++){
                $dev = $devAssignats->random();

                $ticket = Ticket::factory()->create([
                    'projecte_id' => $projecte->id,
                    'creador_id' => $projecte->gestor_id,
                    'codi_ticket' => $projecte->codi_projecte . '-T' . str_pad($i + 1, 3, '0', STR_PAD_LEFT ),
                ]);

                $numComentaris = rand(0,4);

                for($j =0 ; $j < $numComentaris; $j++ ){
                    Comentari::factory()->create([
                        'ticket_id' => $ticket->id,
                        'autor_id' => $devAssignats->random()->id,
                    ]);
                }
            }
        }

        // 5) Assignar Clients a usuaris
        foreach ($usersClients as $usersClient) {
            $usersClient->client_id = $clients->random()->id;
            $usersClient->save();
        }
    }
}
