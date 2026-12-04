<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->decimal('numero', 4, 0)->unique();
            $table->string('nombre');
            $table->string('apellidos')->nullable();
            $table->date('fecha_nac');
            $table->decimal('codpostal', 5, 0);
            $table->decimal('telefono', 14, 0)->nullable();
            $table->foreignId('departamento_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
