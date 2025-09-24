<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'product_reviews' table to store user reviews for products
class CreateProductReviewsTable extends Migration
{
    /**
     * Create the product_reviews table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            // References to related records
            $table->unsignedBigInteger('product_id')->nullable(); // The product being reviewed
            $table->unsignedBigInteger('user_id')->nullable(); // User who submitted the review

            // Review details
            $table->tinyInteger('rating')->default(0); // Rating given by user (e.g., 1-5)
            $table->text('comment')->nullable(); // Optional review text
            $table->enum('status', ['active', 'inactive'])->default('active'); 
            // Review visibility: active or inactive

            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('SET NULL'); 
            // If product is deleted, keep review but set product_id to null
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL'); 
            // If user is deleted, keep review but set user_id to null

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the product_reviews table.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_reviews'); // Deletes the 'product_reviews' table if it exists
    }
}
