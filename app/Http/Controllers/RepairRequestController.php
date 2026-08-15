<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRepairRequestRequest;
use App\Models\Asset;
use App\Models\RepairRequest;
use App\Services\RepairWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RepairRequestController extends Controller
{
    public function __construct(private RepairWorkflowService $workflow) {}

    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = RepairRequest::with(['asset.category', 'requester'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->type,   fn($q) => $q->where('type',   $request->type))
            ->when($request->search, fn($q) => $q->where(fn($s) =>
                $s->whereHas('asset', fn($a) => $a->where('name', 'like', '%'.$request->search.'%'))
                  ->orWhere('request_code', 'like', '%'.$request->search.'%')
            ));

        // Karyawan can only see their own requests
        if ($user->isKaryawan()) {
            $query->where('requested_by', $user->id);
        }

        $requests        = $query->latest()->paginate(15)->withQueryString();
        $pendingApprovals = RepairRequest::where('status', 'Diajukan')
                              ->where('requires_approval', true)->count();

        return view('repairs.index', compact('requests', 'pendingApprovals'));
    }

    public function create()
    {
        // Kepala cabang cannot submit requests
        if (auth()->user()->isKepala()) {
            abort(403, 'Kepala Cabang tidak dapat mengajukan permintaan servis.');
        }

        $assets = Asset::with('category')
                    ->whereNotIn('condition_status', ['Tidak Aktif'])
                    ->orderBy('name')
                    ->get();
        $selectedAsset = null;

        return view('repairs.create', compact('assets', 'selectedAsset'));
    }

    public function store(StoreRepairRequestRequest $request)
    {
        if (auth()->user()->isKepala()) {
            abort(403);
        }

        $repair = $this->workflow->create($request->validated(), auth()->user());
        return redirect()->route('repairs.show', $repair)
                         ->with('success', 'Permintaan servis berhasil diajukan.');
    }

    public function show(RepairRequest $repair)
    {
        $user = auth()->user();

        // Karyawan can only see their own
        if ($user->isKaryawan() && $repair->requested_by !== $user->id) {
            abort(403);
        }

        $repair->load(['asset.category', 'asset.assetable', 'requester', 'approver', 'logs.logger']);
        return view('repairs.show', compact('repair'));
    }

    public function approve(RepairRequest $repair)
    {
        Gate::authorize('approve', $repair);
        $this->workflow->approve($repair, auth()->user());
        return back()->with('success', 'Permintaan berhasil disetujui dan sedang diproses.');
    }

    public function reject(Request $request, RepairRequest $repair)
    {
        Gate::authorize('approve', $repair);
        $request->validate(['rejection_reason' => ['required', 'string', 'min:5']]);
        $this->workflow->reject($repair, auth()->user(), $request->rejection_reason);
        return back()->with('success', 'Permintaan berhasil ditolak.');
    }
}
