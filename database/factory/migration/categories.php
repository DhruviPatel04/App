<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migration to create the categories table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Category name
            $table->string('category_name');

            // URL-friendly identifier for the category
            $table->string('category_slug')->unique();

            // Status: active or inactive
            $table->enum('category_status', ['active', 'inactive'])->default('active');

            // Optional parent categor

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('set null');
            // Timestamps for created_at and updated_at
            $table->timestamps();
        });
    }
    /**
     * Reverse the migration and drop the categories table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
}