<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Max occupancy for guest count filtering
            $table->unsignedTinyInteger('max_adults')->default(2)->after('description');
            $table->unsignedTinyInteger('max_children')->default(0)->after('max_adults');

            // JSON array of amenity slugs: ["wifi","pool","breakfast","parking","gym","spa","ac","tv"]
            $table->json('amenities')->nullable()->after('max_children');

            // Cached average rating — updated by ReviewController on approve/delete
            $table->decimal('cached_rating', 3, 2)->nullable()->after('amenities');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['max_adults', 'max_children', 'amenities', 'cached_rating']);
        });
    }
};
