<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostTagsTable extends Migration
{
    /**
     * Create the post_tags table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post_tags', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Tag details
            $table->string('tag_name');
            $table->string('tag_slug')->unique();

            // Tag status
            $table->enum('tag_status', ['active', 'inactive'])->default('active');

            // Created and updated timestamps
            $table->timestamps();
        });
    }

    /**
     * Drop the post_tags table if rolling back.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('post_tags');
    }

}