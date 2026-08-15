<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->isAdmin(); }

    public function rules(): array
    {
        return [
            'asset_category_id' => ['required', 'exists:asset_categories,id'],
            'name'              => ['required', 'string', 'max:150'],
            'purchase_date'     => ['nullable', 'date'],
            'purchase_price'    => ['nullable', 'numeric', 'min:0'],
            'condition_status'  => ['required', 'in:Baik,Rusak Ringan,Rusak Berat,Tidak Aktif'],
            'notes'             => ['nullable', 'string'],
            // Vehicle
            'plat_nomor'        => ['nullable', 'string', 'max:15'],
            'merk_tipe'         => ['nullable', 'string', 'max:100'],
            'odometer_km'       => ['nullable', 'integer', 'min:0'],
            'status_kepemilikan' => ['nullable', 'in:Milik,Sewa'],
            'km_service_interval' => ['nullable', 'integer', 'min:1'],
            'tahun_pembuatan'   => ['nullable', 'integer', 'min:1900'],
            'warna'             => ['nullable', 'string', 'max:50'],
            // Building / Residence
            'alamat'            => ['nullable', 'string'],
            'luas_m2'           => ['nullable', 'numeric', 'min:0'],
            'tahun_bangunan'    => ['nullable', 'integer'],
            'keterangan'        => ['nullable', 'string'],
            'penghuni'          => ['nullable', 'string', 'max:150'],
            'jabatan_penghuni'  => ['nullable', 'string', 'max:100'],
            'tanggal_mulai_huni' => ['nullable', 'date'],
            // Inventory
            'merk'              => ['nullable', 'string', 'max:100'],
            'spesifikasi'       => ['nullable', 'string'],
            'lokasi_ruangan'    => ['nullable', 'string', 'max:100'],
            'serial_number'     => ['nullable', 'string', 'max:100'],
            'garansi_sampai'    => ['nullable', 'date'],
            // Maintenance Schedule
            'schedule_type'     => ['nullable', 'in:time_based,distance_based'],
            'interval_months'   => ['nullable', 'integer', 'min:1'],
            'interval_km'       => ['nullable', 'integer', 'min:1'],
            'next_service_date' => ['nullable', 'date'],
        ];
    }
}
