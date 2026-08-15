<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="py-5 space-y-5">

        {{-- Welcome bar --}}
        <div class="flex items-center justify-between">
            <div>
                <h2 class="page-title">Dashboard</h2>
                <p class="page-subtitle">
                    Selamat datang, <strong class="text-[#1A6BAA]">{{ auth()->user()->name }}</strong> &mdash; {{ now()->isoFormat('dddd, D MMMM Y') }}
                </p>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('assets.create') }}" class="btn-primary hidden sm:inline-flex">
                    <i class="ph ph-plus-circle text-lg"></i> Tambah Aset
                </a>
            @elseif(auth()->user()->isKaryawan())
                <a href="{{ route('repairs.create') }}" class="btn-primary hidden sm:inline-flex">
                    <i class="ph ph-wrench text-lg"></i> Laporkan Kerusakan
                </a>
            @endif
        </div>

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
            @php
                $cards = [
                    ['label' => 'Total Aset',          'value' => number_format($metrics['total_assets']),
                     'border' => 'stat-card-blue',   'iconbg' => 'bg-[#1A6BAA]', 'textcol' => 'text-[#1A6BAA]',
                     'icon' => 'package'],
                    ['label' => 'Perlu Perhatian',     'value' => number_format($metrics['needs_attention']),
                     'border' => 'stat-card-amber',  'iconbg' => 'bg-[#C8A228]', 'textcol' => 'text-[#C8A228]',
                     'icon' => 'warning-circle'],
                    ['label' => 'Persetujuan Pending', 'value' => number_format($metrics['pending_approvals']),
                     'border' => 'stat-card-red',    'iconbg' => 'bg-red-600',   'textcol' => 'text-red-600',
                     'icon' => 'clock-user'],
                    ['label' => 'Pengeluaran Bulan Ini', 'value' => 'Rp '.number_format($metrics['this_month_spend'],0,',','.'),
                     'border' => 'stat-card-green',  'iconbg' => 'bg-emerald-600', 'textcol' => 'text-emerald-700',
                     'icon' => 'money'],
                ];
            @endphp

            @foreach($cards as $card)
                <div class="{{ $card['border'] }}">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 {{ $card['iconbg'] }}">
                        <i class="ph ph-{{ $card['icon'] }} text-white text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500 font-bold uppercase tracking-wide">{{ $card['label'] }}</p>
                        <p class="text-xl font-bold {{ $card['textcol'] }} mt-0.5 tabular-nums">{{ $card['value'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Charts --}}
        @if(!auth()->user()->isKaryawan())
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="card p-5 lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#1A6BAA]">Pengeluaran Pemeliharaan</h3>
                        <p class="text-xs text-slate-400 mt-0.5">12 bulan terakhir (Rupiah)</p>
                    </div>
                </div>
                <div class="h-52"><canvas id="monthlyChart"></canvas></div>
            </div>
            <div class="card p-5">
                <h3 class="text-sm font-bold text-[#1A6BAA] mb-1">Aset per Kategori</h3>
                <p class="text-xs text-slate-400 mb-4">Distribusi saat ini</p>
                <div class="h-44"><canvas id="categoryChart"></canvas></div>
            </div>
        </div>
        @endif

        {{-- Bottom panels --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">

            {{-- Upcoming maintenance --}}
            @if(!auth()->user()->isKaryawan())
            <div class="card overflow-hidden lg:col-span-3">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between bg-[#F4F6F9]">
                    <div class="flex items-center gap-2">
                        <i class="ph ph-calendar-check text-[#1A6BAA] text-lg"></i>
                        <h3 class="text-sm font-bold text-[#1A6BAA]">Jadwal Servis Mendatang</h3>
                    </div>
                    <a href="{{ route('maintenance.index') }}" class="text-xs text-[#C8A228] hover:underline font-bold">Lihat semua →</a>
                </div>
                <div class="divide-y divide-slate-100 px-5">
                    @forelse($upcomingServices as $sched)
                        @php $daysLeft = now()->diffInDays($sched->next_service_date, false); @endphp
                        <div class="flex items-center justify-between py-3 group">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-slate-800 truncate">{{ $sched->asset->name }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $sched->asset->category->name }}</p>
                            </div>
                            <span class="ml-3 flex-shrink-0 badge
                                {{ $daysLeft < 0 ? 'bg-red-100 text-red-700' : ($daysLeft <= 7 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">
                                {{ $daysLeft < 0 ? abs($daysLeft).'h telat' : ($daysLeft === 0 ? 'Hari ini' : $sched->next_service_date->format('d M')) }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-sm text-slate-400">Tidak ada jadwal mendatang</div>
                    @endforelse
                </div>
            </div>
            @endif

            {{-- Status dist --}}
            @if(!auth()->user()->isKaryawan())
            <div class="card p-5 lg:col-span-2">
                <h3 class="text-sm font-bold text-[#1A6BAA] mb-1">Status Servis</h3>
                <p class="text-xs text-slate-400 mb-4">Distribusi permintaan</p>
                <div class="h-44"><canvas id="statusChart"></canvas></div>
            </div>
            @endif
        </div>

        {{-- Recent repairs table --}}
        <div class="card overflow-hidden mt-4">
            <div class="px-5 py-3.5 border-b flex items-center justify-between" style="border-bottom-color:#1A6BAA; border-bottom-width:2px;">
                <div class="flex items-center gap-2">
                    <i class="ph ph-wrench text-[#1A6BAA] text-lg"></i>
                    <h3 class="text-sm font-bold text-[#1A6BAA]">
                        {{ auth()->user()->isKaryawan() ? 'Laporan Servis Saya' : 'Permintaan Servis Terbaru' }}
                    </h3>
                </div>
                <a href="{{ route('repairs.index') }}" class="text-xs text-[#C8A228] hover:underline font-bold">Lihat semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr>
                        <th>Kode</th><th>Aset</th><th>Prioritas</th><th>Status</th><th>Tanggal</th>
                    </tr></thead>
                    <tbody>
                        @forelse($recentRequests as $req)
                            <tr>
                                <td><a href="{{ route('repairs.show', $req) }}" class="font-mono text-xs font-bold text-[#1A6BAA] hover:underline">{{ $req->request_code }}</a></td>
                                <td class="font-semibold text-slate-800">{{ $req->asset->name }}</td>
                                <td><span class="{{ $req->priority === 'Tinggi' ? 'priority-high' : ($req->priority === 'Sedang' ? 'priority-medium' : 'priority-low') }}">{{ $req->priority }}</span></td>
                                <td>
                                    <span class="{{ $req->status === 'Selesai' ? 'status-done' : ($req->status === 'Diproses' ? 'status-processing' : ($req->status === 'Ditolak' ? 'status-rejected' : 'status-submitted')) }}">
                                        {{ $req->status }}
                                    </span>
                                </td>
                                <td class="text-slate-500 text-xs font-medium">{{ $req->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-10 text-center text-slate-400 text-sm">Belum ada permintaan servis</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    @push('scripts')
    @if(!auth()->user()->isKaryawan())
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
        Chart.defaults.font.size = 11;
        Chart.defaults.color = '#94a3b8';
        const taspenBlue = '#1A6BAA';
        const taspenGold = '#C8A228';
        const palette = ['#1A6BAA','#C8A228','#10B981','#EF4444','#8B5CF6','#0EA5E9'];

        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: @json($monthly['labels']),
                datasets: [{ label: 'Pengeluaran', data: @json($monthly['data']),
                    backgroundColor: taspenBlue, borderRadius: 4, borderSkipped: false, hoverBackgroundColor: '#155990' }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false },
                    tooltip: { callbacks: { label: ctx => ' Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y) } } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' }, border: { display: false },
                         ticks: { callback: v => v >= 1e6 ? 'Rp '+(v/1e6).toFixed(0)+'jt' : v } },
                    x: { grid: { display: false }, border: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('categoryChart'), {
            type: 'doughnut',
            data: { labels: @json($byCategory['labels']),
                datasets: [{ data: @json($byCategory['data']), backgroundColor: palette, borderWidth: 3, borderColor: '#fff' }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '65%',
                plugins: { legend: { position: 'bottom', labels: { padding: 12, boxWidth: 10, usePointStyle: true, pointStyle: 'circle' } } } }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: { labels: @json($statusDist['labels']),
                datasets: [{ data: @json($statusDist['data']),
                    backgroundColor: ['#1A6BAA','#C8A228','#10B981','#EF4444'], borderWidth: 3, borderColor: '#fff' }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '65%',
                plugins: { legend: { position: 'bottom', labels: { padding: 12, boxWidth: 10, usePointStyle: true, pointStyle: 'circle' } } } }
        });
    </script>
    @endif
    @endpush
</x-app-layout>
