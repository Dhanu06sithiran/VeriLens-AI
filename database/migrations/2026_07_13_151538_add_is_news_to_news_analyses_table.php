<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_analyses', function (Blueprint $table) {
            $table->boolean('is_news')->default(true)->after('result_status');
        });
    }

    public function down(): void
    {
        Schema::table('news_analyses', function (Blueprint $table) {
            $table->dropColumn('is_news');
        });
    }
};