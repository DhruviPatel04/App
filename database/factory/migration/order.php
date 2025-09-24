<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Create the orders table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('order_number')->unique(); // Unique order number
            $table->unsignedBigInteger('user_id')->nullable(); // Reference to the user
            $table->float('sub_total'); // Subtotal amount before shipping & discount
            $table->unsignedBigInteger('shipping_id')->nullable(); // Shipping option
            $table->float('coupon')->nullable(); // Coupon discount if any
            $table->float('total_amount'); // Total order amount
            $table->integer('quantity'); // Total quantity of items
            $table->enum('payment_method', ['cod', 'paypal'])->default('cod'); // Payment method
            $table->enum('payment_status', ['paid', 'unpaid'])->default('unpaid'); // Payment status
            $table->enum('status', ['new', 'process', 'delivered', 'cancel'])->default('new'); // Order status

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL');
            $table->foreign('shipping_id')->references('id')->on('shippings')->onDelete('SET NULL');

            // Customer details
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('country');
            $table->string('post_code')->nullable();
            $table->text('address1');
            $table->text('address2')->nullable();

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the orders table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
