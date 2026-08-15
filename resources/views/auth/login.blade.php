<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIMAS TASPEN</title>
    <link rel="icon" href="/favicon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
<body class="h-full" style="display:flex;background:#F0F2F5;">

    {{-- Left panel — TASPEN blue #2574B0 --}}
    <div style="display:none;width:360px;background:linear-gradient(160deg,#16253A 0%,#2574B0 100%);flex-direction:column;align-items:center;justify-content:center;padding:48px 36px;position:relative;overflow:hidden;flex-shrink:0;"
         class="lg:flex lg:flex-col">
        {{-- Decorative circles --}}
        <div style="position:absolute;top:-60px;left:-60px;width:240px;height:240px;border-radius:50%;background:rgba(255,255,255,.04);"></div>
        <div style="position:absolute;bottom:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.04);"></div>
        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:400px;height:400px;border-radius:50%;background:rgba(255,255,255,.02);"></div>

        <div style="position:relative;z-index:10;text-align:center;display:flex;flex-direction:column;align-items:center;">
            {{-- TASPEN real logo on white bg --}}
            <div style="background:white;border-radius:12px;padding:14px 18px;margin-bottom:28px;box-shadow:0 8px 32px rgba(0,0,0,.2);">
                <img src="/taspen-logo.png" alt="TASPEN" style="height:52px;width:auto;">
            </div>

            <h1 style="font-size:26px;font-weight:800;color:white;letter-spacing:-0.3px;margin-bottom:4px;">SIMAS</h1>
            <p style="color:rgba(255,255,255,.75);font-size:12px;font-weight:500;line-height:1.6;">
                Sistem Informasi Manajemen<br>Aset dan Servis
            </p>

            <div style="margin-top:32px;padding-top:24px;border-top:1px solid rgba(255,255,255,.15);width:100%;text-align:center;">
                <p style="color:rgba(255,255,255,.5);font-size:11px;">PT TASPEN (Persero)</p>
                <p style="color:rgba(255,255,255,.8);font-size:12px;font-weight:600;margin-top:2px;">Kantor Cabang</p>
                <p style="color:rgba(232,160,32,.9);font-size:10px;margin-top:6px;font-weight:600;letter-spacing:0.3px;">ANDAL MELAYANI</p>
            </div>
        </div>
    </div>

    {{-- Right panel: login form --}}
    <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:24px;">
        <div style="width:100%;max-width:380px;">

            {{-- Mobile logo --}}
            <div style="text-align:center;margin-bottom:28px;" class="lg:hidden">
                <div style="background:white;border-radius:10px;padding:10px 14px;display:inline-block;box-shadow:0 2px 12px rgba(0,0,0,.08);margin-bottom:14px;">
                    <img src="/taspen-logo.png" alt="TASPEN" style="height:36px;width:auto;">
                </div>
                <h1 style="font-size:18px;font-weight:700;color:#16253A;">SIMAS TASPEN</h1>
            </div>

            {{-- Form card --}}
            <div style="background:white;border-radius:10px;box-shadow:0 4px 24px rgba(0,0,0,.08);overflow:hidden;">
                {{-- Card header --}}
                <div style="background:#2574B0;padding:16px 24px;">
                    <h2 style="font-size:15px;font-weight:700;color:white;">Masuk ke Sistem</h2>
                    <p style="font-size:11px;color:rgba(255,255,255,.7);margin-top:2px;">Masukkan kredensial Anda untuk melanjutkan</p>
                </div>

                <div style="padding:24px;">
                    {{-- Session status --}}
                    @if (session('status'))
                        <div style="margin-bottom:16px;padding:10px 12px;background:#f0fdf4;border-left:3px solid #16a34a;border-radius:0 6px 6px 0;font-size:12px;color:#166534;">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email --}}
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;">
                                Email / NIP
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   placeholder="contoh@taspen.co.id"
                                   style="width:100%;padding:10px 14px;border:1.5px solid {{ $errors->has('email') ? '#dc2626' : '#e2e8f0' }};border-radius:6px;font-size:13px;font-family:inherit;outline:none;transition:border 150ms;box-sizing:border-box;"
                                   onfocus="this.style.borderColor='#2574B0'" onblur="this.style.borderColor='{{ $errors->has('email') ? '#dc2626' : '#e2e8f0' }}'">
                            @error('email')
                                <p style="margin-top:4px;font-size:11px;color:#dc2626;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div style="margin-bottom:20px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                                <label style="font-size:12px;font-weight:600;color:#374151;">Kata Sandi</label>
                                @if(Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                       style="font-size:11px;color:#2574B0;text-decoration:none;font-weight:600;">Lupa kata sandi?</a>
                                @endif
                            </div>
                            <input type="password" name="password" required autocomplete="current-password"
                                   placeholder="••••••••"
                                   style="width:100%;padding:10px 14px;border:1.5px solid {{ $errors->has('password') ? '#dc2626' : '#e2e8f0' }};border-radius:6px;font-size:13px;font-family:inherit;outline:none;transition:border 150ms;box-sizing:border-box;"
                                   onfocus="this.style.borderColor='#2574B0'" onblur="this.style.borderColor='{{ $errors->has('password') ? '#dc2626' : '#e2e8f0' }}'">
                            @error('password')
                                <p style="margin-top:4px;font-size:11px;color:#dc2626;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Remember --}}
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:20px;">
                            <input type="checkbox" name="remember" id="remember"
                                   style="width:15px;height:15px;accent-color:#2574B0;cursor:pointer;">
                            <label for="remember" style="font-size:12px;color:#64748b;cursor:pointer;">Ingat saya</label>
                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                                style="width:100%;padding:11px;background:#2574B0;color:white;font-size:14px;font-weight:700;border:none;border-radius:6px;cursor:pointer;font-family:inherit;transition:background 150ms;letter-spacing:0.2px;"
                                onmouseenter="this.style.background='#1A5B8F'" onmouseleave="this.style.background='#2574B0'">
                            Masuk
                        </button>
                    </form>
                </div>
            </div>

            <p style="text-align:center;font-size:11px;color:#94a3b8;margin-top:16px;">
                © {{ date('Y') }} PT TASPEN (Persero) — SIMAS v1.0
            </p>
        </div>
    </div>

</body>
</html>
