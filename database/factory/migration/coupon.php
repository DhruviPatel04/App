<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCouponsTable extends Migration
{
    /**
     * Create the coupons table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id(); // Primary key

            // Coupon details
            $table->string('code')->unique(); // Unique coupon code
            $table->enum('type', ['fixed', 'percent'])->default('fixed'); // Discount type
            $table->decimal('value', 20, 2); // Discount amount

            $table->enum('status', ['active', 'inactive'])->default('inactive'); // Coupon status

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the coupons table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coupons');
    }
}
