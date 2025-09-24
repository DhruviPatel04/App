<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'products' table to store information about products
class CreateProductsTable extends Migration
{
    /**
     * Create the products table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            // Product basic info
            $table->string('product_name'); // Name of the product
            $table->string('product_slug')->unique(); // URL-friendly identifier
            $table->text('product_summary'); // Short summary of the product
            $table->longText('product_description')->nullable(); // Full description (optional)
            $table->text('product_photo'); // Product image path

            // Inventory info
            $table->integer('product_stock')->default(1); // Available stock
            $table->string('product_size')->default('M')->nullable(); // Size (default 'M')
            $table->enum('product_condition', ['default', 'new', 'hot'])->default('default'); 
            // Condition of product
            $table->boolean('is_featured')->default(false); // Whether product is featured

            // Pricing info
            $table->float('product_price'); // Price of the product
            $table->float('product_discount')->nullable(); // Optional discount

            // Product status
            $table->enum('product_status', ['active', 'inactive'])->default('inactive'); 
            // Active or inactive

            // Foreign keys
            $table->unsignedBigInteger('category_id')->nullable(); // Reference to category
            $table->unsignedBigInteger('subcategory_id')->nullable(); // Reference to subcategory
            $table->unsignedBigInteger('brand_id')->nullable(); // Reference to brand

            // Foreign key constraints
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('SET NULL'); 
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('SET NULL'); 
            $table->foreign('subcategory_id')->references('id')->on('categories')->onDelete('SET NULL'); 

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the products table if rolling back.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products'); // Deletes the 'products' table if it exists
    }
}
