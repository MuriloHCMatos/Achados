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
        Schema::create('itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('idUser')->constrained('users');
            $table->foreignId('idTipo')->constrained('tipos');
            $table->string('nome', 50);
            $table->string('descricao', 255);
            $table->string('endereco', 255);
            $table->string('contato', 11);
            $table->double('latitude', 10, 7);
            $table->double('longitude', 10, 7);
            $table->timestamp('data');
            $table->boolean('ativo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('itens');
    }
};
