<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salida_id')->unique()->constrained('salidas')->onDelete('cascade');
            $table->string('numero_factura', 30)->unique();
            $table->decimal('subtotal', 14, 2);
            $table->decimal('iva', 14, 2)->default(0);
            $table->decimal('total', 14, 2);
            $table->string('estado', 20)->default('emitida');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};