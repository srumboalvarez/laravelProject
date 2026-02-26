<?php

namespace Database\Factories;

use App\EstatsEnum;
use Carbon\Carbon;
use Faker\Factory as FakerFactory;
use Faker\Provider\es_ES\Payment as EsPayment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;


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
        // Això ens omplirà els camps en castellà
        $faker_es = FakerFactory::create('es_ES');

        // Per mantenir coherència de dates
        $estat = $this->faker->randomElement(EstatsEnum::cases());

        $inici = null;
        $fi = null;
        $fireal = null;

        switch ($estat) {
            case EstatsEnum::EN_CURS:
            case EstatsEnum::PAUSAT:
                $inici = $this->faker->dateTimeBetween('-3 months','now');
                $fi = $this->faker->dateTimeBetween(
                    Carbon::instance($inici)->addDays(7),   // mínim 1 setmana després
                    Carbon::instance($inici)->addMonths(6) // màxim 6 mesos després
                );
                break;
            case EstatsEnum::CANCELAT:
                $inici = $this->faker->dateTimeBetween('-5 years', '-2 months');
                $fi = $this->faker->dateTimeBetween(
                    Carbon::instance($inici)->addDays(7),
                    Carbon::instance($inici)->addMonths(6)
                );
                break;
            case EstatsEnum::FINALITZAT:
                $inici = $this->faker->dateTimeBetween('-5 years', '-2 months');
                $fi = $this->faker->dateTimeBetween(
                    Carbon::instance($inici)->addDays(14),
                    Carbon::instance($inici)->addMonths(9)
                );
                $fireal = $this->faker->dateTimeBetween(
                    Carbon::instance($fi)->subDays(10),                 // real >= prevista
                    Carbon::instance($fi)->addDays(10)
                );
                break;
            case EstatsEnum::PLANIFICACIO:
                $inici = now();
                break;
        }

        $paraula1 = ["Conjunció ","Expulsió ","Migració ","Tansposició ","Elisió ","Significació ","Vacunació "];
        $paraula2 = ["estilista ","sintoista ","catastrofista ","monoteista ","mileurista ","documentalista ","augmentista "];
        $paraula3 = ["del cosmos","de la postguerra","d'europa de l'est","de la premonició","del papiloma","de la gran depressió","del pou","de la selva","de demà","de la jornada partida","de l'ansietat","de la drogadicció"];

        return [
            'nom' => $faker_es->randomElement($paraula1)
                .$faker_es->randomElement($paraula2)
                .$faker_es->randomElement($paraula3),
            'descripcio' => $faker_es->paragraph(2),
            'data_inici' => $inici?->format('Y-m-d'),
            'data_fi_prevista' => $fi?->format('Y-m-d'),
            'data_fi_real' => $fireal?->format('Y-m-d'),
            'estat' => $estat,
        ];
    }
}
