<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MaintenanceScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = MaintenanceSchedule::with(['asset.category', 'asset.assetable'])
            ->where('is_active', true)
            ->when($request->type, fn($q) => $q->where('schedule_type', $request->type))
            ->orderBy('next_service_date')
            ->paginate(15)
            ->withQueryString();

        $overdue = MaintenanceSchedule::with('asset')
            ->where('is_active', true)
            ->where('next_service_date', '<', Carbon::today())
            ->count();

        return view('maintenance.index', compact('schedules', 'overdue'));
    }

    public function show(MaintenanceSchedule $schedule)
    {
        $schedule->load(['asset.category', 'asset.assetable', 'asset.repairRequests.logs']);
        return view('maintenance.show', compact('schedule'));
    }
}
