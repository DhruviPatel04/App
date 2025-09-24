<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'brands' table to store information about product brands
class CreateBrandsTable extends Migration
{
    /**
     * Run the migration to create the brands table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            $table->string('brand_name'); // Name of the brand
            $table->string('brand_slug')->unique(); // URL-friendly version of the name, must be unique
            $table->enum('brand_status', ['active', 'inactive'])->default('active'); 
            // Status of the brand, default is active

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Reverse the migration and drop the brands table.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('brands'); // Deletes the 'brands' table if it exists
    }
}
