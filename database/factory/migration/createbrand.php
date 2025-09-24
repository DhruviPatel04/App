<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandsTable extends Migration
{
    /**
     * Run the migration to create the brands table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Brand name
            $table->string('brand_name');

            // URL-friendly identifier
            $table->string('brand_slug')->unique();

            // Status of the brand: active or inactive
            $table->enum('brand_status', ['active', 'inactive'])->default('active');

            // Timestamps for created_at and updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migration and drop the brands table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('brands');
    }
}
