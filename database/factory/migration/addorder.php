<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration will add a new column to the 'products' table
return new class extends Migration
{
    /**
     * Run the migrations.
     * This function is executed when you run `php artisan migrate`.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Add a new column called 'order_count' to store the number of orders for each product
            // It will be an unsigned integer and default to 0
            $table->unsignedInteger('order_count')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     * This function is executed when you run `php artisan migrate:rollback`.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Remove the 'order_count' column if we rollback the migration
            $table->dropColumn('order_count');
        });
    }
};
