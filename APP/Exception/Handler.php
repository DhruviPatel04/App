<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Foundation\Exceptions\Handler as BaseExceptionHandler;

class CustomHandler extends BaseExceptionHandler
{
    protected $hiddenInputs = [
        'password',
        'password_confirmation',
    ];

    protected $ignoredExceptions = [
    ];

    public function renderResponse($httpRequest, Throwable $errorInstance)
    {
        return parent::render($httpRequest, $errorInstance);
    }

    public function logException(Throwable $errorInstance)
    {
        parent::report($errorInstance);
    }
}
