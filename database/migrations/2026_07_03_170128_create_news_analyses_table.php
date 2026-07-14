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
        Schema::create('news_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('input_type', ['url', 'text', 'image']);
            $table->text('input_content');
            $table->enum('result_status', ['real', 'fake', 'uncertain']);
            $table->decimal('real_percentage', 5, 2);
            $table->decimal('fake_percentage', 5, 2);
            $table->decimal('confidence_level', 5, 2);
            $table->decimal('accuracy_level', 5, 2);
            $table->text('ai_explanation');
            $table->json('detected_keywords')->nullable();
            $table->integer('analysis_time_ms');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_analyses');
    }
};
