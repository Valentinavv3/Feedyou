<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('respuestas_usuarios', function (Blueprint $table) {
            $table->id('id_respuesta');
            $table->string('correo', 100);
            $table->foreignId('id_pregunta')->constrained('preguntas', 'id_pregunta')->onDelete('cascade');
            $table->foreignId('id_categoria')->constrained('categorias', 'id_categoria')->onDelete('cascade');
            $table->foreignId('id_subcategoria')->constrained('subcategorias', 'id_subcategoria')->onDelete('cascade');
            $table->boolean('seleccion')->default(0);
            $table->dateTime('fecha_respuesta')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamps();

            $table->foreign('correo')->references('correo')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestas_usuarios');
    }
};
