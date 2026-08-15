<x-app-layout>
    <x-slot name="title">Detail Aset: {{ $asset->name }}</x-slot>
    <div class="py-6 max-w-4xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <a href="{{ route('assets.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            @if(auth()->user()->isAdmin())
                <div class="sm:ml-auto flex gap-2">
                    <a href="{{ route('assets.edit', $asset) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                    </a>
                    <a href="{{ route('repairs.create', ['asset_id' => $asset->id]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                        Ajukan Servis
                    </a>
                </div>
            @endif
        </div>

        <!-- Asset Header -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="font-mono text-xs font-bold text-blue-700 bg-blue-50 px-3 py-1 rounded-full">{{ $asset->asset_code }}</span>
                    <h2 class="mt-3 text-xl font-bold text-gray-900">{{ $asset->name }}</h2>
                    <p class="text-sm text-gray-500 mt-1">{{ $asset->category->name }}</p>
                </div>
                <span class="text-sm font-bold px-3 py-1.5 rounded-xl
                    {{ $asset->condition_status === 'Baik' ? 'bg-green-100 text-green-700' : ($asset->condition_status === 'Rusak Ringan' ? 'bg-yellow-100 text-yellow-700' : ($asset->condition_status === 'Rusak Berat' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600')) }}">
                    {{ $asset->condition_status }}
                </span>
            </div>

            <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                <div>
                    <p class="text-xs text-gray-400">Tanggal Perolehan</p>
                    <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $asset->purchase_date ? $asset->purchase_date->format('d M Y') : '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Harga Perolehan</p>
                    <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $asset->purchase_price ? 'Rp ' . number_format($asset->purchase_price, 0, ',', '.') : '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Dicatat Oleh</p>
                    <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $asset->creator->name }}</p>
                </div>
            </div>

            @if($asset->notes)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 mb-1">Catatan</p>
                    <p class="text-sm text-gray-700">{{ $asset->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Dynamic Detail Card -->
        @if($asset->assetable)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">Detail {{ $asset->category->name }}</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @php $d = $asset->assetable; $slug = $asset->category->slug; @endphp

                @if($slug === 'kendaraan-kantor')
                    <div><p class="text-xs text-gray-400">Plat Nomor</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->plat_nomor ?? '-' }}</p></div>
                    <div><p class="text-xs text-gray-400">Merk / Tipe</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->merk_tipe ?? '-' }}</p></div>
                    <div><p class="text-xs text-gray-400">Odometer</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($d->odometer_km) }} km</p></div>
                    <div><p class="text-xs text-gray-400">Status Kepemilikan</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->status_kepemilikan }}</p></div>
                    <div><p class="text-xs text-gray-400">Interval Servis</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($d->km_service_interval) }} km</p></div>
                    <div><p class="text-xs text-gray-400">Servis Terakhir</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($d->last_service_km) }} km</p></div>
                @elseif($slug === 'gedung-kantor')
                    <div class="col-span-2 sm:col-span-3"><p class="text-xs text-gray-400">Alamat</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->alamat }}</p></div>
                    <div><p class="text-xs text-gray-400">Luas</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($d->luas_m2, 2) }} m²</p></div>
                    <div><p class="text-xs text-gray-400">Kepemilikan</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->status_kepemilikan }}</p></div>
                    @if($d->tahun_bangunan)<div><p class="text-xs text-gray-400">Tahun Bangunan</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->tahun_bangunan }}</p></div>@endif
                @elseif($slug === 'rumah-dinas')
                    <div class="col-span-2 sm:col-span-3"><p class="text-xs text-gray-400">Alamat</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->alamat }}</p></div>
                    <div><p class="text-xs text-gray-400">Luas</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($d->luas_m2, 2) }} m²</p></div>
                    <div><p class="text-xs text-gray-400">Penghuni</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->penghuni ?? '-' }}</p></div>
                    @if($d->jabatan_penghuni)<div><p class="text-xs text-gray-400">Jabatan</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->jabatan_penghuni }}</p></div>@endif
                @else
                    <div><p class="text-xs text-gray-400">Merk</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->merk }}</p></div>
                    <div><p class="text-xs text-gray-400">Lokasi Ruangan</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->lokasi_ruangan }}</p></div>
                    @if($d->serial_number)<div><p class="text-xs text-gray-400">No. Seri</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->serial_number }}</p></div>@endif
                    @if($d->garansi_sampai)<div><p class="text-xs text-gray-400">Garansi s/d</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $d->garansi_sampai->format('d M Y') }}</p></div>@endif
                    @if($d->spesifikasi)
                        <div class="col-span-2 sm:col-span-3"><p class="text-xs text-gray-400">Spesifikasi</p><p class="text-sm text-gray-700 mt-0.5">{{ $d->spesifikasi }}</p></div>
                    @endif
                @endif
            </div>
        </div>
        @endif

        <!-- Active Maintenance Schedule -->
        @php $sched = $asset->maintenanceSchedules->where('is_active', true)->first(); @endphp
        @if($sched)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-800">Jadwal Pemeliharaan Aktif</h3>
                <a href="{{ route('maintenance.show', $sched) }}" class="text-xs text-blue-600 hover:underline">Detail</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div><p class="text-xs text-gray-400">Tipe</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $sched->schedule_type === 'time_based' ? 'Berbasis Waktu' : 'Berbasis Jarak' }}</p></div>
                @if($sched->schedule_type === 'time_based')
                    <div><p class="text-xs text-gray-400">Interval</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $sched->interval_months }} bulan</p></div>
                    <div><p class="text-xs text-gray-400">Jadwal Berikutnya</p>
                        <p class="text-sm font-semibold mt-0.5 {{ $sched->isDue() ? 'text-red-600' : ($sched->isWarningDue() ? 'text-orange-600' : 'text-gray-800') }}">
                            {{ $sched->next_service_date ? $sched->next_service_date->format('d M Y') : '-' }}
                        </p>
                    </div>
                @else
                    <div><p class="text-xs text-gray-400">Interval KM</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($sched->interval_km) }} km</p></div>
                    <div><p class="text-xs text-gray-400">Servis Berikutnya</p><p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($sched->next_service_km) }} km</p></div>
                @endif
            </div>
        </div>
        @endif

        <!-- Repair History -->
        @if($asset->repairRequests->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">Riwayat Permintaan Servis</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead><tr class="border-b border-gray-100">
                        <th class="pb-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                        <th class="pb-3 text-left text-xs font-semibold text-gray-500 uppercase">Deskripsi</th>
                        <th class="pb-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="pb-3 text-left text-xs font-semibold text-gray-500 uppercase">Biaya Aktual</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($asset->repairRequests->sortByDesc('created_at') as $req)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3"><a href="{{ route('repairs.show', $req) }}" class="text-xs font-mono font-semibold text-blue-600 hover:underline">{{ $req->request_code }}</a></td>
                                <td class="py-3 text-xs text-gray-700 max-w-xs truncate">{{ $req->description }}</td>
                                <td class="py-3"><span class="text-xs font-semibold px-2 py-0.5 rounded-full
                                    {{ $req->status === 'Selesai' ? 'bg-green-100 text-green-700' : ($req->status === 'Diproses' ? 'bg-yellow-100 text-yellow-700' : ($req->status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700')) }}">{{ $req->status }}</span></td>
                                <td class="py-3 text-xs text-gray-700">
                                    @if($req->logs->count() > 0)
                                        Rp {{ number_format($req->logs->sum('actual_cost'), 0, ',', '.') }}
                                    @else -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
