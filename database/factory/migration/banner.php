<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'banners' table to store banner information for the site
class CreateBannersTable extends Migration
{
    /**
     * Create the banners table with all necessary columns.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            $table->string('banner_title'); // Banner title
            $table->string('banner_slug')->unique(); // URL-friendly version of the title, must be unique
            $table->string('banner_photo')->nullable(); // Optional banner image path
            $table->text('banner_description')->nullable(); // Optional detailed description
            $table->enum('banner_status', ['active', 'inactive'])->default('inactive'); // Status: active or inactive, default is inactive

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the banners table if rolling back.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('banners'); // Deletes the 'banners' table if it exists
    }
}
