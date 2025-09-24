<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Create the settings table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id(); // Primary key

            // Basic information about the site or business
            $table->string('site_name')->nullable(); // Optional site name
            $table->longText('description'); // Full description
            $table->text('short_description'); // Short description

            // Media
            $table->string('logo')->nullable(); // Logo image
            $table->string('banner')->nullable(); // Optional banner image

            // Contact details
            $table->string('address')->nullable(); 
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the settings table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
}
