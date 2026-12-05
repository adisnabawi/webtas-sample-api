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
        Schema::table('time_ins', function (Blueprint $table) {
            $table->string('latitude_in')->nullable();
            $table->string('longitude_in')->nullable();
            $table->string('latitude_out')->nullable();
            $table->string('longitude_out')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('time_ins', function (Blueprint $table) {
            $table->dropColumn('latitude_in');
            $table->dropColumn('longitude_in');
            $table->dropColumn('latitude_out');
            $table->dropColumn('longitude_out');
        });
    }
};
