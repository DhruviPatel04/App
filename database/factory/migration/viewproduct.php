<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration adds a 'view_count' column to the 'products' table
return new class extends Migration
{
    /**
     * Apply the migration.
     * Adds a new column to count how many times a product has been viewed.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('view_count')->default(0); 
            // unsignedInteger = only positive numbers
            // default(0) = new products start with 0 views
        });
    }

    /**
     * Reverse the migration.
     * Removes the 'view_count' column if rolling back.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('view_count'); // Deletes the column
        });
    }
};
