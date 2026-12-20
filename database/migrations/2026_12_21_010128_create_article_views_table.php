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
        // лаба 14: каждый просмотр статьи — одна строка (адрес страницы и время просмотра)
        Schema::create('article_views', function (Blueprint $table) {
            $table->id();
            $table->string('url');  // адрес просмотренной статьи, например articles/5
            $table->timestamps();   // created_at — когда была просмотрена
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_views');
    }
};
