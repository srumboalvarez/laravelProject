<?php

namespace Database\Factories;

use App\EstatsEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Projecte>
 */
class ProjecteFactory extends Factory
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
            'descripcio' => $this->faker->text(),
            'data_inici' => $this->faker->date(),
            'data_fi_prevista' => $this->faker->date(),
            'data_fi_real' => $this->faker->date(),
            'pressupost_hores_estimades' => $this->faker->numberBetween(1,350),
            'pressupost_hores_reals' => $this->faker->randomFloat(2, 0, 99999999),
            'estat' => $this->faker->randomElement(EstatsEnum::cases())->value,
        ];
    }
}
