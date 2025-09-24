<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Password Hashing Method
    |--------------------------------------------------------------------------
    |
    | This setting tells Laravel which hashing method to use when storing
    | passwords. By default, it uses "bcrypt". You can also switch to
    | "argon" or "argon2id" if you prefer stronger hashing.
    |
    */

    'hash_method' => 'bcrypt',

    /*
    |--------------------------------------------------------------------------
    | Bcrypt Settings
    |--------------------------------------------------------------------------
    |
    | If you are using the bcrypt method, you can set how many "rounds"
    | of hashing should be applied. More rounds = slower but stronger.
    | Default is 10.
    |
    */

    'bcrypt_config' => [
        'rounds_count' => env('BCRYPT_ROUNDS', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Argon Settings
    |--------------------------------------------------------------------------
    |
    | If you choose Argon hashing (argon/argon2id), these settings control
    | how much memory, threads, and time will be used when hashing.
    | This makes passwords harder to crack.
    |
    */

    'argon_config' => [
        'memory_usage' => 1024,
        'thread_count' => 2,
        'time_cost' => 2,
    ],

];
