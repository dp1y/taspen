<x-app-layout>
    <x-slot name="title">Edit Aset: {{ $asset->name }}</x-slot>
    <div class="py-6 max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('assets.show', $asset) }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Detail Aset
            </a>
            <h2 class="mt-3 text-lg font-bold text-gray-900">Edit Aset: {{ $asset->name }}</h2>
            <p class="text-xs text-gray-500 mt-1 font-mono">{{ $asset->asset_code }}</p>
        </div>

        <form method="POST" action="{{ route('assets.update', $asset) }}" class="space-y-6">
            @csrf @method('PUT')

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-gray-700 border-b border-gray-100 pb-3">Informasi Dasar</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kategori</label>
                        <input type="text" value="{{ $asset->category->name }}" disabled class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 text-gray-500">
                        <input type="hidden" name="asset_category_id" value="{{ $asset->asset_category_id }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Aset <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $asset->name) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                        @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Perolehan</label>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga Perolehan (Rp)</label>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price', $asset->purchase_price) }}" min="0" step="1000" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi <span class="text-red-500">*</span></label>
                        <select name="condition_status" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach(['Baik','Rusak Ringan','Rusak Berat','Tidak Aktif'] as $c)
                                <option value="{{ $c }}" {{ old('condition_status', $asset->condition_status) == $c ? 'selected':'' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan</label>
                        <textarea name="notes" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes', $asset->notes) }}</textarea>
                    </div>
                </div>
            </div>

            @if($asset->assetable)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-gray-700 border-b border-gray-100 pb-3">Detail {{ $asset->category->name }}</h3>
                @php $d = $asset->assetable; $slug = $asset->category->slug; @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @if($slug === 'kendaraan-kantor')
                        <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Plat Nomor</label><input type="text" name="plat_nomor" value="{{ old('plat_nomor',$d->plat_nomor) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Merk / Tipe</label><input type="text" name="merk_tipe" value="{{ old('merk_tipe',$d->merk_tipe) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Odometer (km)</label><input type="number" name="odometer_km" value="{{ old('odometer_km',$d->odometer_km) }}" min="0" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Kepemilikan</label><select name="status_kepemilikan" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="Milik" {{ $d->status_kepemilikan === 'Milik' ? 'selected':'' }}>Milik</option><option value="Sewa" {{ $d->status_kepemilikan === 'Sewa' ? 'selected':'' }}>Sewa</option></select></div>
                    @elseif($slug === 'gedung-kantor' || $slug === 'rumah-dinas')
                        <div class="sm:col-span-2"><label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat</label><textarea name="alamat" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat',$d->alamat) }}</textarea></div>
                        <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Luas (m²)</label><input type="number" name="luas_m2" value="{{ old('luas_m2',$d->luas_m2) }}" step="0.01" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        @if($slug === 'rumah-dinas')
                            <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Penghuni</label><input type="text" name="penghuni" value="{{ old('penghuni',$d->penghuni) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        @endif
                    @else
                        <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Merk</label><input type="text" name="merk" value="{{ old('merk',$d->merk) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Lokasi Ruangan</label><input type="text" name="lokasi_ruangan" value="{{ old('lokasi_ruangan',$d->lokasi_ruangan) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-semibold text-gray-600 mb-1.5">Spesifikasi</label><textarea name="spesifikasi" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('spesifikasi',$d->spesifikasi) }}</textarea></div>
                        <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor Seri</label><input type="text" name="serial_number" value="{{ old('serial_number',$d->serial_number) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                    @endif
                </div>
            </div>
            @endif

            <div class="flex gap-3 justify-end">
                <a href="{{ route('assets.show', $asset) }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-app-layout>
