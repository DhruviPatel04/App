<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'posts' table to store blog posts
class CreatePostsTable extends Migration
{
    /**
     * Create the posts table with all necessary fields and relationships.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            // Post content
            $table->string('title'); // Post title
            $table->string('slug')->unique(); // URL-friendly identifier
            $table->text('summary'); // Short summary of the post
            $table->longText('description')->nullable(); // Full content, optional
            $table->text('quote')->nullable(); // Optional quote
            $table->string('photo')->nullable(); // Optional image path
            $table->string('tags')->nullable(); // Comma-separated tags

            // References to other tables
            $table->unsignedBigInteger('category_id')->nullable(); // Post category
            $table->unsignedBigInteger('tag_id')->nullable(); // Post tag
            $table->unsignedBigInteger('author_id')->nullable(); // Who added the post

            $table->enum('status', ['active', 'inactive'])->default('active'); 
            // Post status: active or inactive

            // Foreign key constraints
            $table->foreign('category_id')->references('id')->on('post_categories')->onDelete('SET NULL');
            $table->foreign('tag_id')->references('id')->on('post_tags')->onDelete('SET NULL');
            $table->foreign('author_id')->references('id')->on('users')->onDelete('SET NULL');

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the posts table if it exists.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts'); // Deletes the 'posts' table if it exists
    }
}
