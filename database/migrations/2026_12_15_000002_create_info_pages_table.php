<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('info_pages', function (Blueprint $table) {
            $table->id();
            $table->string('section', 20)->index(); // 'data' or 'ppid'
            $table->string('slug', 120);
            $table->string('source_key', 80)->nullable();
            $table->string('title', 255);
            $table->string('subtitle', 500)->nullable();
            $table->string('icon', 80)->default('bi bi-file-earmark-text');
            $table->json('content_blocks')->nullable();
            $table->json('documents')->nullable();
            $table->json('tables')->nullable();
            $table->json('images')->nullable();
            $table->json('embeds')->nullable();
            $table->string('featured_image')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['section', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('info_pages');
    }
};
