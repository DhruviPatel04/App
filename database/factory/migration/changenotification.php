<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration adds an 'id' column to the 'notifications' table
return new class extends Migration
{
    /**
     * Run the migrations.
     * This runs when you execute `php artisan migrate`.
     */
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->id(); // Add a new 'id' column as the primary key
        });
    }

    /**
     * Reverse the migrations.
     * This runs when you execute `php artisan migrate:rollback`.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn('id'); // Remove the 'id' column if rolling back
        });
    }
};
