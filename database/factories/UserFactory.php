<?php

namespace Database\Factories;

use App\RolsEnum;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Això ens omplirà els camps en castellà
        $faker_es = FakerFactory::create('es_ES');

        $nom = $faker_es->name();
        $slug = Str::slug($nom, '');

        return [
            'name' => $nom,
            'email' => $slug . '@' . $faker_es->freeEmailDomain(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'rol' => $this->faker->randomElement(RolsEnum::cases()),
            'tarifa_hora' => null,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function desenvolupador(): static
    {
        return $this->state(fn () => [
            'rol' => RolsEnum::DESENVOLUPADOR,
            'tarifa_hora' => $this->faker->randomFloat(2, 20, 90),
        ]);
    }
    public function gestor(): static
    {
        return $this->state(fn () => [
            'rol' => RolsEnum::GESTOR,
            'tarifa_hora' => null,
        ]);
    }

    public function client(): static{
        return $this->state(fn () => [
            'rol' => RolsEnum::CLIENT,
        ]);
    }

    public function admin(): static{
        return $this->state(fn () => [
            'rol' => RolsEnum::ADMIN,
        ]);
    }
}
