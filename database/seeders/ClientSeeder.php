<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;
class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Client::create([
            'nom' => 'TecnoSolutions S.L',
            'cif' => 'A123456',
            'email_contacte' => 'contacte@tecnosolutions.com',
            'telefon' => '225555888',
            'direccio' => 'Carrer de TecnoSolutions, 25, Barcelona',
            'actiu' => true
        ]);

        Client::create([
            'nom' => 'SOS Estudios',
            'cif' => 'A87654321',
            'email_contacte' => 'comercial@sosestudios.es',
            'telefon' => '558545866',
            'direccio' => 'Carrer del Noseque 33, Barcelona',
            'actiu' => true,
        ]);

        Client::create([
            'nom' => 'Empresa Fantasma',
            'cif' => 'A87954123',
            'email_contacte' => 'contacte@empresafantasma.es',
            'telefon' => '932345678',
            'direccio' => 'Carrer de la Ouija 22, Barcelona',
            'actiu' => false,
        ]);
    }
}
