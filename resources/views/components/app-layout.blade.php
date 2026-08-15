@props(['title' => null])
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title . ' — SIMAS TASPEN' : 'SIMAS TASPEN' }}</title>
    <meta name="description" content="Sistem Informasi Manajemen Aset dan Servis PT TASPEN (Persero)">
    <link rel="icon" href="/favicon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Phosphor Icons --}}
    <script src="https://unpkg.com/@phosphor-icons/web@2.1.1/src/index.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#F0F2F5]">

{{-- ══════════════════════════════════════════════════════
     SIDEBAR — dark navy #16253A, gold active #E8A020
     Matches tdes.taspen.co.id visual style
════════════════════════════════════════════════════════ --}}
<aside id="sidebar"
       x-data="sidebar()"
       @mouseenter="open()"
       @mouseleave="close()"
       :class="expanded ? 'expanded' : ''">

    {{-- Logo / Brand area --}}
    <div style="padding:10px 8px 10px; border-bottom:1px solid rgba(255,255,255,.08);">
        <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
            {{-- Real TASPEN logo (cropped to just the two-leaf symbol, white-balanced for dark bg) --}}
            <div style="width:34px;height:34px;flex-shrink:0;display:flex;align-items:center;justify-content:center;background:white;border-radius:6px;padding:3px;">
                <img src="/taspen-logo.png" alt="TASPEN" style="width:28px;height:auto;object-fit:contain;">
            </div>
            <div class="logo-text" style="min-width:0;">
                <p style="color:white;font-size:14px;font-weight:700;line-height:1.2;letter-spacing:0.3px;">SIMAS</p>
                <p style="color:#8ca9c9;font-size:10px;line-height:1.3;">PT TASPEN (Persero)</p>
            </div>
        </a>
    </div>

    {{-- Navigation --}}
    <nav style="flex:1;overflow-y:auto;padding:8px 0;">
        @php
            $navItems = [
                ['route' => 'dashboard',         'label' => 'Dashboard',          'pattern' => 'dashboard',    'icon' => 'ph-squares-four',      'roles' => ['admin','kepala_cabang','karyawan']],
                ['route' => 'assets.index',      'label' => 'Manajemen Aset',     'pattern' => 'assets*',      'icon' => 'ph-package',           'roles' => ['admin','kepala_cabang','karyawan']],
                ['route' => 'maintenance.index', 'label' => 'Jadwal Perawatan',   'pattern' => 'maintenance*', 'icon' => 'ph-calendar-check',    'roles' => ['admin','kepala_cabang']],
                ['route' => 'repairs.index',     'label' => 'Permintaan Servis',  'pattern' => 'repairs*',     'icon' => 'ph-wrench',            'roles' => ['admin','kepala_cabang','karyawan']],
            ];
        @endphp

        @foreach($navItems as $item)
            @if(in_array(auth()->user()->role, $item['roles']))
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   title="{{ $item['label'] }}"
                   class="nav-item {{ $active ? 'active' : '' }}">
                    <i class="ph {{ $item['icon'] }}" style="font-size:18px;min-width:20px;flex-shrink:0;"></i>
                    <span class="nav-label" style="font-size:13px;">{{ $item['label'] }}</span>
                    {{-- Pending badge for repairs --}}
                    @if($item['route'] === 'repairs.index')
                        @php $pending = \App\Models\RepairRequest::where('status','Diajukan')->where('requires_approval',true)->count(); @endphp
                        @if($pending > 0)
                            <span class="nav-label" style="margin-left:auto;background:#DC2626;color:white;font-size:10px;font-weight:700;border-radius:99px;min-width:18px;height:18px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;padding:0 4px;">{{ min($pending,9) }}</span>
                        @endif
                    @endif
                </a>
            @endif
        @endforeach
    </nav>

    {{-- Bottom: user + logout --}}
    <div style="border-top:1px solid rgba(255,255,255,.08);padding:6px 0;">
        <a href="{{ route('profile.edit') }}" title="{{ auth()->user()->name }}" class="nav-item">
            <div style="width:28px;height:28px;border-radius:50%;background:#E8A020;color:#16253A;font-weight:700;font-size:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;min-width:28px;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="logo-text" style="min-width:0;">
                <p style="color:white;font-size:12px;font-weight:600;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:130px;">{{ auth()->user()->name }}</p>
                <p style="color:#8ca9c9;font-size:10px;">{{ auth()->user()->role === 'kepala_cabang' ? 'Kepala Cabang' : (auth()->user()->role === 'admin' ? 'Admin / Humas' : 'Karyawan') }}</p>
            </div>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Keluar" class="nav-item" style="width:100%;border:none;background:none;cursor:pointer;text-align:left;">
                <i class="ph ph-sign-out" style="font-size:18px;min-width:20px;flex-shrink:0;"></i>
                <span class="nav-label" style="font-size:13px;">Keluar</span>
            </button>
        </form>
    </div>
