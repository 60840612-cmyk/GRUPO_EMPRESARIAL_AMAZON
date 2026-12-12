<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_trabajo', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('vehiculo_id')->constrained('vehiculos')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('creado_por')->constrained('usuarios')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('kilometraje_ingreso')->default(0);
            $table->dateTime('fecha_ingreso');
            $table->dateTime('fecha_salida_estimada')->nullable();
            $table->dateTime('fecha_salida_real')->nullable();
            $table->text('motivo_ingreso')->nullable();
            $table->text('diagnostico')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('estado', 30)->default('pendiente'); // pendiente, en_proceso, pausada, finalizada, facturada, anulada
            $table->decimal('total_servicios', 10, 2)->default(0);
            $table->decimal('total_repuestos', 10, 2)->default(0);
            $table->decimal('total_general', 10, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['vehiculo_id', 'fecha_ingreso']);
            $table->index('estado');
        });

        Schema::create('orden_trabajo_servicios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_trabajo_id')->constrained('ordenes_trabajo')->cascadeOnDelete();
            $table->foreignId('servicio_id')->constrained('servicios')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('descripcion', 255)->nullable();
            $table->unsignedInteger('cantidad')->default(1);
            $table->decimal('precio_unitario', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('orden_trabajo_tecnicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_trabajo_id')->constrained('ordenes_trabajo')->cascadeOnDelete();
            $table->foreignId('tecnico_id')->constrained('tecnicos')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('rol_en_orden', 60)->nullable();
            $table->dateTime('fecha_asignacion');
            $table->timestamps();

            $table->unique(['orden_trabajo_id', 'tecnico_id']);
        });

        Schema::create('orden_trabajo_actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_trabajo_id')->constrained('ordenes_trabajo')->cascadeOnDelete();
            $table->foreignId('tecnico_id')->constrained('tecnicos')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('orden_trabajo_servicio_id')->nullable()->constrained('orden_trabajo_servicios')->nullOnDelete();
            $table->text('descripcion');
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();
            $table->decimal('horas_trabajadas', 5, 2)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('orden_trabajo_repuestos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_trabajo_id')->constrained('ordenes_trabajo')->cascadeOnDelete();
            $table->foreignId('repuesto_id')->constrained('repuestos')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('precio_unitario', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orden_trabajo_repuestos');
        Schema::dropIfExists('orden_trabajo_actividades');
        Schema::dropIfExists('orden_trabajo_tecnicos');
        Schema::dropIfExists('orden_trabajo_servicios');
        Schema::dropIfExists('ordenes_trabajo');
    }
};

