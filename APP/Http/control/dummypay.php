<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentSimulatorController extends Controller
{
    public function authorizePayment(Request $request)
    {
        $validatedData = $request->validate([
            'card_holder' => 'required|string|min:2',
            'card_no' => ['required', 'regex:/^[\d\s\-]{13,25}$/'],
            'expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])[\/-]\d{2}$/'],
            'cvv' => ['required', 'regex:/^\d{3,4}$/'],
        ]);

        $cleanCardNumber = preg_replace('/[\s\-]/', '', $validatedData['card_no']);

        if (!$this->isValidCardNumber($cleanCardNumber)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid card number.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'transaction_ref' => 'DUMMY-' . strtoupper(uniqid()),
            'message' => 'Payment authorized successfully.',
        ]);
    }

    private function isValidCardNumber(string $cardNumber): bool
    {
        $checksum = 0;
        $doubleDigit = false;

        for ($i = strlen($cardNumber) - 1; $i >= 0; $i--) {
            $digit = intval($cardNumber[$i]);

            if ($doubleDigit) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $checksum += $digit;
            $doubleDigit = !$doubleDigit;
        }

        return ($checksum % 10) === 0;
    }
}