</aside>

{{-- ══════════════════════════════════════════════════════
     MAIN CONTENT
════════════════════════════════════════════════════════ --}}
<div id="main-content" class="main-content flex flex-col min-h-screen">

    {{-- ── Top header bar — TASPEN Blue ── --}}
    <header class="top-header">
        {{-- Breadcrumb --}}
        <div class="breadcrumb">
            <i class="ph ph-house" style="font-size:14px;color:rgba(255,255,255,.7);"></i>
            <span class="sep">/</span>
            <span>PT TASPEN (Persero)</span>
            <span class="sep">/</span>
            <span class="current">{{ $title ?? 'Dashboard' }}</span>
        </div>

        {{-- Right side controls --}}
        <div style="display:flex;align-items:center;gap:6px;">

            {{-- Notification bell --}}
            <div style="position:relative;" x-data="{ open: false }">
                <button @click="open = !open"
                        style="width:34px;height:34px;border-radius:6px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.8);background:rgba(255,255,255,.12);border:none;cursor:pointer;transition:background 150ms;"
                        onmouseenter="this.style.background='rgba(255,255,255,.22)'"
                        onmouseleave="this.style.background='rgba(255,255,255,.12)'">
                    <i class="ph ph-bell" style="font-size:17px;"></i>
                    @php $unread = auth()->user()->unreadNotifications->count(); @endphp
                    @if($unread > 0)
                        <span style="position:absolute;top:5px;right:5px;width:8px;height:8px;background:#F59E0B;border-radius:50%;border:1.5px solid #2574B0;"></span>
                    @endif
                </button>
                <div x-show="open" @click.outside="open=false" x-cloak
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     style="position:absolute;right:0;top:calc(100% + 6px);width:300px;background:white;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.15);border:1px solid #e2e8f0;overflow:hidden;z-index:60;">
                    <div style="padding:10px 14px;background:#2574B0;display:flex;align-items:center;justify-content:space-between;">
                        <span style="color:white;font-size:12px;font-weight:700;">Notifikasi</span>
                        @if($unread > 0)<span style="color:rgba(255,255,255,.7);font-size:11px;">{{ $unread }} belum dibaca</span>@endif
                    </div>
                    <div style="max-height:260px;overflow-y:auto;">
                        @forelse(auth()->user()->notifications->take(6) as $notif)
                            <div style="padding:10px 14px;border-bottom:1px solid #f1f5f9;{{ $notif->read_at ? 'opacity:.6;' : '' }}">
                                <p style="font-size:12px;font-weight:600;color:#1e293b;">{{ $notif->data['message'] ?? 'Notifikasi baru' }}</p>
                                <p style="font-size:11px;color:#94a3b8;margin-top:2px;">{{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <div style="padding:24px;text-align:center;font-size:12px;color:#94a3b8;">Tidak ada notifikasi</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- User dropdown --}}
            <div style="position:relative;" x-data="{ open: false }">
                <button @click="open = !open"
                        style="display:flex;align-items:center;gap:8px;padding:4px 10px 4px 6px;background:rgba(255,255,255,.12);border:none;border-radius:6px;cursor:pointer;transition:background 150ms;"
                        onmouseenter="this.style.background='rgba(255,255,255,.22)'"
                        onmouseleave="this.style.background='rgba(255,255,255,.12)'">
                    <div style="width:26px;height:26px;border-radius:50%;background:#E8A020;color:#16253A;font-weight:700;font-size:11px;display:flex;align-items:center;justify-content:center;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span style="color:white;font-size:12px;font-weight:600;max-width:120px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</span>
                    <i class="ph ph-caret-down" style="font-size:11px;color:rgba(255,255,255,.6);"></i>
                </button>
                <div x-show="open" @click.outside="open=false" x-cloak
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     style="position:absolute;right:0;top:calc(100% + 6px);width:210px;background:white;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.15);border:1px solid #e2e8f0;overflow:hidden;z-index:60;">
                    <div style="padding:12px 14px;border-bottom:1px solid #f1f5f9;">
                        <p style="font-size:13px;font-weight:700;color:#1e293b;">{{ auth()->user()->name }}</p>
                        @if(auth()->user()->jabatan)
                            <p style="font-size:11px;color:#64748b;margin-top:2px;">{{ auth()->user()->jabatan }}</p>
                        @endif
                        @if(auth()->user()->nip)
                            <p style="font-size:10px;color:#94a3b8;margin-top:1px;font-family:monospace;">NIP {{ auth()->user()->nip }}</p>
                        @endif
                    </div>
                    <a href="{{ route('profile.edit') }}" style="display:flex;align-items:center;gap:8px;padding:10px 14px;font-size:13px;color:#374151;text-decoration:none;transition:background 150ms;"
                       onmouseenter="this.style.background='#f8fafc'" onmouseleave="this.style.background='transparent'">
                        <i class="ph ph-user-circle" style="font-size:16px;color:#94a3b8;"></i> Profil Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 14px;font-size:13px;color:#dc2626;background:none;border:none;cursor:pointer;transition:background 150ms;text-align:left;"
                                onmouseenter="this.style.background='#fef2f2'" onmouseleave="this.style.background='transparent'">
                            <i class="ph ph-sign-out" style="font-size:16px;"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- Flash messages --}}
    @if(session('success') || session('error'))
        <div style="padding:12px 20px 0;">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show"
                     style="display:flex;align-items:center;gap:10px;padding:11px 14px;background:#f0fdf4;border-left:4px solid #16a34a;border-radius:0 6px 6px 0;margin-bottom:10px;">
                    <i class="ph ph-check-circle" style="font-size:18px;color:#16a34a;flex-shrink:0;"></i>
                    <span style="font-size:13px;font-weight:600;color:#166534;flex:1;">{{ session('success') }}</span>
                    <button @click="show=false" style="background:none;border:none;cursor:pointer;color:#16a34a;font-size:18px;line-height:1;">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show"
                     style="display:flex;align-items:center;gap:10px;padding:11px 14px;background:#fef2f2;border-left:4px solid #dc2626;border-radius:0 6px 6px 0;margin-bottom:10px;">
                    <i class="ph ph-x-circle" style="font-size:18px;color:#dc2626;flex-shrink:0;"></i>
                    <span style="font-size:13px;font-weight:600;color:#991b1b;flex:1;">{{ session('error') }}</span>
                    <button @click="show=false" style="background:none;border:none;cursor:pointer;color:#dc2626;font-size:18px;line-height:1;">&times;</button>
                </div>
            @endif
        </div>
    @endif

    {{-- Page content --}}
    <main style="flex:1;padding:16px 20px 32px;">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer style="background:white;border-top:1px solid #e2e8f0;padding:10px 20px;display:flex;align-items:center;justify-content:space-between;">
        <p style="font-size:11px;color:#94a3b8;">© {{ date('Y') }} PT TASPEN (Persero) — Sistem Informasi Manajemen Aset dan Servis (SIMAS)</p>
        <div style="display:flex;align-items:center;gap:6px;">
            <img src="/taspen-logo.png" alt="TASPEN" style="height:18px;width:auto;object-fit:contain;opacity:.7;">
        </div>
    </footer>
</div>

<script>
    function sidebar() {
        return {
            expanded: false,
            open() {
                this.expanded = true;
                document.getElementById('sidebar').classList.add('expanded');
            },
            close() {
                this.expanded = false;
                document.getElementById('sidebar').classList.remove('expanded');
            },
            init() {}
        }
    }
</script>

@stack('scripts')
</body>
</html>
