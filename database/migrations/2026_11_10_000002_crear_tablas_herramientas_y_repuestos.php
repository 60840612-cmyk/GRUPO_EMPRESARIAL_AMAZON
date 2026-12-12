<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('herramientas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 150);
            $table->string('marca', 80)->nullable();
            $table->string('numero_serie', 80)->nullable();
            $table->string('categoria', 80)->nullable();
            $table->string('ubicacion', 100)->nullable();
            $table->string('estado', 30)->default('disponible'); // disponible, asignada, mantenimiento, danada, baja
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('repuestos', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 40)->unique();
            $table->string('nombre', 180);
            $table->string('marca', 80)->nullable();
            $table->string('categoria', 80)->nullable();
            $table->string('vehiculos_compatibles', 255)->nullable();
            $table->string('unidad', 20)->default('UND');
            $table->string('ubicacion', 80)->nullable();
            $table->decimal('precio_costo', 10, 2)->default(0);
            $table->decimal('precio_venta', 10, 2)->default(0);
            $table->integer('stock_actual')->default(0);
            $table->integer('stock_minimo')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repuestos');
        Schema::dropIfExists('herramientas');
    }
};

