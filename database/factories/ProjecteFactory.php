<?php

namespace Database\Factories;

use App\EstatsEnum;
use Carbon\Carbon;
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
        $dataInici = $this->faker->dateTimeBetween('-6 months', 'now');

        return [
            'nom' => $this->faker->name(),
            'descripcio' => $this->faker->text(),
            'data_inici' => $dataInici,
            'data_fi_prevista' => Carbon::parse($dataInici)->addDays(rand(30, 90)),
            'data_fi_real' => $this->faker->boolean(70)
                ? Carbon::parse($dataInici)->addDays(rand(25, 100))
                : null,
            'pressupost_hores_estimades' => $this->faker->numberBetween(1,350),
            'pressupost_hores_reals' => $this->faker->randomFloat(2, 0, 99999999),
            'estat' => $this->faker->randomElement(EstatsEnum::cases())->value,
        ];
    }
}
