<?php

namespace Database\Factories;

use App\EstatTicketEnum;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comentari>
 */
class ComentariFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker_es = FakerFactory::create('es_ES');

        return [
            'text' => $faker_es->paragraph(1),
        ];

    }
}
