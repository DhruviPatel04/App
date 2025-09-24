<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as BaseTrust;

class HostTrust extends BaseTrust
{
    public function allowedHosts()
    {
        return [
            $this->allSubdomainsOfApplicationUrl(),
        ];
    }
}
