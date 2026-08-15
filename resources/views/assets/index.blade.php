<x-app-layout>
    <x-slot name="title">Manajemen Aset</x-slot>

    <div class="py-5 space-y-4">
        {{-- Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title">Daftar Aset</h2>
                <p class="page-subtitle">Kelola seluruh aset PT TASPEN Cabang</p>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('assets.create') }}" id="btn-add-asset" class="btn-primary">
                    <i class="ph ph-plus-circle text-lg"></i>
                    Tambah Aset
                </a>
            @endif
        </div>

        {{-- Filters --}}
        <form method="GET" class="card p-4">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama atau kode aset..."
                           class="input pl-9">
                </div>
                <select name="category" class="select sm:w-48">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="condition" class="select sm:w-44">
                    <option value="">Semua Kondisi</option>
                    @foreach(['Baik','Rusak Ringan','Rusak Berat','Tidak Aktif'] as $c)
                        <option value="{{ $c }}" {{ request('condition') == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">Filter</button>
                <a href="{{ route('assets.index') }}" class="btn-secondary">Reset</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="card overflow-hidden mt-4">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Kondisi</th>
                            <th>Tgl. Perolehan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assets as $asset)
                            <tr>
                                <td>
                                    <span class="font-mono text-[11px] font-bold text-[#1A6BAA] tracking-wide">{{ $asset->asset_code }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('assets.show', $asset) }}" class="font-semibold text-slate-800 hover:text-[#1A6BAA] transition">{{ $asset->name }}</a>
                                </td>
                                <td class="text-slate-500 font-medium">{{ $asset->category->name }}</td>
                                <td>
                                    <span class="{{ $asset->condition_status === 'Baik' ? 'condition-baik' : ($asset->condition_status === 'Rusak Ringan' ? 'condition-rusak-ringan' : ($asset->condition_status === 'Rusak Berat' ? 'condition-rusak-berat' : 'condition-tidak-aktif')) }}">
                                        {{ $asset->condition_status }}
                                    </span>
                                </td>
                                <td class="text-slate-500">{{ $asset->purchase_date ? $asset->purchase_date->format('d M Y') : '—' }}</td>
                                <td>
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('assets.show', $asset) }}" class="btn-sm bg-[#F4F6F9] hover:bg-slate-200 text-[#1A6BAA] font-bold">Detail</a>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('assets.edit', $asset) }}" class="btn-sm bg-blue-50 hover:bg-blue-100 text-blue-700">Edit</a>
                                            <form method="POST" action="{{ route('assets.destroy', $asset) }}" onsubmit="return confirm('Hapus aset ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-sm bg-red-50 hover:bg-red-100 text-red-700">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <i class="ph ph-package text-4xl text-slate-300 mb-3 block"></i>
                                    <p class="text-slate-400">Belum ada aset terdaftar</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($assets->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">{{ $assets->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
