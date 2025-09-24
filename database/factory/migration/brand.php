<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandsTable extends Migration
{
    /**
     * Create the brands table with necessary columns.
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

            // URL-friendly version of the name
            $table->string('brand_slug')->unique();

            // Brand status: active or inactive, default is active
            $table->enum('brand_status', ['active', 'inactive'])->default('active');

            // Timestamps: created_at and updated_at
            $table->timestamps();
        });
    }

    /**
     * Drop the brands table if rolling back.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('brands');
    }
}
