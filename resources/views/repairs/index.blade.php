<x-app-layout>
    <x-slot name="title">Permintaan Servis</x-slot>

    <div class="py-5 space-y-4">
        <div class="page-header">
            <div>
                <h2 class="page-title">{{ auth()->user()->isKaryawan() ? 'Laporan Servis Saya' : 'Permintaan Servis & Perbaikan' }}</h2>
                @if(!auth()->user()->isKaryawan() && $pendingApprovals > 0)
                    <p class="text-xs text-red-600 font-semibold mt-1 flex items-center gap-1.5">
                        <i class="ph ph-warning-circle text-sm"></i>
                        {{ $pendingApprovals }} permintaan menunggu persetujuan Kepala Cabang
                    </p>
                @endif
            </div>
            @if(!auth()->user()->isKepala())
                <a href="{{ route('repairs.create') }}" class="btn-primary">
                    <i class="ph ph-plus-circle text-lg"></i>
                    {{ auth()->user()->isKaryawan() ? 'Laporkan Kerusakan' : 'Ajukan Permintaan' }}
                </a>
            @endif
        </div>

        {{-- Filters --}}
        <form method="GET" class="card p-4 mt-4">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama aset..." class="input pl-9">
                </div>
                <select name="status" class="select sm:w-44">
                    <option value="">Semua Status</option>
                    @foreach(['Diajukan','Diproses','Selesai','Ditolak'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                @if(!auth()->user()->isKaryawan())
                    <select name="type" class="select sm:w-40">
                        <option value="">Semua Tipe</option>
                        <option value="corrective" {{ request('type') === 'corrective' ? 'selected' : '' }}>Korektif</option>
                        <option value="preventive" {{ request('type') === 'preventive' ? 'selected' : '' }}>Preventif</option>
                    </select>
                @endif
                <button type="submit" class="btn-primary">Filter</button>
                <a href="{{ route('repairs.index') }}" class="btn-secondary">Reset</a>
            </div>
        </form>

        <div class="card overflow-hidden mt-4">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr>
                        <th>Kode</th>
                        <th>Aset</th>
                        @if(!auth()->user()->isKaryawan())<th>Pelapor</th>@endif
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr></thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr>
                                <td><span class="font-mono text-[11px] font-bold text-[#1A6BAA] tracking-wide">{{ $req->request_code }}</span></td>
                                <td class="font-semibold text-slate-800">{{ $req->asset->name }}</td>
                                @if(!auth()->user()->isKaryawan())
                                    <td class="text-slate-500 font-medium">{{ $req->requester->name }}</td>
                                @endif
                                <td><span class="{{ $req->priority === 'Tinggi' ? 'priority-high' : ($req->priority === 'Sedang' ? 'priority-medium' : 'priority-low') }}">{{ $req->priority }}</span></td>
                                <td>
                                    <span class="{{ $req->status === 'Selesai' ? 'status-done' : ($req->status === 'Diproses' ? 'status-processing' : ($req->status === 'Ditolak' ? 'status-rejected' : 'status-submitted')) }}">
                                        {{ $req->status }}
                                    </span>
                                    @if($req->requires_approval && $req->status === 'Diajukan')
                                        <span class="badge bg-orange-100 text-orange-700 ml-1">Butuh Acc</span>
                                    @endif
                                </td>
                                <td class="text-slate-500 text-xs font-medium">{{ $req->created_at->format('d M Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('repairs.show', $req) }}" class="btn-sm bg-[#F4F6F9] hover:bg-slate-200 text-[#1A6BAA] font-bold">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isKaryawan() ? 5 : 6 }}" class="py-16 text-center text-slate-400 text-sm">
                                    <i class="ph ph-wrench text-4xl text-slate-300 mb-3 block"></i>
                                    Belum ada permintaan servis
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($requests->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">{{ $requests->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
