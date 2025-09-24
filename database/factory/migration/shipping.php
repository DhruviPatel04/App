<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'shippings' table to store shipping options for orders
class CreateShippingsTable extends Migration
{
    /**
     * Create the shippings table.
     * This runs when you execute `php artisan migrate`.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shippings', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)
            $table->string('method'); // Name of the shipping method (e.g., Standard, Express)
            $table->decimal('cost', 10, 2); // Price of shipping
            $table->enum('status', ['active', 'inactive'])->default('active'); 
            // Status of the shipping option: active or inactive
            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Drop the shippings table if rolling back.
     * This runs when you execute `php artisan migrate:rollback`.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shippings'); // Deletes the 'shippings' table if it exists
    }
}
