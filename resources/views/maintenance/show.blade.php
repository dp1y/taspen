<x-app-layout>
    <x-slot name="title">Detail Jadwal: {{ $schedule->asset->name }}</x-slot>
    <div class="py-6 max-w-3xl space-y-6">
        <div class="mb-2">
            <a href="{{ route('maintenance.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Jadwal
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">{{ $schedule->asset->name }}</h2>
                    <p class="text-xs text-gray-500 mt-1">{{ $schedule->asset->category->name }} &bull; {{ $schedule->asset->asset_code }}</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $schedule->schedule_type === 'time_based' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                    {{ $schedule->schedule_type === 'time_based' ? 'Berbasis Waktu' : 'Berbasis Jarak' }}
                </span>
            </div>

            <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                @if($schedule->schedule_type === 'time_based')
                    <div>
                        <p class="text-xs text-gray-400">Interval</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $schedule->interval_months }} bulan</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Jadwal Servis Berikutnya</p>
                        @php $daysLeft = $schedule->next_service_date ? now()->diffInDays($schedule->next_service_date, false) : null; @endphp
                        <p class="text-sm font-semibold mt-0.5 {{ $daysLeft !== null && $daysLeft < 0 ? 'text-red-600' : ($daysLeft !== null && $daysLeft <= 7 ? 'text-orange-600' : 'text-gray-800') }}">
                            {{ $schedule->next_service_date ? $schedule->next_service_date->format('d M Y') : '-' }}
                        </p>
                        @if($daysLeft !== null)
                            <p class="text-xs text-gray-400">{{ $daysLeft < 0 ? abs($daysLeft) . ' hari terlambat' : ($daysLeft === 0 ? 'Hari ini' : $daysLeft . ' hari lagi') }}</p>
                        @endif
                    </div>
                @else
                    <div>
                        <p class="text-xs text-gray-400">Interval</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($schedule->interval_km) }} km</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Servis Berikutnya Pada</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ number_format($schedule->next_service_km) }} km</p>
                    </div>
                @endif
                <div>
                    <p class="text-xs text-gray-400">Terakhir Diservis</p>
                    <p class="text-sm font-semibold text-gray-800 mt-0.5">
                        {{ $schedule->last_serviced_at ? $schedule->last_serviced_at->format('d M Y') : 'Belum pernah' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Peringatan Dini</p>
                    <p class="text-sm font-semibold text-gray-800 mt-0.5">H-{{ $schedule->early_warning_days }} hari</p>
                </div>
            </div>
        </div>

        <!-- History of repairs for this asset -->
        @if($schedule->asset->repairRequests->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">Riwayat Servis Aset</h3>
            <div class="space-y-3">
                @foreach($schedule->asset->repairRequests->sortByDesc('created_at')->take(10) as $req)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <div>
                            <a href="{{ route('repairs.show', $req) }}" class="text-xs font-mono font-semibold text-blue-600 hover:underline">{{ $req->request_code }}</a>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $req->description }}</p>
                        </div>
                        <span class="flex-shrink-0 ml-4 text-xs font-semibold px-2 py-0.5 rounded-full
                            {{ $req->status === 'Selesai' ? 'bg-green-100 text-green-700' : ($req->status === 'Diproses' ? 'bg-yellow-100 text-yellow-700' : ($req->status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700')) }}">
                            {{ $req->status }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex gap-3">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('repairs.create', ['asset_id' => $schedule->asset_id]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Ajukan Permintaan Servis
                </a>
            @endif
            <a href="{{ route('assets.show', $schedule->asset) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition">
                Lihat Detail Aset
            </a>
        </div>
    </div>
</x-app-layout>
