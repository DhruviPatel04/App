<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartsTable extends Migration
{
    /**
     * Create the carts table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id(); // Primary key

            // References to related records
            $table->unsignedBigInteger('user_id')->nullable(); // User who added to cart
            $table->unsignedBigInteger('product_id'); // Product added to cart
            $table->unsignedBigInteger('order_id')->nullable(); // Associated order, if checked out

            // Cart item details
            $table->integer('quantity'); // Quantity of product
            $table->float('price'); // Price per product
            $table->float('amount'); // Total price = quantity * price
            $table->enum('status', ['new', 'progress', 'delivered', 'cancel'])->default('new'); // Current status of cart item

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('CASCADE');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('CASCADE');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('SET NULL');

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the carts table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('carts');
    }
}
