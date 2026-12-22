<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uppds', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->string('regency', 120);
            $table->text('address');
            $table->string('phone', 60)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('operational_hours', 150)->default('Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA');
            $table->text('services')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->string('map_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uppds');
    }
};
