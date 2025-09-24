<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShippingsTable extends Migration
{
    /**
     * Create the shippings table.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shippings', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('method'); // Shipping method name
            $table->decimal('cost', 10, 2); // Price of shipping
            $table->enum('status', ['active', 'inactive'])->default('active'); // Status of the shipping option
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Drop the shippings table.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shippings');
    }
}
