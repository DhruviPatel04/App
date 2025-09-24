<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'post_categories' table to store categories for blog posts
class CreatePostCategoriesTable extends Migration
{
    /**
     * Create the post_categories table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post_categories', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            $table->string('category_name'); // Name of the category
            $table->string('category_slug')->unique(); 
            // URL-friendly version of the name, must be unique

            $table->enum('category_status', ['active', 'inactive'])->default('active'); 
            // Status of the category, default is active

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the post_categories table if rolling back.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('post_categories'); 
        // Deletes the 'post_categories' table if it exists
    }
}
