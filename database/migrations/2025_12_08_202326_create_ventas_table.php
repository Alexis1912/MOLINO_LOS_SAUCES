<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_venta')->unique();
            $table->string('cliente')->default('Cliente General');
            $table->string('nit')->nullable();
            $table->enum('tipo_venta', ['minorista', 'mayorista'])->default('minorista');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('estado', ['completada', 'cancelada'])->default('completada');
            $table->unsignedBigInteger('usuario_id');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Foreign Keys
            $table->foreign('usuario_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('ventas');
    }
};