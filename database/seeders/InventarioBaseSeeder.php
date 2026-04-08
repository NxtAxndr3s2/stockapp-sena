<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Subcategoria;
use Illuminate\Database\Seeder;

class InventarioBaseSeeder extends Seeder
{
    public function run(): void
    {
        $categoriasData = [
            ['nombre' => 'Tecnologia', 'descripcion' => 'Equipos y accesorios tecnologicos'],
            ['nombre' => 'Hogar', 'descripcion' => 'Productos para uso domestico'],
            ['nombre' => 'Oficina', 'descripcion' => 'Insumos y mobiliario de oficina'],
        ];

        foreach ($categoriasData as $categoriaData) {
            Categoria::updateOrCreate(
                ['nombre' => $categoriaData['nombre']],
                ['descripcion' => $categoriaData['descripcion']]
            );
        }

        $categoriaIds = Categoria::pluck('id', 'nombre');

        $subcategoriasData = [
            ['categoria' => 'Tecnologia', 'nombre' => 'Portatiles', 'descripcion' => 'Computadores portatiles'],
            ['categoria' => 'Tecnologia', 'nombre' => 'Accesorios TI', 'descripcion' => 'Accesorios de tecnologia'],
            ['categoria' => 'Hogar', 'nombre' => 'Cocina', 'descripcion' => 'Utensilios y equipos de cocina'],
            ['categoria' => 'Hogar', 'nombre' => 'Limpieza', 'descripcion' => 'Productos de aseo y limpieza'],
            ['categoria' => 'Oficina', 'nombre' => 'Papeleria', 'descripcion' => 'Insumos de papeleria'],
            ['categoria' => 'Oficina', 'nombre' => 'Mobiliario', 'descripcion' => 'Muebles de oficina'],
        ];

        foreach ($subcategoriasData as $subcategoriaData) {
            $categoriaId = $categoriaIds[$subcategoriaData['categoria']] ?? null;

            if (!$categoriaId) {
                continue;
            }

            Subcategoria::updateOrCreate(
                [
                    'nombre' => $subcategoriaData['nombre'],
                    'categoria_id' => $categoriaId,
                ],
                ['descripcion' => $subcategoriaData['descripcion']]
            );
        }

        $subcategoriaIds = Subcategoria::pluck('id', 'nombre');

        $productosData = [
            ['nombre' => 'Laptop Lenovo ThinkBook', 'referencia' => 'PROD-TEC-001', 'subcategoria' => 'Portatiles', 'stock_minimo' => 5, 'precio_compra' => 2200000, 'precio_venta' => 2650000],
            ['nombre' => 'Mouse inalambrico Logitech', 'referencia' => 'PROD-TEC-002', 'subcategoria' => 'Accesorios TI', 'stock_minimo' => 10, 'precio_compra' => 65000, 'precio_venta' => 95000],
            ['nombre' => 'Teclado mecanico Redragon', 'referencia' => 'PROD-TEC-003', 'subcategoria' => 'Accesorios TI', 'stock_minimo' => 8, 'precio_compra' => 140000, 'precio_venta' => 189000],
            ['nombre' => 'Licuadora Oster', 'referencia' => 'PROD-HOG-001', 'subcategoria' => 'Cocina', 'stock_minimo' => 4, 'precio_compra' => 180000, 'precio_venta' => 249000],
            ['nombre' => 'Set de cuchillos acero', 'referencia' => 'PROD-HOG-002', 'subcategoria' => 'Cocina', 'stock_minimo' => 6, 'precio_compra' => 90000, 'precio_venta' => 129000],
            ['nombre' => 'Detergente multiusos 1L', 'referencia' => 'PROD-HOG-003', 'subcategoria' => 'Limpieza', 'stock_minimo' => 12, 'precio_compra' => 12000, 'precio_venta' => 18500],
            ['nombre' => 'Resma carta x500', 'referencia' => 'PROD-OFI-001', 'subcategoria' => 'Papeleria', 'stock_minimo' => 20, 'precio_compra' => 17000, 'precio_venta' => 25000],
            ['nombre' => 'Silla ergonomica ejecutiva', 'referencia' => 'PROD-OFI-002', 'subcategoria' => 'Mobiliario', 'stock_minimo' => 3, 'precio_compra' => 320000, 'precio_venta' => 459000],
        ];

        foreach ($productosData as $productoData) {
            $subcategoriaId = $subcategoriaIds[$productoData['subcategoria']] ?? null;

            if (!$subcategoriaId) {
                continue;
            }

            Producto::updateOrCreate(
                ['referencia' => $productoData['referencia']],
                [
                    'nombre' => $productoData['nombre'],
                    'subcategoria_id' => $subcategoriaId,
                    'stock_actual' => 0,
                    'stock_minimo' => $productoData['stock_minimo'],
                    'precio_compra' => $productoData['precio_compra'],
                    'precio_venta' => $productoData['precio_venta'],
                    'estado' => true,
                ]
            );
        }

        $proveedoresData = [
            ['nombre' => 'Distribuciones Andinas', 'nit' => '900123456-1', 'telefono' => '3001112233', 'ciudad' => 'Bogota', 'email' => 'compras@andinas.co'],
            ['nombre' => 'Suministros Globales', 'nit' => '901987654-3', 'telefono' => '3104445566', 'ciudad' => 'Medellin', 'email' => 'contacto@globales.co'],
        ];

        foreach ($proveedoresData as $proveedorData) {
            Proveedor::updateOrCreate(
                ['nit' => $proveedorData['nit']],
                $proveedorData
            );
        }

        $clientesData = [
            ['nombre' => 'Carlos Ramirez', 'documento' => '1012345678', 'tipo_documento' => 'CC', 'telefono' => '3012223344', 'ciudad' => 'Bogota', 'email' => 'carlos@example.com'],
            ['nombre' => 'Ana Torres', 'documento' => '1023456789', 'tipo_documento' => 'CC', 'telefono' => '3023334455', 'ciudad' => 'Cali', 'email' => 'ana@example.com'],
            ['nombre' => 'Inversiones ABC SAS', 'documento' => '901111222-9', 'tipo_documento' => 'NIT', 'telefono' => '3206667788', 'ciudad' => 'Barranquilla', 'email' => 'ventas@abc.com'],
        ];

        foreach ($clientesData as $clienteData) {
            Cliente::updateOrCreate(
                ['documento' => $clienteData['documento']],
                $clienteData
            );
        }
    }
}