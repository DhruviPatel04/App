<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as BaseMaintenance;

class BlockWhenDown extends BaseMaintenance
{
    protected $ignoredPaths = [
        //
    ];
}
