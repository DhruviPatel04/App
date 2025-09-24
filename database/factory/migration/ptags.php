<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'post_tags' table to store tags for blog posts
class CreatePostTagsTable extends Migration
{
    /**
     * Create the post_tags table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post_tags', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            // Tag details
            $table->string('tag_name'); // Name of the tag
            $table->string('tag_slug')->unique(); 
            // URL-friendly version of the name, must be unique

            $table->enum('tag_status', ['active', 'inactive'])->default('active'); 
            // Status of the tag: active or inactive

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the post_tags table if rolling back.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('post_tags'); // Deletes the 'post_tags' table if it exists
    }
}
