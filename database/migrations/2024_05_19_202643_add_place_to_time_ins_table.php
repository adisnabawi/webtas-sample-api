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
            $table->string('place_in')->nullable();
            $table->string('place_out')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('time_ins', function (Blueprint $table) {
            $table->dropColumn('place_in');
            $table->dropColumn('place_out');
        });
    }
};
