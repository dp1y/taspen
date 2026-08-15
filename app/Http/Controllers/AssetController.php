<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetRequest;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\BuildingDetail;
use App\Models\InventoryDetail;
use App\Models\MaintenanceSchedule;
use App\Models\ResidenceDetail;
use App\Models\VehicleDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with(['category', 'assetable'])
            ->when($request->category, fn($q) => $q->whereHas('category', fn($c) => $c->where('slug', $request->category)))
            ->when($request->condition, fn($q) => $q->where('condition_status', $request->condition))
            ->when($request->search, fn($q) => $q->where(fn($s) =>
                $s->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('asset_code', 'like', '%' . $request->search . '%')
            ));

        $assets = $query->latest()->paginate(15)->withQueryString();
        $categories = AssetCategory::all();

        return view('assets.index', compact('assets', 'categories'));
    }

    public function create()
    {
        $categories = AssetCategory::all();
        return view('assets.create', compact('categories'));
    }

    public function store(StoreAssetRequest $request)
    {
        DB::transaction(function () use ($request) {
            $category = AssetCategory::findOrFail($request->asset_category_id);
            $prefix = config('taspen.asset_code_prefixes')[$category->slug] ?? 'AST';
            $assetCode = Asset::generateCode($prefix);

            // Create detail record based on category
            $detail = $this->createDetail($category->slug, $request);

            $asset = Asset::create([
                'asset_code'        => $assetCode,
                'asset_category_id' => $request->asset_category_id,
                'name'              => $request->name,
                'purchase_date'     => $request->purchase_date,
                'purchase_price'    => $request->purchase_price,
                'condition_status'  => $request->condition_status,
                'assetable_type'    => get_class($detail),
                'assetable_id'      => $detail->id,
                'notes'             => $request->notes,
                'created_by'        => auth()->id(),
            ]);

            // Create maintenance schedule if provided
            if ($request->schedule_type) {
                MaintenanceSchedule::create([
                    'asset_id'          => $asset->id,
                    'schedule_type'     => $request->schedule_type,
                    'interval_months'   => $request->interval_months,
                    'interval_km'       => $request->interval_km,
                    'next_service_date' => $request->next_service_date,
                    'next_service_km'   => $request->schedule_type === 'distance_based'
                        ? (($request->odometer_km ?? 0) + ($request->interval_km ?? 0))
                        : null,
                    'is_active'         => true,
                    'early_warning_days' => config('taspen.maintenance_warning_days', 7),
                ]);
            }
        });

        return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['category', 'assetable', 'maintenanceSchedules', 'repairRequests.logs']);
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $categories = AssetCategory::all();
        $asset->load(['category', 'assetable', 'maintenanceSchedules']);
        return view('assets.edit', compact('asset', 'categories'));
    }

    public function update(StoreAssetRequest $request, Asset $asset)
    {
        DB::transaction(function () use ($request, $asset) {
            $asset->update([
                'name'             => $request->name,
                'purchase_date'    => $request->purchase_date,
                'purchase_price'   => $request->purchase_price,
                'condition_status' => $request->condition_status,
                'notes'            => $request->notes,
            ]);

            // Update detail record
            if ($asset->assetable) {
                $asset->assetable->update($this->detailData($asset->category->slug, $request));
            }

            // Update maintenance schedule
            $schedule = $asset->activeSchedule();
            if ($schedule && $request->schedule_type) {
                $schedule->update([
                    'schedule_type'   => $request->schedule_type,
                    'interval_months' => $request->interval_months,
                    'interval_km'     => $request->interval_km,
                    'next_service_date' => $request->next_service_date,
                ]);
            }
        });

        return redirect()->route('assets.show', $asset)->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }

    private function createDetail(string $slug, $request): mixed
    {
        return match($slug) {
            'kendaraan-kantor' => VehicleDetail::create(array_filter([
                'plat_nomor'         => $request->plat_nomor,
                'merk_tipe'          => $request->merk_tipe,
                'odometer_km'        => $request->odometer_km ?? 0,
                'status_kepemilikan' => $request->status_kepemilikan ?? 'Milik',
                'km_service_interval' => $request->km_service_interval ?? 5000,
                'last_service_km'    => $request->odometer_km ?? 0,
                'tahun_pembuatan'    => $request->tahun_pembuatan,
                'warna'              => $request->warna,
            ], fn($v) => $v !== null)),
            'gedung-kantor' => BuildingDetail::create(array_filter([
                'alamat'            => $request->alamat,
                'luas_m2'           => $request->luas_m2,
                'status_kepemilikan' => $request->status_kepemilikan ?? 'Milik',
                'tahun_bangunan'    => $request->tahun_bangunan,
                'keterangan'        => $request->keterangan,
            ], fn($v) => $v !== null)),
            'rumah-dinas' => ResidenceDetail::create(array_filter([
                'alamat'            => $request->alamat,
                'luas_m2'           => $request->luas_m2,
                'penghuni'          => $request->penghuni,
                'jabatan_penghuni'  => $request->jabatan_penghuni,
                'tanggal_mulai_huni' => $request->tanggal_mulai_huni,
            ], fn($v) => $v !== null)),
            default => InventoryDetail::create(array_filter([
                'merk'           => $request->merk,
                'spesifikasi'    => $request->spesifikasi,
                'lokasi_ruangan' => $request->lokasi_ruangan,
                'serial_number'  => $request->serial_number,
                'garansi_sampai' => $request->garansi_sampai,
            ], fn($v) => $v !== null)),
        };
    }

    private function detailData(string $slug, $request): array
    {
        return match($slug) {
            'kendaraan-kantor' => array_filter([
                'plat_nomor'         => $request->plat_nomor,
                'merk_tipe'          => $request->merk_tipe,
                'odometer_km'        => $request->odometer_km,
                'status_kepemilikan' => $request->status_kepemilikan,
                'km_service_interval' => $request->km_service_interval,
                'tahun_pembuatan'    => $request->tahun_pembuatan,
                'warna'              => $request->warna,
            ], fn($v) => $v !== null),
            'gedung-kantor' => array_filter([
                'alamat'            => $request->alamat,
                'luas_m2'           => $request->luas_m2,
                'status_kepemilikan' => $request->status_kepemilikan,
                'tahun_bangunan'    => $request->tahun_bangunan,
                'keterangan'        => $request->keterangan,
            ], fn($v) => $v !== null),
            'rumah-dinas' => array_filter([
                'alamat'            => $request->alamat,
                'luas_m2'           => $request->luas_m2,
                'penghuni'          => $request->penghuni,
                'jabatan_penghuni'  => $request->jabatan_penghuni,
                'tanggal_mulai_huni' => $request->tanggal_mulai_huni,
            ], fn($v) => $v !== null),
            default => array_filter([
                'merk'           => $request->merk,
                'spesifikasi'    => $request->spesifikasi,
                'lokasi_ruangan' => $request->lokasi_ruangan,
                'serial_number'  => $request->serial_number,
                'garansi_sampai' => $request->garansi_sampai,
            ], fn($v) => $v !== null),
        };
    }
}
