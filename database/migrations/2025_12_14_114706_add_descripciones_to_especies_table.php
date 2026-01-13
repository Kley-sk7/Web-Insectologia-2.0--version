<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('especies', function (Blueprint $table) {
        $table->text('descripcion_completa')->nullable()->after('detalle_general');
        $table->text('descripcion_cabeza')->nullable()->after('descripcion_completa');
        $table->text('descripcion_torax')->nullable()->after('descripcion_cabeza');
        $table->text('descripcion_abdomen')->nullable()->after('descripcion_torax');
        $table->text('descripcion_patas')->nullable()->after('descripcion_abdomen');
        $table->text('descripcion_alas')->nullable()->after('descripcion_patas');
        $table->text('descripcion_ojos')->nullable()->after('descripcion_alas');
        $table->text('descripcion_antenas')->nullable()->after('descripcion_ojos');
        $table->text('descripcion_apendices')->nullable()->after('descripcion_antenas');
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
            'descripcion_patas',
            'descripcion_alas',
            'descripcion_ojos',
            'descripcion_antenas',
            'descripcion_apendices'
        ]);
    });
}
};
