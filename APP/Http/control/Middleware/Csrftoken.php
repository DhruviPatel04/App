<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as BaseCsrf;

class SkipCsrfCheck extends BaseCsrf
{
    protected $ignored = [
        //
    ];
}
