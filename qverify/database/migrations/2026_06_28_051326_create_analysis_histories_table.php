<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analysis_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('input_type');
            $table->text('content');
            $table->decimal('real_percentage', 5, 2)->default(0);
            $table->decimal('fake_percentage', 5, 2)->default(0);
            $table->decimal('confidence_score', 5, 2)->default(0);
            $table->text('explanation')->nullable();
            $table->string('result')->default('Uncertain');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_histories');
    }
};
