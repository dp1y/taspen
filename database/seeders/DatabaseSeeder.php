<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\BuildingDetail;
use App\Models\InventoryDetail;
use App\Models\MaintenanceSchedule;
use App\Models\RepairLog;
use App\Models\RepairRequest;
use App\Models\User;
use App\Models\VehicleDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ──────────────────────────────────────────────────────────────
        $admin = User::firstOrCreate(['email' => 'admin@taspen.co.id'], [
            'name'     => 'Admin Umum',
            'nip'      => '198001012010011001',
            'jabatan'  => 'HC and GA Staff',
            'cabang'   => 'Cabang Kediri',
            'role'     => 'admin',
            'password' => Hash::make('password123'),
        ]);

        $kepala = User::firstOrCreate(['email' => 'kepala@taspen.co.id'], [
            'name'     => 'Kepala Cabang',
            'nip'      => '197501012005011002',
            'jabatan'  => 'Branch Manager',
            'cabang'   => 'Cabang Kediri',
            'role'     => 'kepala_cabang',
            'password' => Hash::make('password123'),
        ]);

        $karyawan = User::firstOrCreate(['email' => 'karyawan@taspen.co.id'], [
            'name'     => 'Budi Santoso',
            'nip'      => '199001012020011003',
            'jabatan'  => 'Staff Administrasi',
            'cabang'   => 'Cabang Kediri',
            'role'     => 'karyawan',
            'password' => Hash::make('password123'),
        ]);

        // ── Asset Categories ──────────────────────────────────────────────────
        $catKendaraan = AssetCategory::firstOrCreate(['slug' => 'kendaraan-kantor'], [
            'name'        => 'Kendaraan Kantor',
            'detail_type' => 'vehicle',
            'icon'        => 'truck',
        ]);
        $catGedung = AssetCategory::firstOrCreate(['slug' => 'gedung-kantor'], [
            'name'        => 'Gedung Kantor',
            'detail_type' => 'building',
            'icon'        => 'building',
        ]);
        $catRumah = AssetCategory::firstOrCreate(['slug' => 'rumah-dinas'], [
            'name'        => 'Rumah Dinas',
            'detail_type' => 'residence',
            'icon'        => 'home',
        ]);
        $catInventaris = AssetCategory::firstOrCreate(['slug' => 'inventaris-it'], [
            'name'        => 'Inventaris & IT',
            'detail_type' => 'inventory',
            'icon'        => 'desktop',
        ]);

        // ── Sample Kendaraan ──────────────────────────────────────────────────
        $vd1 = VehicleDetail::create([
            'plat_nomor'          => 'B 1234 ZZ',
            'merk_tipe'           => 'Toyota Innova 2.0 G',
            'odometer_km'         => 48500,
            'status_kepemilikan'  => 'Milik',
            'km_service_interval' => 5000,
            'last_service_km'     => 45000,
            'tahun_pembuatan'     => 2019,
            'warna'               => 'Hitam',
        ]);
        $asset1 = Asset::create([
            'asset_code'         => 'KND-2019-001',
            'asset_category_id'  => $catKendaraan->id,
            'name'               => 'Toyota Innova B 1234 ZZ',
            'purchase_date'      => '2019-03-15',
            'purchase_price'     => 285000000,
            'condition_status'   => 'Baik',
            'notes'              => 'Kendaraan operasional Kepala Cabang',
            'created_by'         => $admin->id,
            'assetable_type'     => VehicleDetail::class,
            'assetable_id'       => $vd1->id,
        ]);
        MaintenanceSchedule::create([
            'asset_id'          => $asset1->id,
            'schedule_type'     => 'distance_based',
            'interval_km'       => 5000,
            'next_service_km'   => 50000,
            'last_serviced_at'   => now()->subMonths(2),
            'is_active'         => true,
        ]);

        // ── Sample Gedung ─────────────────────────────────────────────────────
        $bd1 = BuildingDetail::create([
            'alamat'            => 'Jl. Jendral Sudirman No. 45, Kota Tasikmalaya, Jawa Barat',
            'luas_m2'           => 850.00,
            'status_kepemilikan'=> 'Milik',
            'tahun_bangunan'    => 2005,
            'keterangan'        => 'Gedung Kantor Cabang PT TASPEN Tasikmalaya',
        ]);
        $asset2 = Asset::create([
            'asset_code'         => 'GDG-2005-001',
            'asset_category_id'  => $catGedung->id,
            'name'               => 'Gedung Kantor PT TASPEN Cabang Sampel',
            'purchase_date'      => '2005-01-01',
            'purchase_price'     => 4500000000,
            'condition_status'   => 'Baik',
            'created_by'         => $admin->id,
            'assetable_type'     => BuildingDetail::class,
            'assetable_id'       => $bd1->id,
        ]);
        MaintenanceSchedule::create([
            'asset_id'         => $asset2->id,
            'schedule_type'    => 'time_based',
            'interval_months'  => 12,
            'next_service_date'=> now()->addDays(10),
            'last_serviced_at'  => now()->subMonths(11),
            'is_active'        => true,
        ]);

        // ── Sample Inventaris ─────────────────────────────────────────────────
        $inv1 = InventoryDetail::create([
            'merk'           => 'HP',
            'spesifikasi'    => 'HP LaserJet Pro M404dn, A4, Duplex, Network',
            'lokasi_ruangan' => 'Ruang Pelayanan Lt. 1',
            'serial_number'  => 'VNB3K12345',
            'garansi_sampai' => now()->addMonths(6),
        ]);
        $asset3 = Asset::create([
            'asset_code'         => 'INV-2022-001',
            'asset_category_id'  => $catInventaris->id,
            'name'               => 'Printer HP LaserJet Pro M404dn',
            'purchase_date'      => '2022-07-10',
            'purchase_price'     => 3800000,
            'condition_status'   => 'Rusak Ringan',
            'notes'              => 'Paper jam intermittent, perlu servis',
            'created_by'         => $admin->id,
            'assetable_type'     => InventoryDetail::class,
            'assetable_id'       => $inv1->id,
        ]);

        // ── Sample Repair Request from Karyawan ───────────────────────────────
        $repair1 = RepairRequest::create([
            'request_code'    => 'REQ-'.date('Ym').'-0001',
            'asset_id'        => $asset3->id,
            'requested_by'    => $karyawan->id,
            'type'            => 'corrective',
            'priority'        => 'Sedang',
            'description'     => 'Printer sering macet (paper jam) terutama saat mencetak lebih dari 20 lembar. Perlu dicek roller dan dibersihkan.',
            'estimated_cost'  => 350000,
            'requires_approval' => false,
            'status'          => 'Diproses',
            'approved_by'     => $admin->id,
            'approved_at'     => now()->subDays(2),
        ]);

        RepairLog::create([
            'repair_request_id'    => $repair1->id,
            'logged_by'            => $admin->id,
            'vendor_name'          => 'CV. Mitra Teknologi Mandiri',
            'service_date'         => now()->subDays(1),
            'actual_cost'          => 320000,
            'mechanic_notes'       => 'Roller pick-up diganti, bagian dalam dibersihkan. Printer sudah berfungsi normal kembali.',
        ]);

        // ── High-cost request needing Kepala approval ─────────────────────────
        RepairRequest::create([
            'request_code'    => 'REQ-'.date('Ym').'-0002',
            'asset_id'        => $asset2->id,
            'requested_by'    => $admin->id,
            'type'            => 'preventive',
            'priority'        => 'Tinggi',
            'description'     => 'Pengecatan ulang eksterior gedung kantor. Cat sudah terkelupas di beberapa titik dan mulai menimbulkan rembesan air saat hujan.',
            'estimated_cost'  => 45000000,
            'requires_approval' => true,
            'status'          => 'Diajukan',
        ]);
        // ── Branch Users (semua cabang PT TASPEN) ─────────────────────────────
        $this->call(BranchUsersSeeder::class);
    }
}
