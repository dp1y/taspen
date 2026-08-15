<x-app-layout>
    <x-slot name="title">Jadwal Pemeliharaan</x-slot>

    <div class="py-5 space-y-4">
        <div class="page-header">
            <div>
                <h2 class="page-title">Jadwal Pemeliharaan Aset</h2>
                @if($overdue > 0)
                    <p class="text-xs font-semibold text-red-600 mt-1 flex items-center gap-1.5">
                        <i class="ph ph-warning-circle text-sm"></i>
                        {{ $overdue }} aset melewati jadwal servis
                    </p>
                @endif
            </div>
        </div>

        <div class="card overflow-hidden mt-4">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Aset</th>
                            <th>Kategori</th>
                            <th>Tipe Jadwal</th>
                            <th>Jadwal Servis</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $sched)
                            @php
                                $daysLeft = $sched->next_service_date ? now()->diffInDays($sched->next_service_date, false) : null;
                                $isOverdue  = $daysLeft !== null && $daysLeft < 0;
                                $isWarning  = $daysLeft !== null && $daysLeft >= 0 && $daysLeft <= 7;
                            @endphp
                            <tr class="{{ $isOverdue ? 'bg-red-50/40' : '' }}">
                                <td>
                                    <a href="{{ route('assets.show', $sched->asset) }}" class="font-semibold text-slate-800 hover:text-[#1A6BAA] transition">{{ $sched->asset->name }}</a>
                                    <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $sched->asset->asset_code }}</p>
                                </td>
                                <td class="text-slate-500 font-medium">{{ $sched->asset->category->name }}</td>
                                <td>
                                    <span class="badge {{ $sched->schedule_type === 'time_based' ? 'bg-blue-100 text-[#1A6BAA]' : 'bg-amber-100 text-[#C8A228]' }}">
                                        {{ $sched->schedule_type === 'time_based' ? 'Berbasis Waktu' : 'Berbasis Jarak' }}
                                    </span>
                                </td>
                                <td>
                                    @if($sched->schedule_type === 'time_based' && $sched->next_service_date)
                                        <span class="text-sm font-semibold {{ $isOverdue ? 'text-red-600' : ($isWarning ? 'text-amber-600' : 'text-slate-700') }}">
                                            {{ $sched->next_service_date->format('d M Y') }}
                                        </span>
                                        @if($daysLeft !== null)
                                            <p class="text-[11px] mt-0.5 font-medium {{ $isOverdue ? 'text-red-500' : ($isWarning ? 'text-amber-500' : 'text-slate-400') }}">
                                                {{ $isOverdue ? abs($daysLeft).' hari terlambat' : ($daysLeft === 0 ? 'Hari ini!' : $daysLeft.' hari lagi') }}
                                            </p>
                                        @endif
                                    @elseif($sched->schedule_type === 'distance_based')
                                        <span class="text-sm font-semibold text-slate-700">{{ number_format($sched->next_service_km ?? 0) }} km</span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isOverdue)
                                        <span class="badge bg-red-100 text-red-700">Terlambat</span>
                                    @elseif($isWarning)
                                        <span class="badge bg-amber-100 text-amber-700">Segera</span>
                                    @else
                                        <span class="badge bg-emerald-100 text-emerald-700">Normal</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('maintenance.show', $sched) }}" class="btn-sm bg-[#F4F6F9] hover:bg-slate-200 text-[#1A6BAA] font-bold">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <i class="ph ph-calendar-blank text-4xl text-slate-300 mb-3 block"></i>
                                    <p class="text-slate-400">Tidak ada jadwal pemeliharaan aktif</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($schedules->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">{{ $schedules->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
