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
        Schema::create('interacciones', function (Blueprint $table) {
            $table->id('id_interaccion');
            $table->string('correo', 100);
            $table->foreignId('id_publicacion')->constrained('publicaciones', 'id_publicacion')->onDelete('cascade');
            $table->enum('tipo_interaccion', ['me_gusta', 'comentario', 'compartir', 'favorito']);
            $table->text('comentario')->nullable();
            $table->integer('tiempo_visualizacion')->nullable();
            $table->dateTime('fecha_interaccion')->useCurrent();
            $table->timestamps();

            $table->foreign('correo')->references('correo')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interacciones');
    }
};
