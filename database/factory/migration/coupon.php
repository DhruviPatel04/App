<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'coupons' table to store discount coupons
class CreateCouponsTable extends Migration
{
    /**
     * Create the coupons table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            // Coupon details
            $table->string('code')->unique(); // Unique coupon code
            $table->enum('type', ['fixed', 'percent'])->default('fixed'); 
            // Type of discount: 'fixed' = fixed amount, 'percent' = percentage
            $table->decimal('value', 20, 2); // Discount amount (supports large numbers with 2 decimal places)

            $table->enum('status', ['active', 'inactive'])->default('inactive'); 
            // Coupon status: active or inactive, default is inactive

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the coupons table.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coupons'); // Deletes the 'coupons' table if it exists
    }
}
