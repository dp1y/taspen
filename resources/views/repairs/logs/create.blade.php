<x-app-layout>
    <x-slot name="title">Catat Hasil Servis</x-slot>
    <div class="py-6 max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('repairs.show', $repair) }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali</a>
            <h2 class="mt-3 text-lg font-bold text-gray-900">Catat Hasil Servis</h2>
            <p class="text-xs text-gray-500 mt-1">Permintaan: <span class="font-mono font-semibold">{{ $repair->request_code }}</span> &bull; {{ $repair->asset->name }}</p>
        </div>
        <form method="POST" action="{{ route('repairs.logs.store', $repair) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Vendor / Bengkel <span class="text-red-500">*</span></label>
                        <input type="text" name="vendor_name" value="{{ old('vendor_name') }}" required id="vendor-name" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('vendor_name') border-red-400 @enderror" placeholder="CV. Bengkel Maju Jaya">
                        @error('vendor_name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Servis <span class="text-red-500">*</span></label>
                        <input type="date" name="service_date" value="{{ old('service_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Biaya Aktual (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="actual_cost" value="{{ old('actual_cost') }}" required min="0" step="1000" id="actual-cost" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('actual_cost') border-red-400 @enderror">
                        @error('actual_cost')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    @if($repair->asset->assetable_type === 'App\\Models\\VehicleDetail')
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Odometer Setelah Servis (km)</label>
                        <input type="number" name="odometer_after_service" value="{{ old('odometer_after_service', $repair->asset->assetable->odometer_km) }}" min="0" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    @endif
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Mekanik / Hasil Servis</label>
                        <textarea name="mechanic_notes" rows="4" id="mechanic-notes" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Deskripsikan pekerjaan yang dilakukan...">{{ old('mechanic_notes') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Invoice / Bukti Pembayaran</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-200 border-dashed rounded-xl hover:border-blue-400 transition">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <div class="text-sm text-gray-600"><label for="invoice" class="cursor-pointer text-blue-600 hover:underline font-medium">Upload file</label><span> atau seret ke sini</span></div>
                                <p class="text-xs text-gray-400">PDF, JPG, PNG — maks. 5MB</p>
                                <input id="invoice" name="invoice" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 justify-end">
                <a href="{{ route('repairs.show', $repair) }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition">Batal</a>
                <button type="submit" id="btn-save-log" class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">Simpan Catatan Servis</button>
            </div>
        </form>
    </div>
</x-app-layout>
