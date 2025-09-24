<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'post_comments' table to store comments on blog posts
class CreatePostCommentsTable extends Migration
{
    /**
     * Create the post_comments table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post_comments', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            // References to related records
            $table->unsignedBigInteger('post_id')->nullable(); // The post being commented on
            $table->unsignedBigInteger('user_id')->nullable(); // User who made the comment
            $table->unsignedBigInteger('parent_id')->nullable(); // For replies to other comments

            // Comment details
            $table->text('comment'); // Main comment text
            $table->text('reply')->nullable(); // Optional reply text
            $table->enum('status', ['active', 'inactive'])->default('active'); 
            // Visibility status: active or inactive

            // Foreign key constraints
            $table->foreign('post_id')->references('id')->on('posts')->onDelete('SET NULL'); 
            // If the post is deleted, keep comment but set post_id to null
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL'); 
            // If the user is deleted, keep comment but set user_id to null

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the post_comments table.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('post_comments'); // Deletes the 'post_comments' table if it exists
    }
}
