<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'settings' table to store site or business settings
class CreateSettingsTable extends Migration
{
    /**
     * Create the settings table.
     * This function runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id(); // Primary key for the table (auto-increment)

            // Basic information about the site or business
            $table->string('site_name')->nullable(); // Optional site name
            $table->longText('description'); // Full description of the site/business
            $table->text('short_description'); // Short description

            // Media files
            $table->string('logo')->nullable(); // Optional logo image path
            $table->string('banner')->nullable(); // Optional banner image path

            // Contact details
            $table->string('address')->nullable(); // Optional address
            $table->string('phone')->nullable();   // Optional phone number
            $table->string('email')->nullable();   // Optional email

            $table->timestamps(); // Automatically adds 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Drop the settings table.
     * This function runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings'); // Delete the table if it exists
    }
}
