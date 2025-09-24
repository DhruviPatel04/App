<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule as TaskScheduler;
use Illuminate\Foundation\Console\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    protected $customCommands = [
    ];

    protected function schedule(TaskScheduler $taskScheduler)
    {
    }

    protected function commands()
    {
        $this->load(__DIR__ . '/ConsoleTasks');

        require base_path('routes/console_routes.php');
    }
}
