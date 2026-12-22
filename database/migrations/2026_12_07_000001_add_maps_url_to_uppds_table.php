<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('uppds', 'maps_url')) {
            Schema::table('uppds', function (Blueprint $table) {
                $table->text('maps_url')->nullable()->after('map_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('uppds', 'maps_url')) {
            Schema::table('uppds', function (Blueprint $table) {
                $table->dropColumn('maps_url');
            });
        }
    }
};
