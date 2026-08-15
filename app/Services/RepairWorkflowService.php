<?php

namespace App\Services;

use App\Models\RepairLog;
use App\Models\RepairRequest;
use App\Models\User;
use App\Notifications\RepairStatusChangedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RepairWorkflowService
{
    public function submit(array $data, User $user): RepairRequest
    {
        $threshold = config('taspen.approval_threshold', 5000000);
        $estimatedCost = $data['estimated_cost'] ?? null;
        $requiresApproval = $estimatedCost && $estimatedCost > $threshold;

        $request = RepairRequest::create([
            'request_code'     => RepairRequest::generateCode(),
            'asset_id'         => $data['asset_id'],
            'requested_by'     => $user->id,
            'status'           => 'Diajukan',
            'priority'         => $data['priority'],
            'type'             => $data['type'] ?? 'corrective',
            'description'      => $data['description'],
            'estimated_cost'   => $estimatedCost,
            'requires_approval' => $requiresApproval,
        ]);

        // Notify kepala if approval needed
        if ($requiresApproval) {
            $kepala = User::where('role', 'kepala_cabang')->get();
            foreach ($kepala as $k) {
                $k->notify(new RepairStatusChangedNotification($request, 'memerlukan persetujuan Anda'));
            }
        }

        return $request;
    }

    public function approve(RepairRequest $request, User $approver): void
    {
        if (!$request->isSubmitted()) {
            throw new \LogicException('Permintaan tidak dalam status Diajukan.');
        }

        $request->update([
            'status'      => 'Diproses',
            'approved_by' => $approver->id,
            'approved_at' => Carbon::now(),
        ]);

        $request->requester->notify(new RepairStatusChangedNotification($request, 'telah disetujui dan sedang diproses'));
    }

    public function reject(RepairRequest $request, User $approver, string $reason): void
    {
        if (!$request->isSubmitted()) {
            throw new \LogicException('Permintaan tidak dalam status Diajukan.');
        }

        $request->update([
            'status'           => 'Ditolak',
            'approved_by'      => $approver->id,
            'approved_at'      => Carbon::now(),
            'rejection_reason' => $reason,
        ]);

        $request->requester->notify(new RepairStatusChangedNotification($request, 'telah ditolak'));
    }

    public function complete(RepairRequest $request, array $logData, User $user): RepairLog
    {
        if (!$request->isInProgress()) {
            throw new \LogicException('Permintaan belum dalam status Diproses.');
        }

        return DB::transaction(function () use ($request, $logData, $user) {
            // Handle invoice upload
            $invoicePath = null;
            if (isset($logData['invoice']) && $logData['invoice']->isValid()) {
                $invoicePath = $logData['invoice']->store('invoices', 'private');
            }

            $log = RepairLog::create([
                'repair_request_id'     => $request->id,
                'vendor_name'           => $logData['vendor_name'],
                'service_date'          => $logData['service_date'],
                'actual_cost'           => $logData['actual_cost'],
                'invoice_path'          => $invoicePath,
                'mechanic_notes'        => $logData['mechanic_notes'] ?? null,
                'odometer_after_service' => $logData['odometer_after_service'] ?? null,
                'logged_by'             => $user->id,
            ]);

            // Update asset condition
            $request->asset->update(['condition_status' => 'Baik']);

            // Update vehicle odometer if applicable
            if ($log->odometer_after_service && $request->asset->assetable instanceof \App\Models\VehicleDetail) {
                $request->asset->assetable->update([
                    'odometer_km'     => $log->odometer_after_service,
                    'last_service_km' => $log->odometer_after_service,
                ]);
            }

            // Recalculate maintenance schedule
            $schedule = $request->asset->activeSchedule();
            if ($schedule) {
                $schedule->recalculateNext(
                    Carbon::parse($log->service_date),
                    $log->odometer_after_service
                );
            }

            // Mark request complete
            $request->update(['status' => 'Selesai']);

            $request->requester->notify(new RepairStatusChangedNotification($request, 'telah selesai dikerjakan'));

            return $log;
        });
    }
}
