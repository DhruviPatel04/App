<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// This migration updates the 'orders' collection in MongoDB
// to change which values are allowed for the 'payment_method' field
return new class extends Migration
{
    /**
     * Apply the migration.
     * Adds 'cardpay' as a new allowed payment method.
     */
    public function up(): void
    {
        DB::connection('mongodb')->command([
            'collMod' => 'orders', // Modify the existing 'orders' collection
            'validator' => [
                '$jsonSchema' => [
                    'bsonType' => 'object', // Each document must be an object
                    'properties' => [
                        'payment_method' => [
                            'enum' => ['cod', 'paypal', 'cardpay'] 
                            // Only these three values are allowed for 'payment_method'
                        ]
                    ]
                ]
            ],
            'validationLevel' => 'moderate', 
            // Only checks new or updated documents, existing ones are not affected
        ]);
    }

    /**
     * Reverse the migration.
     * Removes 'cardpay' and only allows 'cod' and 'paypal'.
     */
    public function down(): void
    {
        DB::connection('mongodb')->command([
            'collMod' => 'orders', 
            'validator' => [
                '$jsonSchema' => [
                    'bsonType' => 'object',
                    'properties' => [
                        'payment_method' => [
                            'enum' => ['cod', 'paypal'] 
                            // Only allow these two values when rolling back
                        ]
                    ]
                ]
            ],
            'validationLevel' => 'moderate',
        ]);
    }
};
