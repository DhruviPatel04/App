<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class VerifyOldPassword implements Rule
{
    public function __construct()
    {
        // Constructor intentionally left empty
    }

    public function passes($field, $inputValue)
    {
        return Hash::check($inputValue, auth()->user()->password);
    }

    public function message()
    {
        return 'The provided current password does not match your existing password.';
    }
}
