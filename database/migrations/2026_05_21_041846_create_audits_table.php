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
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            $table->string('user_name')->nullable();
            
            // Polimorfismo: Guarda el nombre del modelo (ej. Post) y su ID
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            
            $table->string('action'); // create, update, delete
            
            // Campos JSON para ver exactamente qué cambió
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            
            // Metadatos de conexión
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            
            // Índice para que las búsquedas por modelo sean súper rápidas
            $table->index(['model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
