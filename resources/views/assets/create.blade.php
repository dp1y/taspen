<x-app-layout>
    <x-slot name="title">Tambah Aset Baru</x-slot>

    <div class="py-6 max-w-3xl">
        {{-- Back --}}
        <a href="{{ route('assets.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-blue-600 transition mb-5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Aset
        </a>
        <h2 class="text-lg font-bold text-slate-900 mb-6">Tambah Aset Baru</h2>

        <form method="POST" action="{{ route('assets.store') }}"
              x-data="{
                  categorySlug: '{{ old('category_slug','') }}',
                  scheduleType: '{{ old('schedule_type','') }}',
                  onCategoryChange() {
                      const sel = document.querySelector('#category-select');
                      const opt = sel ? sel.options[sel.selectedIndex] : null;
                      this.categorySlug = opt ? (opt.dataset.slug || '') : '';
                  }
              }"
              class="space-y-5">
            @csrf

            {{-- ── Base info ── --}}
            <div class="card p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-700 pb-3 border-b border-slate-100">Informasi Dasar Aset</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="form-label">Kategori Aset <span class="text-red-500">*</span></label>
                        <select name="asset_category_id" id="category-select" @change="onCategoryChange()" required
                                class="select @error('asset_category_id') border-red-400 @enderror">
                            <option value="">— Pilih Kategori —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" data-slug="{{ $cat->slug }}" {{ old('asset_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('asset_category_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Nama Aset <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama aset..."
                               class="input @error('name') border-red-400 @enderror">
                        @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Tanggal Perolehan</label>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date') }}" class="input">
                    </div>
                    <div>
                        <label class="form-label">Harga Perolehan (Rp)</label>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price') }}" min="0" step="1000" placeholder="0" class="input">
                    </div>
                    <div>
                        <label class="form-label">Kondisi <span class="text-red-500">*</span></label>
                        <select name="condition_status" required class="select">
                            @foreach(['Baik','Rusak Ringan','Rusak Berat','Tidak Aktif'] as $c)
                                <option value="{{ $c }}" {{ old('condition_status','Baik') == $c ? 'selected':'' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" rows="2" placeholder="Catatan tambahan..." class="input resize-none">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ── Vehicle detail ── --}}
            <div x-show="categorySlug === 'kendaraan-kantor'" x-cloak class="card p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-700 pb-3 border-b border-slate-100">Detail Kendaraan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div><label class="form-label">Plat Nomor</label><input type="text" name="plat_nomor" value="{{ old('plat_nomor') }}" placeholder="B 1234 XX" class="input"></div>
                    <div><label class="form-label">Merk / Tipe</label><input type="text" name="merk_tipe" value="{{ old('merk_tipe') }}" class="input"></div>
                    <div><label class="form-label">Odometer (km)</label><input type="number" name="odometer_km" value="{{ old('odometer_km', 0) }}" min="0" class="input"></div>
                    <div><label class="form-label">Status Kepemilikan</label><select name="status_kepemilikan" class="select"><option value="Milik">Milik</option><option value="Sewa">Sewa</option></select></div>
                    <div><label class="form-label">Interval Servis (km)</label><input type="number" name="km_service_interval" value="{{ old('km_service_interval', 5000) }}" min="1" class="input"></div>
                    <div><label class="form-label">Tahun Pembuatan</label><input type="number" name="tahun_pembuatan" value="{{ old('tahun_pembuatan') }}" min="1990" max="{{ date('Y') }}" class="input"></div>
                    <div><label class="form-label">Warna</label><input type="text" name="warna" value="{{ old('warna') }}" placeholder="Hitam" class="input"></div>
                </div>
            </div>

            {{-- ── Building detail ── --}}
            <div x-show="categorySlug === 'gedung-kantor'" x-cloak class="card p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-700 pb-3 border-b border-slate-100">Detail Gedung Kantor</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2"><label class="form-label">Alamat</label><textarea name="alamat" rows="2" class="input resize-none">{{ old('alamat') }}</textarea></div>
                    <div><label class="form-label">Luas (m²)</label><input type="number" name="luas_m2" value="{{ old('luas_m2') }}" step="0.01" min="0" class="input"></div>
                    <div><label class="form-label">Status Kepemilikan</label><select name="status_kepemilikan" class="select"><option value="Milik">Milik</option><option value="Sewa">Sewa</option></select></div>
                    <div><label class="form-label">Tahun Bangunan</label><input type="number" name="tahun_bangunan" value="{{ old('tahun_bangunan') }}" class="input"></div>
                </div>
            </div>

            {{-- ── Residence detail ── --}}
            <div x-show="categorySlug === 'rumah-dinas'" x-cloak class="card p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-700 pb-3 border-b border-slate-100">Detail Rumah Dinas</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2"><label class="form-label">Alamat</label><textarea name="alamat" rows="2" class="input resize-none">{{ old('alamat') }}</textarea></div>
                    <div><label class="form-label">Luas (m²)</label><input type="number" name="luas_m2" value="{{ old('luas_m2') }}" step="0.01" min="0" class="input"></div>
                    <div><label class="form-label">Penghuni</label><input type="text" name="penghuni" value="{{ old('penghuni') }}" class="input"></div>
                    <div><label class="form-label">Jabatan Penghuni</label><input type="text" name="jabatan_penghuni" value="{{ old('jabatan_penghuni') }}" class="input"></div>
                    <div><label class="form-label">Tanggal Mulai Huni</label><input type="date" name="tanggal_mulai_huni" value="{{ old('tanggal_mulai_huni') }}" class="input"></div>
                </div>
            </div>

            {{-- ── Inventory detail ── --}}
            <div x-show="categorySlug === 'inventaris-it'" x-cloak class="card p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-700 pb-3 border-b border-slate-100">Detail Inventaris / IT</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div><label class="form-label">Merk</label><input type="text" name="merk" value="{{ old('merk') }}" class="input"></div>
                    <div><label class="form-label">Lokasi Ruangan</label><input type="text" name="lokasi_ruangan" value="{{ old('lokasi_ruangan') }}" class="input"></div>
                    <div class="sm:col-span-2"><label class="form-label">Spesifikasi</label><textarea name="spesifikasi" rows="2" class="input resize-none">{{ old('spesifikasi') }}</textarea></div>
                    <div><label class="form-label">Nomor Seri</label><input type="text" name="serial_number" value="{{ old('serial_number') }}" class="input"></div>
                    <div><label class="form-label">Garansi Sampai</label><input type="date" name="garansi_sampai" value="{{ old('garansi_sampai') }}" class="input"></div>
                </div>
            </div>

            {{-- ── Maintenance schedule ── --}}
            <div x-show="categorySlug !== ''" x-cloak class="card p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-700 pb-3 border-b border-slate-100">Jadwal Pemeliharaan <span class="font-normal text-slate-400">(opsional)</span></h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="form-label">Tipe Jadwal</label>
                        <select name="schedule_type" x-model="scheduleType" class="select">
                            <option value="">— Tidak ada jadwal —</option>
                            <option value="time_based">Berbasis Waktu (Bulan)</option>
                            <option value="distance_based">Berbasis Jarak (KM)</option>
                        </select>
                    </div>
                    <div x-show="scheduleType === 'time_based'" x-cloak>
                        <label class="form-label">Interval (Bulan)</label>
                        <input type="number" name="interval_months" value="{{ old('interval_months', 6) }}" min="1" class="input">
                    </div>
                    <div x-show="scheduleType === 'time_based'" x-cloak>
                        <label class="form-label">Jadwal Servis Pertama</label>
                        <input type="date" name="next_service_date" value="{{ old('next_service_date') }}" class="input">
                    </div>
                    <div x-show="scheduleType === 'distance_based'" x-cloak>
                        <label class="form-label">Interval (km)</label>
                        <input type="number" name="interval_km" value="{{ old('interval_km', 5000) }}" min="1" class="input">
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 justify-end pt-1">
                <a href="{{ route('assets.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Aset
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
