<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Seeder;

class MarcaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $marcas = [
            ['nombre' => 'Samsung'],
            ['nombre' => 'Apple'],
            ['nombre' => 'Motorola'],
            ['nombre' => 'Xiaomi'],
            ['nombre' => 'Huawei'],
            ['nombre' => 'Honor'],
            ['nombre' => 'Oppo'],
            ['nombre' => 'Realme'],
            ['nombre' => 'Vivo'],
            ['nombre' => 'Nokia'],
            ['nombre' => 'Sony'],
            ['nombre' => 'LG'],
            ['nombre' => 'Lenovo'],
            ['nombre' => 'HP'],
            ['nombre' => 'Dell'],
            ['nombre' => 'Asus'],
            ['nombre' => 'Acer'],
            ['nombre' => 'MSI'],
            ['nombre' => 'Nintendo'],
            ['nombre' => 'PlayStation'],
            ['nombre' => 'Xbox'],
            ['nombre' => 'JBL'],
            ['nombre' => 'Ugreen'],
            ['nombre' => 'Genérica'],
        ];

        foreach ($marcas as $marca) {
            Marca::firstOrCreate(
                ['nombre' => $marca['nombre']],
                [
                    'logo' => null,
                    'activo' => true,
                ]
            );
        }
    }
}
