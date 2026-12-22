<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->nullable();
            $table->string('session_id', 120)->nullable()->index();
            $table->string('url_path', 255)->index();
            $table->string('page_title', 255)->nullable();
            $table->text('user_agent')->nullable();
            $table->date('visit_date')->index();
            $table->timestamps();

            $table->index(['visit_date', 'session_id', 'ip_address'], 'idx_visit_unique_daily');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_visits');
    }
};
