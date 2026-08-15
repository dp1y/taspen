<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\RepairLog;
use App\Models\RepairRequest;
use Illuminate\Support\Facades\DB;

class DashboardAnalyticsService
{
    public function getMetrics(): array
    {
        return [
            'total_assets'      => Asset::count(),
            'needs_attention'   => Asset::whereIn('condition_status', ['Rusak Ringan', 'Rusak Berat'])->count(),
            'pending_approvals' => RepairRequest::where('status', 'Diajukan')->where('requires_approval', true)->count(),
            'pending_requests'  => RepairRequest::where('status', 'Diajukan')->count(),
            'this_month_spend'  => RepairLog::whereMonth('service_date', now()->month)
                                            ->whereYear('service_date', now()->year)
                                            ->sum('actual_cost'),
            'in_progress'       => RepairRequest::where('status', 'Diproses')->count(),
        ];
    }

    public function getAssetsByCategory(): array
    {
        $rows = Asset::query()
            ->join('asset_categories as ac', 'assets.asset_category_id', '=', 'ac.id')
            ->select('ac.name', DB::raw('COUNT(assets.id) as total'))
            ->groupBy('ac.id', 'ac.name')
            ->orderBy('ac.id')
            ->get();

        return [
            'labels' => $rows->pluck('name')->toArray(),
            'data'   => $rows->pluck('total')->toArray(),
        ];
    }

    public function getMonthlyExpenditure(int $months = 12): array
    {
        $rows = RepairLog::query()
            ->select(
                DB::raw("DATE_FORMAT(service_date, '%Y-%m') as month"),
                DB::raw("DATE_FORMAT(service_date, '%b %Y') as label"),
                DB::raw("SUM(actual_cost) as total_cost")
            )
            ->where('service_date', '>=', now()->subMonths($months))
            ->groupBy('month', 'label')
            ->orderBy('month')
            ->get();

        return [
            'labels' => $rows->pluck('label')->toArray(),
            'data'   => $rows->pluck('total_cost')->map(fn($v) => (float)$v)->toArray(),
        ];
    }

    public function getRepairStatusDistribution(): array
    {
        $rows = RepairRequest::query()
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        return [
            'labels' => $rows->pluck('status')->toArray(),
            'data'   => $rows->pluck('count')->toArray(),
        ];
    }

    public function getConditionDistribution(): array
    {
        $rows = Asset::query()
            ->select('condition_status', DB::raw('COUNT(*) as count'))
            ->groupBy('condition_status')
            ->get();

        return [
            'labels' => $rows->pluck('condition_status')->toArray(),
            'data'   => $rows->pluck('count')->toArray(),
        ];
    }
}
