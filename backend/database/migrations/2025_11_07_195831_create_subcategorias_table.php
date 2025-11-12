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
        Schema::create('subcategorias', function (Blueprint $table) {
            $table->id('id_subcategoria');
            $table->foreignId('id_categoria')
                ->constrained('categorias', 'id_categoria')
                ->onDelete('cascade');
            $table->string('nombre_subcategoria', 100);
            $table->string('hashtag_subcategoria', 100);
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('subcategorias');
    }
};
