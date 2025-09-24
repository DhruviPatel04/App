<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\String as BaseTrim;

class StringTrim extends BaseTrim
{
    protected $ignoredFields = [
        'password',
        'password_confirmation',
    ];
}
