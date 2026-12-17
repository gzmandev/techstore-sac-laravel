<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Productos de ejemplo de TechStore S.A.C. (precios en soles).
     * Incluye un producto con stock bajo, uno agotado y uno inactivo
     * para poder mostrar todos los estados en las capturas.
     */
    public function run(): void
    {
        $productos = [
            ['codigo' => 'LAP-001', 'nombre' => 'Laptop Lenovo IdeaPad 3 15" Ryzen 5',   'categoria' => 'Laptops',     'precio' => 2199.00, 'stock' => 14,  'estado' => 'Activo'],
            ['codigo' => 'MON-002', 'nombre' => 'Monitor LG UltraGear 24" 144Hz',         'categoria' => 'Monitores',   'precio' => 699.90,  'stock' => 22,  'estado' => 'Activo'],
            ['codigo' => 'TEC-003', 'nombre' => 'Teclado mecánico Logitech G413 TKL',     'categoria' => 'Periféricos', 'precio' => 289.00,  'stock' => 3,   'estado' => 'Activo'],
            ['codigo' => 'MOU-004', 'nombre' => 'Mouse inalámbrico Logitech M170',        'categoria' => 'Periféricos', 'precio' => 59.90,   'stock' => 60,  'estado' => 'Activo'],
            ['codigo' => 'SSD-005', 'nombre' => 'SSD Kingston NV2 1TB NVMe M.2',          'categoria' => 'Almacenamiento', 'precio' => 249.00, 'stock' => 35, 'estado' => 'Activo'],
            ['codigo' => 'AUD-006', 'nombre' => 'Audífonos Sony WH-CH520 Bluetooth',      'categoria' => 'Audio',       'precio' => 199.00,  'stock' => 0,   'estado' => 'Activo'],
            ['codigo' => 'TAB-007', 'nombre' => 'Tablet Samsung Galaxy Tab A9+ 64GB',     'categoria' => 'Tablets',     'precio' => 899.00,  'stock' => 9,   'estado' => 'Activo'],
            ['codigo' => 'IMP-008', 'nombre' => 'Impresora Epson EcoTank L3250 multifunción', 'categoria' => 'Impresoras', 'precio' => 749.00, 'stock' => 6, 'estado' => 'Inactivo'],
        ];

        foreach ($productos as $producto) {
            // updateOrCreate evita duplicados si se vuelve a ejecutar el seeder
            Producto::updateOrCreate(['codigo' => $producto['codigo']], $producto);
        }
    }
}
