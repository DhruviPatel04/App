<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration creates a 'users' table to store user information
class CreateUsersTable extends Migration
{
    /**
     * Run the migration to create the users table.
     * This runs when you execute `php artisan migrate`.
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            $table->string('full_name'); // User's full name
            $table->string('email_address')->unique()->nullable(); 
            // User's email (must be unique, can be null)

            $table->timestamp('email_verified_at')->nullable(); 
            // Timestamp when email is verified (can be null)

            $table->string('user_password')->nullable(); // User password (can be empty)
            $table->string('profile_photo')->nullable(); // Path to profile photo (optional)

            $table->enum('user_role', ['admin', 'user'])->default('user'); 
            // User role: admin or user, default is user

            $table->string('oauth_provider')->nullable(); // Social login provider (optional)
            $table->string('oauth_provider_id')->nullable(); // Provider unique ID (optional)

            $table->enum('account_status', ['active', 'inactive'])->default('active'); 
            // Account status, default is active

            $table->rememberToken()->nullable(); // Token for "remember me" feature

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns automatically
        });
    }

    /**
     * Reverse the migration and drop the users table.
     * This runs when you execute `php artisan migrate:rollback`.
     */
    public function down()
    {
        Schema::dropIfExists('users'); // Deletes the 'users' table if it exists
    }
}
