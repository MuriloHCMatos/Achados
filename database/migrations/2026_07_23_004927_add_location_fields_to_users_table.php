<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Adiciona as colunas permitindo valores nulos (nullable)
            $table->string('endereco')->nullable()->after('remember_token');
            // Usamos decimal para latitude/longitude por precisão matemática
            $table->decimal('latitude', 10, 8)->nullable()->after('endereco');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove as colunas caso você precise reverter (rollback) a migration
            $table->dropColumn(['endereco', 'latitude', 'longitude']);
        });
    }
};