<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Category;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::pluck('id')->toArray();
        if (empty($categoryIds)) {
            $category = Category::create(['name' => 'General', 'description' => 'Categoría general']);
            $categoryIds = [$category->id];
        }

        $productos = [
            [
                'nombre_producto' => 'Laptop Dell XPS 15',
                'descripcion_producto' => 'Potente laptop para diseño y programación.',
                'fecha_producto' => now(),
                'stock' => 10,
                'category_id' => $categoryIds[0],
            ],
            [
                'nombre_producto' => 'Monitor Samsung 27"',
                'descripcion_producto' => 'Monitor curvo 4K para máxima productividad.',
                'fecha_producto' => now(),
                'stock' => 5,
                'category_id' => $categoryIds[0],
            ],
            [
                'nombre_producto' => 'Teclado Mecánico RGB',
                'descripcion_producto' => 'Teclado con switches cherry blue.',
                'fecha_producto' => now(),
                'stock' => 20,
                'category_id' => $categoryIds[0],
            ],
            [
                'nombre_producto' => 'Mouse Gaming Logitech',
                'descripcion_producto' => 'Sensor de alta precisión 16k DPI.',
                'fecha_producto' => now(),
                'stock' => 2,
                'category_id' => $categoryIds[0],
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
