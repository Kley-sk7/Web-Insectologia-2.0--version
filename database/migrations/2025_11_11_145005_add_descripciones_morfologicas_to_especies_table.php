<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('especies', function (Blueprint $table) {
            $table->text('descripcion_completa')->nullable()->after('tipo_metamorfosis');
            $table->text('descripcion_cabeza')->nullable()->after('descripcion_completa');
            $table->text('descripcion_torax')->nullable()->after('descripcion_cabeza');
            $table->text('descripcion_abdomen')->nullable()->after('descripcion_torax');
            $table->text('descripcion_patas')->nullable()->after('descripcion_abdomen');
        });
    }

    public function down()
    {
        Schema::table('especies', function (Blueprint $table) {
            $table->dropColumn([
                'descripcion_completa',
                'descripcion_cabeza', 
                'descripcion_torax',
                'descripcion_abdomen',
                'descripcion_patas'
            ]);
        });
    }
};