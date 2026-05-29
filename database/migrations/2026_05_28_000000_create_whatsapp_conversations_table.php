<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_conversations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asesor_id')->nullable();
            $table->string('whatsapp_number'); // Phone number from Meta
            $table->json('extracted_data')->default('{}'); // Datos extraidos {visitas, captaciones_letrero, ...}
            $table->json('conversation_history')->default('[]'); // Historial de mensajes
            $table->enum('status', ['waiting_input', 'confirming_data', 'completed', 'error'])->default('waiting_input');
            $table->enum('stage', ['initial', 'extracting', 'validating', 'confirmed', 'failed'])->default('initial');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->foreign('asesor_id')->references('id')->on('usuarios')->onDelete('set null');
            $table->index('whatsapp_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_conversations');
    }
};
