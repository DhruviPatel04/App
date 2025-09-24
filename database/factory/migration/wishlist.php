<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'wishlists' table to store products that users want to save
class CreateWishlistsTable extends Migration
{
    /**
     * Create the wishlists table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            // References to related entities
            $table->unsignedBigInteger('user_id')->nullable(); // User who added the item
            $table->unsignedBigInteger('product_id'); // Product added to wishlist
            $table->unsignedBigInteger('cart_id')->nullable(); // Optional linked cart item

            // Product details
            $table->float('unit_price'); // Price per item
            $table->integer('qty'); // Quantity selected
            $table->float('total_amount'); // Total price = unit_price * qty

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL'); 
            // If user is deleted, keep wishlist item but set user_id to null
            $table->foreign('product_id')->references('id')->on('products')->onDelete('CASCADE'); 
            // If product is deleted, remove the wishlist item
            $table->foreign('cart_id')->references('id')->on('carts')->onDelete('SET NULL'); 
            // If linked cart is deleted, keep wishlist item but set cart_id to null

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the wishlists table if rolling back.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wishlists'); // Deletes the 'wishlists' table if it exists
    }
}
