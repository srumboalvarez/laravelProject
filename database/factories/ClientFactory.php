<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->name(),
            'cif' => $this->faker->randomNumber(7),
            'email_contacte' => $this->faker->unique()->safeEmail(),
            'telefon' => $this->faker->phoneNumber(),
            'direccio' => $this->faker->address(),
            'actiu' => $this->faker->boolean(70),
        ];
    }
}
