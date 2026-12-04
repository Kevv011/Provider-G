<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Sin eventos de modelo: la carga inicial no genera registros de auditoría.
    use WithoutModelEvents;

    /**
     * Datos base del sistema. Es idempotente: se puede ejecutar varias veces.
     */
    public function run(): void
    {
        $this->call([
            OrganizationalUnitSeeder::class,
            ProductSeeder::class,
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,
        ]);
    }
}
