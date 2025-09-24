<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostCategoriesTable extends Migration
{
    /**
     * Create the post_categories table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post_categories', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Category information
            $table->string('category_name');
            $table->string('category_slug')->unique();

            // Status of category
            $table->enum('category_status', ['active', 'inactive'])->default('active');

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Drop the post_categories table if rolling back.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('post_categories');
    }
}
