<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kb_ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('audience')->default('staff'); // staff|customer
            $table->string('title')->nullable();
            $table->timestamps();
        });

        Schema::create('kb_ai_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('kb_ai_conversations')->cascadeOnDelete();
            $table->string('role'); // user|assistant|system
            $table->longText('content');
            $table->json('citations')->nullable();
            $table->json('retrieved_codes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kb_ai_messages');
        Schema::dropIfExists('kb_ai_conversations');
    }
};
