<?
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::connection('mongodb')->command([
            'collMod' => 'orders',
            'validator' => [
                '$jsonSchema' => [
                    'bsonType' => 'object',
                    'properties' => [
                        'payment_method' => [
                            'enum' => ['cod', 'paypal', 'cardpay']
                        ]
                    ]
                ]
            ],
            'validationLevel' => 'moderate',
        ]);
    }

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
                        ]
                    ]
                ]
            ],
            'validationLevel' => 'moderate',
        ]);
    }
};
