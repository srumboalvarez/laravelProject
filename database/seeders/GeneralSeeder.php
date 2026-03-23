<?php

namespace Database\Seeders;

use App\EstatTicketEnum;
use App\Models\Client;
use App\Models\Comentari;
use App\Models\Projecte;
use App\Models\RegistreTemps;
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

        $todosDevs    = $usersDevs->push($dev);
        $todosGestors = $usersGestors->push($gestor);

        // -------------------------------------------------------
        // 3) CLIENTS
        // -------------------------------------------------------
        $clients = Client::factory()->count(4)->create();
        $clients->last()->update(['actiu' => false]);

        $clientTest = $clients->first();
        $clientUser->update(['client_id' => $clientTest->id]);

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

        $projectes->take(2)->each(function ($p) use ($clientTest) {
            $p->update(['client_id' => $clientTest->id]);
        });

        // -------------------------------------------------------
        // 5) EQUIPS, TICKETS, SUBTASQUES, COMENTARIS I REGISTRES
        // -------------------------------------------------------
        foreach ($projectes as $index => $projecte) {

            // Assignar devs a l'equip del projecte - Bloc A
            if ($index < 2) {
                $altresDevs   = $usersDevs->random(rand(1, 3));
                $devAssignats = $altresDevs->push($dev);
            } else {
                $devAssignats = $todosDevs->random(rand(2, 4));
            }
            $devAssignats = $devAssignats->unique('id');
            $projecte->desenvolupadors()->attach($devAssignats->pluck('id')->all());

            $ticketsCreats = collect();

            for ($i = 0; $i < rand(2, 3); $i++) {
                // Estat variat per demostrar el workflow - Bloc B
                $devAssignat = $devAssignats->random();
                $estats = [
                    EstatTicketEnum::NOU,
                    EstatTicketEnum::ASSIGNAT,
                    EstatTicketEnum::EN_PROGRES,
                    EstatTicketEnum::EN_REVISIO,
                    EstatTicketEnum::TANCAT,
                ];
                $estat = $estats[rand(0, 4)];

                $ticket = Ticket::factory()->create([
                    'projecte_id'    => $projecte->id,
                    'creador_id'     => $projecte->gestor_id,
                    'developer_id'   => $estat !== EstatTicketEnum::NOU ? $devAssignat->id : null,
                    'estat'          => $estat,
                    'codi_ticket'    => $projecte->codi_projecte . '-T' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                    'data_tancament' => $estat === EstatTicketEnum::TANCAT ? now()->subDays(rand(1, 10))->toDateString() : null,
                ]);

                $ticketsCreats->push($ticket);

                // Comentaris
                for ($j = 0; $j < rand(0, 4); $j++) {
                    Comentari::factory()->create([
                        'ticket_id' => $ticket->id,
                        'autor_id'  => $devAssignats->random()->id,
                    ]);
                }

                // Registres de temps per tickets en curs o tancats - Bloc D
                if (in_array($estat, [EstatTicketEnum::EN_PROGRES, EstatTicketEnum::EN_REVISIO, EstatTicketEnum::TANCAT])) {
                    $totalHores = 0;
                    for ($k = 0; $k < rand(1, 4); $k++) {
                        $hores = round(rand(1, 16) * 0.5, 1);
                        RegistreTemps::create([
                            'ticket_id'  => $ticket->id,
                            'user_id'    => $devAssignat->id,
                            'data'       => now()->subDays(rand(1, 30))->toDateString(),
                            'hores'      => $hores,
                            'descripcio' => 'Treball en ' . $ticket->titol,
                        ]);
                        $totalHores += $hores;
                    }
                    // Bloc E: actualitzar hores_reals del ticket
                    $ticket->update(['hores_reals' => $totalHores]);
                }
            }

            // Subtasca (ticket fill) per demostrar pare-fill - Bloc C
            if ($ticketsCreats->count() > 0) {
                $ticketPare  = $ticketsCreats->first();
                $devAssignat = $devAssignats->random();
                Ticket::factory()->create([
                    'projecte_id'    => $projecte->id,
                    'creador_id'     => $projecte->gestor_id,
                    'developer_id'   => $devAssignat->id,
                    'ticket_pare_id' => $ticketPare->id,
                    'estat'          => EstatTicketEnum::EN_PROGRES,
                    'codi_ticket'    => $projecte->codi_projecte . '-T' . str_pad($ticketsCreats->count() + 1, 3, '0', STR_PAD_LEFT),
                ]);
            }

            // Bloc E: actualitzar pressupost_hores_reals del projecte
            $projecte->pressupost_hores_reals = $projecte->tickets()->sum('hores_reals');
            $projecte->save();
        }
    }
}
