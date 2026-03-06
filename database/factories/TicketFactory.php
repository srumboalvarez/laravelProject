<?php

namespace Database\Factories;

use App\EstatTicketEnum;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        // Això ens omplirà els camps en castellà
        $faker_es = FakerFactory::create('es_ES');
        return [
            'descripcio' => $faker_es->paragraph(2),
        ];
    }
}
