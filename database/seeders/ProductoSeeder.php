<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Cuaderno universitario',
                'descripcion' => 'Cuaderno de 100 hojas, rayado.',
                'precio' => 8500,
                'stock' => 40,
            ],
            [
                'nombre' => 'Lapicero azul',
                'descripcion' => 'Bolígrafo de tinta azul, punta media.',
                'precio' => 1500,
                'stock' => 120,
            ],
            [
                'nombre' => 'Mochila escolar',
                'descripcion' => 'Mochila con dos compartimentos y bolsillo frontal.',
                'precio' => 65000,
                'stock' => 15,
            ],
            [
                'nombre' => 'Resma de papel',
                'descripcion' => 'Paquete de 500 hojas tamaño carta.',
                'precio' => 18000,
                'stock' => 30,
            ],
            [
                'nombre' => 'Marcador permanente',
                'descripcion' => 'Marcador negro de punta gruesa.',
                'precio' => 3200,
                'stock' => 50,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::query()->create($producto);
        }
    }
}
