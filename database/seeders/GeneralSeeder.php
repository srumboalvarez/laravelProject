<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Comentari;
use App\Models\Projecte;
use App\Models\Ticket;
use App\Models\User;
use App\RolsEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GeneralSeeder extends Seeder
{
    public function run(): void
    {
        // -------------------------------------------------------
        // 1) USUARIS FIXOS DE PROVA (credencials conegudes)
        // -------------------------------------------------------
        $admin = User::factory()->admin()->create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'password' => Hash::make('password'),
        ]);

        $gestor = User::factory()->gestor()->create([
            'name'     => 'Gestor Test',
            'email'    => 'gestor@test.com',
            'password' => Hash::make('password'),
        ]);

        $dev = User::factory()->desenvolupador()->create([
            'name'     => 'Dev Test',
            'email'    => 'dev@test.com',
            'password' => Hash::make('password'),
        ]);

        $clientUser = User::factory()->client()->create([
            'name'     => 'Client Test',
            'email'    => 'client@test.com',
            'password' => Hash::make('password'),
        ]);

        // -------------------------------------------------------
        // 2) POOL D'USUARIS ALEATORIS ADDICIONALS
        // -------------------------------------------------------
        $usersGestors = User::factory()->gestor()->count(2)->create();
        $usersDevs    = User::factory()->desenvolupador()->count(4)->create();
        $usersClients = User::factory()->client()->count(7)->create();

        // Afegim els usuaris de prova als pools
        $todosDevs    = $usersDevs->push($dev);
        $todosGestors = $usersGestors->push($gestor);

        // -------------------------------------------------------
        // 3) CLIENTS
        // -------------------------------------------------------
        $clients = Client::factory()->count(4)->create();
        $clients->last()->update(['actiu' => false]);

        // El client de prova s'assigna al primer client actiu
        $clientTest = $clients->first();
        $clientUser->update(['client_id' => $clientTest->id]);

        // La resta d'usuaris clients s'assignen aleatòriament
        foreach ($usersClients as $uc) {
            $uc->update(['client_id' => $clients->random()->id]);
        }

        // -------------------------------------------------------
        // 4) PROJECTES
        // -------------------------------------------------------
        $projectes = Projecte::factory()
            ->count(10)
            ->make()
            ->each(function ($p) use ($clients, $todosGestors) {
                $p->client_id = $clients->random()->id;
                $p->gestor_id = $todosGestors->random()->id;
                $p->save();
            });

        // Almenys 2 projectes pertanyen al client de prova (per provar client@test.com)
        $projectes->take(2)->each(function ($p) use ($clientTest) {
            $p->update(['client_id' => $clientTest->id]);
        });

        // -------------------------------------------------------
        // 5) EQUIPS, TICKETS I COMENTARIS
        // -------------------------------------------------------
        foreach ($projectes as $index => $projecte) {
            // El dev de prova s'assigna als 2 primers projectes (per provar dev@test.com)
            if ($index < 2) {
                $altresDevs   = $usersDevs->random(rand(1, 3));
                $devAssignats = $altresDevs->push($dev);
            } else {
                $devAssignats = $todosDevs->random(rand(2, 4));
            }

            $projecte->desenvolupadors()->attach(
                $devAssignats->pluck('id')->unique()->all()
            );

            for ($i = 0; $i < rand(2, 3); $i++) {
                $ticket = Ticket::factory()->create([
                    'projecte_id' => $projecte->id,
                    'creador_id'  => $projecte->gestor_id,
                    'codi_ticket' => $projecte->codi_projecte . '-T' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                ]);

                $numComentaris = rand(0, 4);
                for ($j = 0; $j < $numComentaris; $j++) {
                    Comentari::factory()->create([
                        'ticket_id' => $ticket->id,
                        'autor_id'  => $devAssignats->random()->id,
                    ]);
                }
            }
        }
    }
}
