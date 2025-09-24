<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Create the products table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Product basic info
            $table->string('product_name');
            $table->string('product_slug')->unique();
            $table->text('product_summary');
            $table->longText('product_description')->nullable();
            $table->text('product_photo');

            // Inventory info
            $table->integer('product_stock')->default(1);
            $table->string('product_size')->default('M')->nullable();
            $table->enum('product_condition', ['default', 'new', 'hot'])->default('default');
            $table->boolean('is_featured')->default(false);

            // Pricing info
            $table->float('product_price');
            $table->float('product_discount')->nullable();

            // Product status
            $table->enum('product_status', ['active', 'inactive'])->default('inactive');

            // Foreign keys
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('subcategory_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();

            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('SET NULL');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('SET NULL');
            $table->foreign('subcategory_id')->references('id')->on('categories')->onDelete('SET NULL');

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Drop the products table if rolling back.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
