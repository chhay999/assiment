<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Rooms created before properties existed keep a null property_id. They
     * stay visible in the backend but cannot be booked until one is assigned.
     */
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->foreignId('property_id')->nullable()->after('id')->constrained();
            $table->unsignedTinyInteger('capacity')->default(2)->after('floor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropConstrainedForeignId('property_id');
            $table->dropColumn('capacity');
        });
    }
};
