<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('salidas', function (Blueprint $table) {
            $table->foreignId('cliente_id')->nullable()->after('fecha')->constrained('clientes')->onDelete('restrict');
        });

        // Backfill de salidas existentes hacia clientes.
        $rows = DB::table('salidas')
            ->select('cliente_nombre', 'cliente_documento')
            ->whereNotNull('cliente_nombre')
            ->distinct()
            ->get();

        foreach ($rows as $row) {
            $documento = $row->cliente_documento ?: ('DOC-' . md5($row->cliente_nombre));

            $clienteId = DB::table('clientes')->where('documento', $documento)->value('id');

            if (!$clienteId) {
                $clienteId = DB::table('clientes')->insertGetId([
                    'nombre' => $row->cliente_nombre,
                    'documento' => $documento,
                    'tipo_documento' => 'CC',
                    'telefono' => null,
                    'ciudad' => null,
                    'email' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('salidas')
                ->where('cliente_nombre', $row->cliente_nombre)
                ->where(function ($query) use ($row) {
                    if ($row->cliente_documento === null) {
                        $query->whereNull('cliente_documento');
                    } else {
                        $query->where('cliente_documento', $row->cliente_documento);
                    }
                })
                ->update(['cliente_id' => $clienteId]);
        }

        Schema::table('salidas', function (Blueprint $table) {
            $table->dropColumn(['cliente_nombre', 'cliente_documento']);
        });
    }

    public function down(): void
    {
        Schema::table('salidas', function (Blueprint $table) {
            $table->string('cliente_nombre', 150)->nullable();
            $table->string('cliente_documento', 20)->nullable();
        });

        $salidas = DB::table('salidas')->select('id', 'cliente_id')->whereNotNull('cliente_id')->get();

        foreach ($salidas as $salida) {
            $cliente = DB::table('clientes')->where('id', $salida->cliente_id)->first();

            DB::table('salidas')
                ->where('id', $salida->id)
                ->update([
                    'cliente_nombre' => $cliente?->nombre,
                    'cliente_documento' => $cliente?->documento,
                ]);
        }

        Schema::table('salidas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cliente_id');
        });
    }
};