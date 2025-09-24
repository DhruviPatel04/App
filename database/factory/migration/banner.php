<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBannersTable extends Migration
{
    /**
     * Create the banners table with all necessary columns.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banners', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Banner title
            $table->string('banner_title');

            // URL-friendly version of the title
            $table->string('banner_slug')->unique();

            // Optional banner image
            $table->string('banner_photo')->nullable();

            // Optional detailed description
            $table->text('banner_description')->nullable();

            // Banner status: active or inactive, default is inactive
            $table->enum('banner_status', ['active', 'inactive'])->default('inactive');

            // Timestamps: created_at and updated_at
            $table->timestamps();
        });
    }

    /**
     * Drop the banners table if rolling back.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('banners');
    }
}
