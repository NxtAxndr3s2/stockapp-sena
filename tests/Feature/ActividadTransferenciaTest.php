<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Subcategoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActividadTransferenciaTest extends TestCase
{
    use RefreshDatabase;

    public function test_flujo_completo_de_entradas_salidas_auditoria_y_filtros(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $categoria = Categoria::create([
            'nombre' => 'Categoria test',
            'descripcion' => 'Categoria para prueba',
        ]);

        $subcategoria = Subcategoria::create([
            'nombre' => 'Subcategoria test',
            'descripcion' => 'Subcategoria para prueba',
            'categoria_id' => $categoria->id,
        ]);

        $proveedor = Proveedor::create([
            'nombre' => 'Proveedor test',
            'nit' => '900111222-1',
            'telefono' => '3001234567',
            'ciudad' => 'Bogota',
            'email' => 'proveedor@test.com',
        ]);

        $cliente = Cliente::create([
            'nombre' => 'Cliente test',
            'documento' => '1234567890',
            'tipo_documento' => 'CC',
            'telefono' => '3010000000',
            'ciudad' => 'Bogota',
            'email' => 'cliente@test.com',
        ]);

        $productoA = Producto::create([
            'nombre' => 'Producto A',
            'referencia' => 'TST-A-001',
            'subcategoria_id' => $subcategoria->id,
            'stock_actual' => 0,
            'stock_minimo' => 1,
            'precio_compra' => 100,
            'precio_venta' => 150,
            'estado' => true,
        ]);

        $productoB = Producto::create([
            'nombre' => 'Producto B',
            'referencia' => 'TST-B-001',
            'subcategoria_id' => $subcategoria->id,
            'stock_actual' => 0,
            'stock_minimo' => 1,
            'precio_compra' => 200,
            'precio_venta' => 260,
            'estado' => true,
        ]);

        $productoC = Producto::create([
            'nombre' => 'Producto C',
            'referencia' => 'TST-C-001',
            'subcategoria_id' => $subcategoria->id,
            'stock_actual' => 0,
            'stock_minimo' => 1,
            'precio_compra' => 300,
            'precio_venta' => 390,
            'estado' => true,
        ]);

        // 5) Registrar entrada con 3 productos y validar stock.
        $this->post(route('entradas.store'), [
            'proveedor_id' => $proveedor->id,
            'fecha' => now()->toDateString(),
            'observaciones' => 'Entrada de prueba',
            'productos' => [
                ['id' => $productoA->id, 'cantidad' => 10, 'precio' => 100],
                ['id' => $productoB->id, 'cantidad' => 5, 'precio' => 200],
                ['id' => $productoC->id, 'cantidad' => 8, 'precio' => 300],
            ],
        ])->assertRedirect(route('entradas.index'));

        $this->assertDatabaseHas('productos', ['id' => $productoA->id, 'stock_actual' => 10]);
        $this->assertDatabaseHas('productos', ['id' => $productoB->id, 'stock_actual' => 5]);
        $this->assertDatabaseHas('productos', ['id' => $productoC->id, 'stock_actual' => 8]);

        // 6) Registrar salida con 2 productos y validar que disminuye.
        $this->post(route('salidas.store'), [
            'fecha' => now()->toDateString(),
            'cliente_id' => $cliente->id,
            'observaciones' => 'Salida de prueba',
            'productos' => [
                ['id' => $productoA->id, 'cantidad' => 2, 'precio' => 150],
                ['id' => $productoB->id, 'cantidad' => 1, 'precio' => 260],
            ],
        ])->assertRedirect(route('salidas.index'));

        $this->assertDatabaseHas('productos', ['id' => $productoA->id, 'stock_actual' => 8]);
        $this->assertDatabaseHas('productos', ['id' => $productoB->id, 'stock_actual' => 4]);
        $this->assertDatabaseHas('facturas', ['salida_id' => 1]);

        // 7) Intentar salida con stock insuficiente y validar rechazo.
        $this->from(route('salidas.create'))
            ->post(route('salidas.store'), [
                'fecha' => now()->toDateString(),
                'cliente_id' => $cliente->id,
                'observaciones' => 'Salida invalida',
                'productos' => [
                    ['id' => $productoA->id, 'cantidad' => 999, 'precio' => 150],
                ],
            ])
            ->assertRedirect(route('salidas.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('salidas', 1);
        $this->assertDatabaseHas('productos', ['id' => $productoA->id, 'stock_actual' => 8]);

        // 8) Verificar auditoria: 3 movimientos entrada + 2 salida = 5.
        $this->assertDatabaseCount('movimientos', 5);
        $this->assertDatabaseHas('movimientos', [
            'producto_id' => $productoA->id,
            'tipo' => 'entrada',
            'stock_antes' => 0,
            'stock_despues' => 10,
        ]);
        $this->assertDatabaseHas('movimientos', [
            'producto_id' => $productoA->id,
            'tipo' => 'salida',
            'stock_antes' => 10,
            'stock_despues' => 8,
        ]);

        // 9) Filtros de auditoria.
        $this->get(route('movimientos.index', ['tipo' => 'salida']))
            ->assertOk()
            ->assertViewHas('movimientos', fn($p) => $p->total() === 2);

        $this->get(route('movimientos.index', ['producto_id' => $productoA->id]))
            ->assertOk()
            ->assertViewHas('movimientos', fn($p) => $p->total() === 2);

        $hoy = now()->toDateString();
        $this->get(route('movimientos.index', ['desde' => $hoy, 'hasta' => $hoy]))
            ->assertOk()
            ->assertViewHas('movimientos', fn($p) => $p->total() === 5);
    }
}