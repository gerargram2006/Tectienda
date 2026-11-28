<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Seed de categorías base para el catálogo de productos.
     */
    public function run(): void
    {
        $categorias = [
            'Computación',
            'Audio y Video',
            'Periféricos',
            'Almacenamiento',
            'Impresión',
        ];

        foreach ($categorias as $nombre) {
            Categoria::updateOrCreate(['nombre' => $nombre]);
        }
    }
}
