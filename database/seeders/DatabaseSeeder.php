<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Llamar al seeder de productos
        $this->call([
            ProductoMGRSeeder::class,
        ]);
        
        $this->command->info('✓ Base de datos poblada correctamente con datos de prueba.');
    }
}
