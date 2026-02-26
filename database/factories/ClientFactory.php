<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Factory as FakerFactory;
use Faker\Provider\es_ES\Payment as EsPayment;
use Illuminate\Support\Str;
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
        // Això ens omplirà els camps en castellà
        $faker_es = FakerFactory::create('es_ES');
        // Forcem provider de pagaments ES (on hauria d'estar vat())
        $faker_es->addProvider(new EsPayment($faker_es));

        // Creo nom d'empresa davantmà per fer un mail amb cara i ulls
        $nom = $faker_es->company();
        // netegem el nom per fer-lo usable en email
        $slug = Str::slug($nom, '');


        return [
            'nom' => $nom,
            'cif' => $faker_es->vat(),
            'email_contacte' => 'info@'.$slug.'.es',
            'telefon' => $this->faker->phoneNumber(),
            'direccio' => $this->faker->address(),
            'actiu' => true,
        ];
    }
}
