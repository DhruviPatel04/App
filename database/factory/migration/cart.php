<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'carts' table to store shopping cart items
class CreateCartsTable extends Migration
{
    /**
     * Create the carts table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            // References to related records
            $table->unsignedBigInteger('user_id')->nullable(); // User who added the item to the cart (optional)
            $table->unsignedBigInteger('product_id'); // Product added to the cart
            $table->unsignedBigInteger('order_id')->nullable(); // Associated order if the cart item is checked out

            // Cart item details
            $table->integer('quantity'); // How many of this product
            $table->float('price'); // Price per product
            $table->float('amount'); // Total price = quantity * price
            $table->enum('status', ['new', 'progress', 'delivered', 'cancel'])->default('new'); // Current status of the cart item

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('CASCADE'); // Delete cart items if user is deleted
            $table->foreign('product_id')->references('id')->on('products')->onDelete('CASCADE'); // Delete cart items if product is deleted
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('SET NULL'); // Keep cart item but remove order reference if order is deleted

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the carts table.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('carts'); // Deletes the 'carts' table if it exists
    }
}
