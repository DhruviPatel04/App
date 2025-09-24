<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWishlistsTable extends Migration
{
    /**
     * Create the wishlists table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id(); // Primary key

            // References to related entities
            $table->unsignedBigInteger('user_id')->nullable(); // User who added the wishlist item
            $table->unsignedBigInteger('product_id'); // Product added to wishlist
            $table->unsignedBigInteger('cart_id')->nullable(); // Optional linked cart

            // Product details
            $table->float('unit_price'); // Price per item
            $table->integer('qty'); // Quantity selected
            $table->float('total_amount'); // Total amount (unit_price * qty)

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('CASCADE');
            $table->foreign('cart_id')->references('id')->on('carts')->onDelete('SET NULL');

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the wishlists table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wishlists');
    }
}
