<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\User;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| User Model Factory
|--------------------------------------------------------------------------
|
| This factory defines how to generate fake users for testing or seeding
| the database. Each field is populated with realistic random data.
|
*/

$factory->define(User::class, function (Faker $faker) {
    return [
        // Full name of the user
        'name' => $faker->name,

        // Unique email address
        'email' => $faker->unique()->safeEmail,

        // Timestamp when the email is verified
        'email_verified_at' => now(),

        // Default password (hashed)
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 

        // Random token for "remember me" functionality
        'remember_token' => Str::random(10),
    ];
});
