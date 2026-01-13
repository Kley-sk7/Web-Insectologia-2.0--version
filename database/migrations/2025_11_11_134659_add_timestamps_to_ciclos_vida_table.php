<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // En tu migración de ciclos_vida
public function up()
{
    Schema::create('ciclos_vida', function (Blueprint $table) {
        $table->id();
        $table->foreignId('especie_id')->constrained()->onDelete('cascade');
        $table->string('etapa');
        $table->text('descripcion')->nullable(); // ✅ Esta columna debe existir
        $table->text('alimentacion')->nullable();
        $table->text('habitat')->nullable();
        $table->json('metodos_control')->nullable();
        $table->text('detalle_control')->nullable();
        $table->string('ruta_imagen')->nullable();
        $table->timestamps();
    });
}
    public function down()
    {
        Schema::table('ciclos_vida', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }
};