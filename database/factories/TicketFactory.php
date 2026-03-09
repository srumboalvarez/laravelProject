<?php

namespace Database\Factories;

use App\EstatTicketEnum;
use Carbon\Carbon;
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
        $estat = $this->faker->randomElement(EstatTicketEnum::cases());

        $currentDate = $this->faker->dateTimeBetween('-1 months', 'now');
        $data_deadline = $this->faker->dateTimeBetween(
            Carbon::instance($currentDate)->addDays(7),
            Carbon::instance($currentDate)->addDays(30)
        );

        return [
            'titol' => $faker_es->sentence(),
            'estat' => $estat,
            'descripcio' => $faker_es->paragraph(2),
            'data_creacio' => $currentDate,
            'data_deadline' => $data_deadline,
            'data_tancament' => $this->faker->dateTimeBetween(
                Carbon::instance($data_deadline),
                Carbon::instance($data_deadline)->addDays(14)
            ),
        ];
    }
}
