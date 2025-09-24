<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\Proxy as BaseProxy;
use Illuminate\Http\Request;

class Proxy extends BaseProxy
{
    protected $trusted = null;

    protected $forwardedHeaders =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO;
}
