<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductReviewsTable extends Migration
{
    /**
     * Create the product_reviews table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id(); // Primary key

            // References
            $table->unsignedBigInteger('product_id')->nullable(); // The product being reviewed
            $table->unsignedBigInteger('user_id')->nullable(); // User who submitted the review

            // Review details
            $table->tinyInteger('rating')->default(0); // Rating given by user
            $table->text('comment')->nullable(); // Optional review text
            $table->enum('status', ['active', 'inactive'])->default('active'); // Review visibility status

            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('SET NULL');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL');

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the product_reviews table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_reviews');
    }
}
