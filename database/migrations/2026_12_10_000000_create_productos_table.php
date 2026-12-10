<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('seccion');
            $table->decimal('precio', 8, 2);
            $table->unsignedInteger('stock');
            $table->date('fecha_caducidad')->nullable();
            $table->timestamps();
        });

        $now = now();

        DB::table('productos')->insert([
            ['nombre' => 'Leche entera 1L', 'seccion' => 'Lacteos', 'precio' => 1.15, 'stock' => 42, 'fecha_caducidad' => '2027-01-18', 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'Pan integral', 'seccion' => 'Panaderia', 'precio' => 2.35, 'stock' => 18, 'fecha_caducidad' => '2026-12-14', 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'Manzanas rojas (kg)', 'seccion' => 'Fruta', 'precio' => 2.49, 'stock' => 30, 'fecha_caducidad' => null, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'Arroz redondo 1kg', 'seccion' => 'Despensa', 'precio' => 1.89, 'stock' => 55, 'fecha_caducidad' => '2028-03-01', 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'Yogur natural pack 4', 'seccion' => 'Lacteos', 'precio' => 2.10, 'stock' => 24, 'fecha_caducidad' => '2026-12-22', 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'Cafe molido 250g', 'seccion' => 'Desayuno', 'precio' => 4.75, 'stock' => 16, 'fecha_caducidad' => '2027-08-30', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
