<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->decimal('precio_mayorista', 10, 2)->default(0)->after('precio_venta');
            $table->decimal('precio_minorista', 10, 2)->default(0)->after('precio_mayorista');
        });
    }

    public function down()
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn(['precio_mayorista', 'precio_minorista']);
        });
    }
};