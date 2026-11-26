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
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('ai_chat_enabled')->default(false);
            $table->string('ai_provider')->default('openai');
            $table->longText('openai_api_key')->nullable();
            $table->longText('gemini_api_key')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'ai_chat_enabled',
                'ai_provider',
                'openai_api_key',
                'gemini_api_key',
            ]);
        });
    }
};
