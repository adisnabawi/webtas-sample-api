<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * API tokens are now stored as SHA-256 hashes. Existing plain-text tokens are
     * revoked, so every client signs in again once after this migration.
     */
    public function up(): void
    {
        DB::table('users')->whereNotNull('token')->update(['token' => null]);

        Schema::table('users', function (Blueprint $table) {
            $table->string('token', 64)->nullable()->change();
            $table->unique('token');
        });

        Schema::table('time_ins', function (Blueprint $table) {
            $table->index(['user_id', 'time_in']);
        });

        Schema::table('timein_images', function (Blueprint $table) {
            $table->index('time_in_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timein_images', function (Blueprint $table) {
            $table->dropIndex(['time_in_id']);
        });

        Schema::table('time_ins', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'time_in']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['token']);
            $table->string('token')->nullable()->change();
        });
    }
};
