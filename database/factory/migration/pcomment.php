<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostCommentsTable extends Migration
{
    /**
     * Create the post_comments table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post_comments', function (Blueprint $table) {
            $table->id(); // Primary key

            // References
            $table->unsignedBigInteger('post_id')->nullable(); // The post being commented on
            $table->unsignedBigInteger('user_id')->nullable(); // User who made the comment
            $table->unsignedBigInteger('parent_id')->nullable(); // For replies to other comments

            // Comment details
            $table->text('comment'); // Main comment text
            $table->text('reply')->nullable(); // Optional reply text
            $table->enum('status', ['active', 'inactive'])->default('active'); // Visibility status

            // Foreign key constraints
            $table->foreign('post_id')->references('id')->on('posts')->onDelete('SET NULL');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL');

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the post_comments table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('post_comments');
    }
}
