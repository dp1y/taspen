<?php

namespace App\Services;

use App\Models\MaintenanceSchedule;
use App\Models\RepairRequest;
use App\Models\User;
use App\Notifications\MaintenanceWarningNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class MaintenanceEngineService
{
    public function run(): array
    {
        $results = ['warned' => 0, 'auto_requests' => 0, 'skipped' => 0];

        $schedules = MaintenanceSchedule::with(['asset.assetable', 'asset.category'])
            ->where('is_active', true)
            ->get();

        foreach ($schedules as $schedule) {
            if (!$schedule->asset) {
                $results['skipped']++;
                continue;
            }

            if ($schedule->isWarningDue()) {
                $this->sendWarning($schedule, $results);
            }

            if ($schedule->isDue()) {
                $this->autoCreatePreventiveRequest($schedule, $results);
            }
        }

        Log::info('MaintenanceEngine run completed', $results);
        return $results;
    }

    private function sendWarning(MaintenanceSchedule $schedule, array &$results): void
    {
        // Only send once per cycle (until notified_at resets on service completion)
        if ($schedule->notified_at !== null) {
            return;
        }

        $admins = User::where('role', 'admin')->get();
        $kepala = User::where('role', 'kepala_cabang')->get();
        $recipients = $admins->merge($kepala);

        foreach ($recipients as $user) {
            $user->notify(new MaintenanceWarningNotification($schedule));
        }

        $schedule->notified_at = Carbon::now();
        $schedule->save();

        $results['warned']++;
    }

    private function autoCreatePreventiveRequest(MaintenanceSchedule $schedule, array &$results): void
    {
        // Don't create duplicate pending preventive requests
        $exists = RepairRequest::where('asset_id', $schedule->asset_id)
            ->where('type', 'preventive')
            ->whereIn('status', ['Diajukan', 'Diproses'])
            ->exists();

        if ($exists) {
            return;
        }

        $systemUser = User::where('role', 'admin')->first();
        if (!$systemUser) return;

        $threshold = config('taspen.approval_threshold', 5000000);

        RepairRequest::create([
            'request_code'     => RepairRequest::generateCode(),
            'asset_id'         => $schedule->asset_id,
            'requested_by'     => $systemUser->id,
            'status'           => 'Diajukan',
            'priority'         => 'Sedang',
            'type'             => 'preventive',
            'description'      => 'Permintaan servis preventif otomatis berdasarkan jadwal pemeliharaan.',
            'estimated_cost'   => null,
            'requires_approval' => false,
        ]);

        $results['auto_requests']++;
    }
}
