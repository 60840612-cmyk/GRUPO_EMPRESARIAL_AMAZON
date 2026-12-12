<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asignaciones_herramientas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('herramienta_id')->constrained('herramientas')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('tecnico_id')->constrained('tecnicos')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('orden_trabajo_id')->nullable()->constrained('ordenes_trabajo')->nullOnDelete();
            $table->foreignId('asignado_por')->constrained('usuarios')->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fecha_asignacion');
            $table->string('condicion_entrega', 255)->nullable();
            $table->dateTime('fecha_devolucion')->nullable();
            $table->foreignId('recibido_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->string('condicion_devolucion', 255)->nullable();
            $table->string('estado', 30)->default('prestada'); // prestada, devuelta, danada, perdida
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index(['herramienta_id', 'estado']);
        });

        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repuesto_id')->constrained('repuestos')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('tipo', 20); // entrada, salida, ajuste
            $table->string('motivo', 50); // compra_proveedor, consumo_ot, devolucion_ot, ajuste_fisico
            $table->integer('cantidad');
            $table->decimal('costo_unitario', 10, 2)->default(0);
            $table->integer('stock_anterior');
            $table->integer('stock_posterior');
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
            $table->foreignId('orden_trabajo_id')->nullable()->constrained('ordenes_trabajo')->nullOnDelete();
            $table->string('documento_referencia', 80)->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fecha_movimiento');
            $table->timestamps();

            $table->index(['repuesto_id', 'fecha_movimiento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
        Schema::dropIfExists('asignaciones_herramientas');
    }
};

