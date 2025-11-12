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
        Schema::create('chat_youbot', function (Blueprint $table) {
            $table->id('id_chat');
            $table->string('correo', 100);
            $table->text('pregunta');
            $table->text('respuesta');
            $table->enum('tipo', ['usuario', 'bot'])->notNull();
            $table->text('conversacion_completa')->nullable();
            $table->dateTime('fecha')->useCurrent();
            $table->timestamps();

            $table->foreign('correo')->references('correo')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_youbot');
    }
};
