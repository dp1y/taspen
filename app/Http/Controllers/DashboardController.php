<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceSchedule;
use App\Models\RepairRequest;
use App\Services\DashboardAnalyticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private DashboardAnalyticsService $analytics) {}

    public function index(Request $request)
    {
        $metrics     = $this->analytics->getMetrics();
        $byCategory  = $this->analytics->getAssetsByCategory();
        $monthly     = $this->analytics->getMonthlyExpenditure();
        $statusDist  = $this->analytics->getRepairStatusDistribution();
        $condDist    = $this->analytics->getConditionDistribution();

        $upcomingServices = MaintenanceSchedule::with('asset.category')
            ->where('is_active', true)
            ->whereNotNull('next_service_date')
            ->where('next_service_date', '<=', Carbon::today()->addDays(30))
            ->orderBy('next_service_date')
            ->limit(5)
            ->get();

        $recentRequests = RepairRequest::with(['asset', 'requester'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'metrics', 'byCategory', 'monthly', 'statusDist', 'condDist',
            'upcomingServices', 'recentRequests'
        ));
    }
}
