<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producciones', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->date('fecha_produccion');
            $table->foreignId('user_id')->constrained('users')->comment('Usuario que registra');
            $table->string('lote', 50)->nullable();
            $table->text('observaciones')->nullable();
            $table->enum('estado', ['en_proceso', 'finalizado', 'cancelado'])->default('en_proceso');
            $table->decimal('costo_total', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producciones');
    }
};