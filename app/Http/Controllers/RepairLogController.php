<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRepairLogRequest;
use App\Models\RepairRequest;
use App\Services\RepairWorkflowService;

class RepairLogController extends Controller
{
    public function __construct(private RepairWorkflowService $workflow) {}

    public function create(RepairRequest $repair)
    {
        if (!$repair->isInProgress()) {
            return back()->with('error', 'Hanya permintaan berstatus Diproses yang bisa dicatat.');
        }
        return view('repairs.logs.create', compact('repair'));
    }

    public function store(StoreRepairLogRequest $request, RepairRequest $repair)
    {
        $this->workflow->complete($repair, array_merge($request->validated(), [
            'invoice' => $request->file('invoice'),
        ]), auth()->user());

        return redirect()->route('repairs.show', $repair)->with('success', 'Catatan servis berhasil disimpan. Status permintaan diperbarui ke Selesai.');
    }
}
