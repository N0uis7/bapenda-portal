<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('uppds', function (Blueprint $table) {
            $table->string('maklumat_image')->nullable()->after('maps_url');
            $table->string('layanan_unggulan_image')->nullable()->after('maklumat_image');
            $table->string('sarana_prasarana_image')->nullable()->after('layanan_unggulan_image');
        });
    }

    public function down(): void
    {
        Schema::table('uppds', function (Blueprint $table) {
            $table->dropColumn([
                'maklumat_image',
                'layanan_unggulan_image',
                'sarana_prasarana_image',
            ]);
        });
    }
};
