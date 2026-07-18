<?php

namespace Database\Seeders;

use App\Models\EstadosReparacion;
use Illuminate\Database\Seeder;

class EstadoReparacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [

            [
                'nombre' => 'Recibido',
                'color' => '#3B82F6',
                'icono' => 'package',
            ],

            [
                'nombre' => 'En diagnóstico',
                'color' => '#F59E0B',
                'icono' => 'search',
            ],

            [
                'nombre' => 'Esperando autorización',
                'color' => '#8B5CF6',
                'icono' => 'shield-check',
            ],

            [
                'nombre' => 'Esperando refacción',
                'color' => '#EC4899',
                'icono' => 'clock',
            ],

            [
                'nombre' => 'En reparación',
                'color' => '#F97316',
                'icono' => 'wrench',
            ],

            [
                'nombre' => 'Reparado',
                'color' => '#22C55E',
                'icono' => 'check-circle',
            ],

            [
                'nombre' => 'Entregado',
                'color' => '#10B981',
                'icono' => 'truck',
            ],

            [
                'nombre' => 'Cancelado',
                'color' => '#EF4444',
                'icono' => 'x-circle',
            ],

        ];

        foreach ($estados as $estado) {

            EstadosReparacion::firstOrCreate(
                ['nombre' => $estado['nombre']],
                [
                    'color' => $estado['color'],
                    'icono' => $estado['icono'],
                    'activo' => true,
                ]
            );

        }
    }
}
