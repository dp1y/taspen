<x-app-layout>
    <x-slot name="title">Detail Permintaan Servis</x-slot>

    <div class="py-5 max-w-4xl space-y-4">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('repairs.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-[#003DA5] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            @if($repair->isInProgress() && auth()->user()->isAdmin())
                <a href="{{ route('repairs.logs.create', $repair) }}" class="sm:ml-auto btn-success">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Catat Hasil Servis
                </a>
            @endif
        </div>

        {{-- Main detail --}}
        <div class="card p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
                <div>
                    <span class="font-mono text-xs font-bold text-[#003DA5] bg-[#F0F4FF] px-3 py-1 rounded-full">{{ $repair->request_code }}</span>
                    <h2 class="mt-3 text-base font-bold text-slate-900">{{ $repair->asset->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $repair->asset->category->name }}
                        <span class="text-slate-300 mx-1">·</span>
                        <span class="font-mono">{{ $repair->asset->asset_code }}</span>
                    </p>
                </div>
                <span class="{{ $repair->status === 'Selesai' ? 'status-done' : ($repair->status === 'Diproses' ? 'status-processing' : ($repair->status === 'Ditolak' ? 'status-rejected' : 'status-submitted')) }} text-xs px-3 py-1.5">
                    {{ $repair->status }}
                </span>
            </div>

            <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-4 border-y border-slate-100">
                <div>
                    <dt class="text-[11px] text-slate-400 font-medium uppercase tracking-wide">Prioritas</dt>
                    <dd class="mt-1.5"><span class="{{ $repair->priority === 'Tinggi' ? 'priority-high' : ($repair->priority === 'Sedang' ? 'priority-medium' : 'priority-low') }}">{{ $repair->priority }}</span></dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-400 font-medium uppercase tracking-wide">Tipe</dt>
                    <dd class="mt-1.5 text-sm font-semibold text-slate-800">{{ $repair->type === 'corrective' ? 'Korektif' : 'Preventif' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-400 font-medium uppercase tracking-wide">Pelapor</dt>
                    <dd class="mt-1.5 text-sm font-semibold text-slate-800">{{ $repair->requester->name }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-400 font-medium uppercase tracking-wide">Est. Biaya</dt>
                    <dd class="mt-1.5 text-sm font-semibold text-slate-800">
                        {{ $repair->estimated_cost ? 'Rp '.number_format($repair->estimated_cost,0,',','.') : '—' }}
                    </dd>
                </div>
            </dl>

            <div class="mt-4">
                <p class="text-[11px] text-slate-400 font-medium uppercase tracking-wide mb-2">Deskripsi Masalah</p>
                <p class="text-sm text-slate-700 leading-relaxed">{{ $repair->description }}</p>
            </div>

            @if($repair->isRejected() && $repair->rejection_reason)
                <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <p class="text-xs font-bold text-red-700 mb-1">Alasan Penolakan</p>
                    <p class="text-sm text-red-600">{{ $repair->rejection_reason }}</p>
                </div>
            @endif

            @if($repair->requires_approval && $repair->isSubmitted())
                <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <div>
                        <p class="text-xs font-bold text-amber-700">Memerlukan Persetujuan Kepala Cabang</p>
                        <p class="text-xs text-amber-600 mt-0.5">Estimasi biaya melebihi batas kewenangan Admin (Rp {{ number_format(config('taspen.approval_threshold',5000000),0,',','.') }})</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Approval actions --}}
        @if($repair->isSubmitted())
            @can('approve', $repair)
            <div class="card p-5" x-data="{ showReject: false }">
                <p class="text-xs font-bold text-slate-600 uppercase tracking-wide mb-4">Tindakan</p>
                <div class="flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('repairs.approve', $repair) }}">
                        @csrf
                        <button type="submit" onclick="return confirm('Setujui dan proses permintaan ini?')" class="btn-success">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Setujui &amp; Proses
                        </button>
                    </form>
                    <button @click="showReject = !showReject" class="btn-danger">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tolak
                    </button>
                </div>
                <div x-show="showReject" x-cloak class="mt-4 pt-4 border-t border-slate-100">
                    <form method="POST" action="{{ route('repairs.reject', $repair) }}">
                        @csrf
                        <label class="form-label">Alasan Penolakan <span class="text-red-500">*</span></label>
                        <textarea name="rejection_reason" rows="3" required placeholder="Jelaskan alasan penolakan..."
                                  class="input resize-none @error('rejection_reason') border-red-400 @enderror"></textarea>
                        @error('rejection_reason')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        <div class="flex gap-3 mt-3">
                            <button type="submit" class="btn-danger">Konfirmasi Tolak</button>
                            <button type="button" @click="showReject=false" class="btn-secondary">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            @endcan
        @endif

        {{-- Service logs --}}
        @if($repair->logs->count() > 0)
        <div class="card overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 bg-[#F0F4FF]">
                <h3 class="text-sm font-bold text-[#003DA5]">Catatan Servis ({{ $repair->logs->count() }})</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($repair->logs as $log)
                    <div class="p-5">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ $log->vendor_name }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $log->service_date->format('d M Y') }} · dicatat oleh {{ $log->logger->name }}</p>
                            </div>
                            <p class="text-base font-bold text-emerald-700">Rp {{ number_format($log->actual_cost,0,',','.') }}</p>
                        </div>
                        @if($log->mechanic_notes)
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $log->mechanic_notes }}</p>
                        @endif
                        @if($log->odometer_after_service)
                            <p class="text-xs text-slate-400 mt-2">Odometer: {{ number_format($log->odometer_after_service) }} km</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
