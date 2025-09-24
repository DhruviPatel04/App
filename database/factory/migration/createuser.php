<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            // Primary key
            $table->id();

            // User's full name
            $table->string('full_name');

            // User's email (must be unique, can be empty)
            $table->string('email_address')->unique()->nullable();

            // Email verification timestamp
            $table->timestamp('email_verified_at')->nullable();

            // User password (can be empty)
            $table->string('user_password')->nullable();

            // Profile photo path
            $table->string('profile_photo')->nullable();

            // User role: either admin or user (default: user)
            $table->enum('user_role', ['admin', 'user'])->default('user');

            // Social login provider (e.g., Google, Facebook)
            $table->string('oauth_provider')->nullable();

            // Provider unique ID
            $table->string('oauth_provider_id')->nullable();

            // Account status: active or inactive
            $table->enum('account_status', ['active', 'inactive'])->default('active');

            // Remember me token
            $table->rememberToken()->nullable();

            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
