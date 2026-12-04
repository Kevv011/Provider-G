<?php

namespace Database\Seeders;

use App\Enums\UnitOfMeasure;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Catálogo de productos habilitados según el requerimiento.
     */
    public function run(): void
    {
        $products = [
            'CAFÉ POR LIBRA' => UnitOfMeasure::Pound,
            'AZUCAR' => UnitOfMeasure::Unit,
            'BOLSA MANILA GRANDE 12*15 UNIDAD' => UnitOfMeasure::Unit,
            'CAJA DE CARTON' => UnitOfMeasure::Unit,
            'CARTULINA CORRIENTE BLANCA PLIEGO' => UnitOfMeasure::Sheet,
            'FOLDER DE GUSANO TAMAÑO OFICIO UNIDAD' => UnitOfMeasure::Unit,
            'PAPEL BLANCO GRANITO RESMA' => UnitOfMeasure::Ream,
            'PAPEL BOND T/CARTA B-20 RESMA' => UnitOfMeasure::Ream,
            'CLIP #1 CAJA' => UnitOfMeasure::Box,
            'FOLDER PLASTICO DE COLOR T. CARTA UNIDAD' => UnitOfMeasure::Unit,
            'PLUMON GRUESO PERMANENTE DE 90/AZUL UNIDAD' => UnitOfMeasure::Unit,
            'TIRRO DE 3/4 ROLLO' => UnitOfMeasure::Roll,
            'TAMBOR AMARILLO P/XEROX PH6700 108R00973' => UnitOfMeasure::Unit,
            'TINTA C9388A AMARILLO P/IMPRESOR HP L7590' => UnitOfMeasure::Unit,
            'TONER 106R01604 NEG.ALTO R. P/IMP.XEROX 6505' => UnitOfMeasure::Unit,
            'TONER P/MULTIFUNCIONAL HP M5035 Q7570A' => UnitOfMeasure::Unit,
            'BATERIAS CR 2032' => UnitOfMeasure::Unit,
        ];

        foreach ($products as $name => $unitOfMeasure) {
            Product::withTrashed()->updateOrCreate(
                ['name' => $name],
                ['unit_of_measure' => $unitOfMeasure, 'is_active' => true],
            );
        }
    }
}
