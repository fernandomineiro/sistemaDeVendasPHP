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
            'name' => 'Maria Silva',
            'email' => 'maria.silva@exemplo.com',
            'phone' => '11987654321',
        ]);

        Client::create([
            'name' => 'João Pereira',
            'email' => 'joao.pereira@exemplo.com',
            'phone' => '21912345678',
        ]);

        Client::create([
            'name' => 'Pedro Oliveira',
            'email' => 'pedro.oliveira@exemplo.com',
            'phone' => null,
        ]);
    }
}