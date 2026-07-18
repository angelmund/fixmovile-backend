<?php

namespace Database\Seeders;

use App\Models\TiposProducto;
use Illuminate\Database\Seeder;

class TipoProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $tipos = [
            'Celular',
            'Tablet',
            'Laptop',
            'Computadora',
            'Smartwatch',
            'Consola',
            'Audífonos',
            'Bocina',
            'Cargador',
            'Cable',
            'Funda',
            'Mica',
            'Memoria USB',
            'Disco Duro',
            'SSD',
            'Accesorio',
        ];

        foreach ($tipos as $tipo) {
            TiposProducto::firstOrCreate(
                ['nombre' => $tipo],
                [
                    'activo' => true,
                ]
            );
        }
    }
}
