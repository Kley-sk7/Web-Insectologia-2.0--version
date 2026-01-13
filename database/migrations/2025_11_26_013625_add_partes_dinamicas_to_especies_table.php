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
        Schema::table('especies', function (Blueprint $table) {
            $table->json('partes_dinamicas')->nullable()->after('tipo_metamorfosis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('especies', function (Blueprint $table) {
            $table->dropColumn('partes_dinamicas');
        });
    }
};