<?php

namespace App\Console\Commands;

use App\Services\MaintenanceEngineService;
use Illuminate\Console\Command;

class CheckMaintenanceSchedules extends Command
{
    protected $signature = 'maintenance:check';
    protected $description = 'Check maintenance schedules, send warnings, and auto-create preventive service requests.';

    public function handle(MaintenanceEngineService $engine): int
    {
        $this->info('Checking maintenance schedules...');
        $results = $engine->run();

        $this->table(
            ['Metric', 'Count'],
            [
                ['Warnings Sent', $results['warned']],
                ['Auto Requests Created', $results['auto_requests']],
                ['Skipped', $results['skipped']],
            ]
        );

        $this->info('Done.');
        return Command::SUCCESS;
    }
}
