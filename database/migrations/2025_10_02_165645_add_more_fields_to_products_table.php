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
        Schema::table('products', function (Blueprint $table) {
            // الصورة الرئيسية
            $table->string('main_image')->nullable()->after('name');

            // صور إضافية (JSON)
            $table->json('images')->nullable()->after('main_image');

            // الألوان (JSON)
            $table->json('colors')->nullable()->after('images');

            // السعات (JSON)
            $table->json('capacities')->nullable()->after('colors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['main_image', 'images', 'colors', 'capacities']);
        });
    }
};
