<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates an 'orders' table to store all order information
class CreateOrdersTable extends Migration
{
    /**
     * Create the orders table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)
            $table->string('order_number')->unique(); // Unique order number
            $table->unsignedBigInteger('user_id')->nullable(); // Reference to the user who placed the order
            $table->float('sub_total'); // Subtotal amount before shipping & discount
            $table->unsignedBigInteger('shipping_id')->nullable(); // Reference to the shipping option
            $table->float('coupon')->nullable(); // Discount amount from a coupon
            $table->float('total_amount'); // Total order amount including discounts and shipping
            $table->integer('quantity'); // Total quantity of items in the order

            $table->enum('payment_method', ['cod', 'paypal'])->default('cod'); 
            // Payment method: 'cod' = cash on delivery, 'paypal' = PayPal

            $table->enum('payment_status', ['paid', 'unpaid'])->default('unpaid'); 
            // Payment status

            $table->enum('status', ['new', 'process', 'delivered', 'cancel'])->default('new'); 
            // Current status of the order

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL'); 
            // If user is deleted, keep order but set user_id to null
            $table->foreign('shipping_id')->references('id')->on('shippings')->onDelete('SET NULL'); 
            // If shipping option is deleted, keep order but set shipping_id to null

            // Customer details
            $table->string('first_name'); // Customer's first name
            $table->string('last_name'); // Customer's last name
            $table->string('email'); // Customer's email
            $table->string('phone'); // Customer's phone number
            $table->string('country'); // Customer's country
            $table->string('post_code')->nullable(); // Optional postal code
            $table->text('address1'); // Primary address line
            $table->text('address2')->nullable(); // Optional secondary address line

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the orders table.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders'); // Deletes the 'orders' table if it exists
    }
}
