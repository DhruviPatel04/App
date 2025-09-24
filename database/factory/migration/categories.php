<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'categories' table to store product categories
class CreateCategoriesTable extends Migration
{
    /**
     * Run the migration to create the categories table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            $table->string('category_name'); // Name of the category
            $table->string('category_slug')->unique(); // URL-friendly version of the name, must be unique
            $table->enum('category_status', ['active', 'inactive'])->default('active'); // Status of the category, default is active

            // Optional parent category for subcategories
            $table->unsignedBigInteger('parent_id')->nullable(); // Reference to parent category, can be null
            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('set null'); 
            // If parent category is deleted, set parent_id to null

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Reverse the migration and drop the categories table.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories'); // Deletes the 'categories' table if it exists
    }
}
