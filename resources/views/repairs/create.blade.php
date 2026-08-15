<x-app-layout>
    <x-slot name="title">Ajukan Permintaan Servis</x-slot>

    <div class="py-6 max-w-2xl">
        <a href="{{ route('repairs.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-blue-600 transition mb-5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
        <h2 class="text-lg font-bold text-slate-900 mb-1">Ajukan Permintaan Servis</h2>
        @php $threshold = config('taspen.approval_threshold', 5000000); @endphp
        <p class="text-xs text-slate-500 mb-6">Permintaan di atas <strong>Rp {{ number_format($threshold,0,',','.') }}</strong> memerlukan persetujuan Kepala Cabang.</p>

        <form method="POST" action="{{ route('repairs.store') }}" class="space-y-5">
            @csrf
            <div class="card p-6 space-y-5">
                <div>
                    <label class="form-label">Aset <span class="text-red-500">*</span></label>
                    <select name="asset_id" required class="select @error('asset_id') border-red-400 @enderror">
                        <option value="">— Pilih Aset —</option>
                        @foreach($assets->groupBy(fn($a) => $a->category->name) as $catName => $catAssets)
                            <optgroup label="{{ $catName }}">
                                @foreach($catAssets as $a)
                                    <option value="{{ $a->id }}" {{ (old('asset_id', $selectedAsset?->id) == $a->id) ? 'selected' : '' }}>
                                        {{ $a->name }} ({{ $a->asset_code }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('asset_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Prioritas <span class="text-red-500">*</span></label>
                        <select name="priority" required class="select">
                            @foreach(['Rendah','Sedang','Tinggi'] as $p)
                                <option value="{{ $p }}" {{ old('priority','Sedang') === $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Tipe Servis</label>
                        <select name="type" class="select">
                            <option value="corrective" {{ old('type','corrective') === 'corrective' ? 'selected' : '' }}>Korektif</option>
                            <option value="preventive" {{ old('type') === 'preventive' ? 'selected' : '' }}>Preventif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="form-label">Deskripsi Masalah <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="4" required placeholder="Jelaskan kerusakan atau kebutuhan servis secara detail..."
                              class="input resize-none @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                    @error('description')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Estimasi Biaya (Rp)</label>
                    <input type="number" name="estimated_cost" value="{{ old('estimated_cost') }}" min="0" step="1000"
                           placeholder="0" class="input">
                    <p class="text-xs text-slate-400 mt-1.5">Bila melebihi Rp {{ number_format($threshold,0,',','.') }}, diperlukan persetujuan Kepala Cabang.</p>
                </div>
            </div>

            <div class="flex gap-3 justify-end">
                <a href="{{ route('repairs.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Ajukan Permintaan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
