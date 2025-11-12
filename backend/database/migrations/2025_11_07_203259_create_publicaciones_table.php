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
        Schema::create('publicaciones', function (Blueprint $table) {
            $table->id('id_publicacion');
            $table->string('correo_autor', 100);
            $table->foreignId('id_categoria')->constrained('categorias', 'id_categoria')->onDelete('cascade');
            $table->foreignId('id_subcategoria')->constrained('subcategorias', 'id_subcategoria')->onDelete('cascade');
            $table->string('titulo', 255);
            $table->text('descripcion');
            $table->enum('tipo', ['video', 'imagen', 'articulo']);
            $table->string('url_media', 500)->nullable();
            $table->string('enlace_externo', 500)->nullable();
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->dateTime('fecha_publicacion')->useCurrent();
            $table->timestamps();

            $table->foreign('correo_autor')->references('correo')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicaciones');
    }
};
