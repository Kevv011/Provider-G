<?php

namespace Database\Seeders;

use App\Models\OrganizationalUnit;
use Illuminate\Database\Seeder;

class OrganizationalUnitSeeder extends Seeder
{
    /**
     * Unidades organizativas participantes según el requerimiento.
     */
    public function run(): void
    {
        $units = [
            ['code' => 'DIPE', 'name' => 'Dirección de Inteligencia de Políticas Económicas'],
            ['code' => 'DIC', 'name' => 'Dirección de Innovación y Competitividad'],
            ['code' => 'DPC', 'name' => 'Dirección de Política Comercial'],
            ['code' => 'DPGC', 'name' => 'Dirección de Planificación y Gestión de Calidad'],
        ];

        foreach ($units as $unit) {
            OrganizationalUnit::withTrashed()->updateOrCreate(
                ['name' => $unit['name']],
                ['code' => $unit['code'], 'is_active' => true],
            );
        }
    }
}
