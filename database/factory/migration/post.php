<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    /**
     * Create the posts table with all necessary fields and relationships.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title'); // Post title
            $table->string('slug')->unique(); // URL-friendly identifier
            $table->text('summary'); // Short summary of the post
            $table->longText('description')->nullable(); // Full content, optional
            $table->text('quote')->nullable(); // Optional quote
            $table->string('photo')->nullable(); // Optional image path
            $table->string('tags')->nullable(); // Comma-separated tags
            $table->unsignedBigInteger('category_id')->nullable(); // Post category
            $table->unsignedBigInteger('tag_id')->nullable(); // Post tag
            $table->unsignedBigInteger('author_id')->nullable(); // Who added the post
            $table->enum('status', ['active', 'inactive'])->default('active'); // Post status

            // Foreign key constraints
            $table->foreign('category_id')->references('id')->on('post_categories')->onDelete('SET NULL');
            $table->foreign('tag_id')->references('id')->on('post_tags')->onDelete('SET NULL');
            $table->foreign('author_id')->references('id')->on('users')->onDelete('SET NULL');

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the posts table if it exists.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts');
    }
}
        