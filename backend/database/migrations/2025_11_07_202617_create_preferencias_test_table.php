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
        Schema::create('preferencias_test', function (Blueprint $table) {
            $table->id('id_preferencia');
            $table->string('correo', 100);
            $table->foreignId('id_categoria')->constrained('categorias', 'id_categoria')->onDelete('cascade');
            $table->foreignId('id_subcategoria')->constrained('subcategorias', 'id_subcategoria')->onDelete('cascade');
            $table->timestamps();

            $table->foreign('correo')->references('correo')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preferencias_test');
    }
};
