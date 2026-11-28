<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Rekomendasi Pemilihan Jurusan SMK | SMPN 6 Cirebon</title>
    <meta name="description" content="Halaman login administrator Sistem Rekomendasi Pemilihan Jurusan SMK SMPN 6 Cirebon">
    <link rel="icon" type="image/png" href="/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: #1e1b4b;
            position: relative;
            overflow: hidden;
        }

        /* ── Background orbs ── */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-1 { width: 480px; height: 480px; background: #4338ca; opacity: .45; top: -160px; left: -160px; animation: drift 14s ease-in-out infinite; }
        .orb-2 { width: 360px; height: 360px; background: #7c3aed; opacity: .35; bottom: -120px; right: -120px; animation: drift 18s ease-in-out infinite reverse; }
        .orb-3 { width: 240px; height: 240px; background: #818cf8; opacity: .25; top: 45%; left: 55%; animation: drift 10s ease-in-out infinite 2s; }
        @keyframes drift {
            0%,100% { transform: translate(0,0); }
            50%      { transform: translate(28px,-36px); }
        }

        /* Grid texture */
        body::after {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.02) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
            z-index: 1;
        }

        /* ── Wrapper ── */
        .wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 460px;
            animation: slideUp .5s cubic-bezier(.22,.68,0,1.1) both;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(32px) scale(.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── Floating role pill ── */
        .role-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
            margin-bottom: 18px;
        }
        .role-pill span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.18);
            color: #e0e7ff;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .5px;
            padding: 7px 18px;
            border-radius: 100px;
            backdrop-filter: blur(8px);
        }
        .pill-dot {
            width: 7px; height: 7px;
            background: #a5b4fc;
            border-radius: 50%;
            box-shadow: 0 0 6px #a5b4fc;
            animation: blink 2.2s ease-in-out infinite;
        }
        @keyframes blink {
            0%,100% { opacity: .5; transform: scale(.8); }
            50%      { opacity: 1;  transform: scale(1.15); }
        }

        /* ── Card ── */
        .card {
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,.12);
            box-shadow: 0 28px 60px rgba(0,0,0,.35), 0 0 0 1px rgba(255,255,255,.05);
            overflow: hidden;
            background: #fff;
        }

        /* ── Card header ── */
        .card-head {
            background: linear-gradient(140deg, #1e1b4b 0%, #3730a3 55%, #4f46e5 100%);
            padding: 36px 32px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card-head::before {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            top: -60px; right: -60px;
        }
        .card-head::after {
            content: '';
            position: absolute;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
            bottom: -50px; left: -40px;
        }
        .logo-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px; height: 80px;
            background: rgba(255,255,255,.15);
            border-radius: 20px;
            margin-bottom: 16px;
            position: relative; z-index: 2;
            box-shadow: 0 8px 20px rgba(0,0,0,.2);
        }
        .logo-box img { width: 54px; height: 54px; object-fit: contain; }
        .logo-box i   { font-size: 2.2rem; color: #fff; }
        .head-school {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255,255,255,.65);
            position: relative; z-index: 2;
            margin-bottom: 10px;
        }
        .head-role-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            color: #fff;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 100px;
            position: relative; z-index: 2;
            margin-bottom: 12px;
        }
        .card-head h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.3px;
            position: relative; z-index: 2;
            margin-bottom: 6px;
        }
        .card-head .sub {
            font-size: .82rem;
            color: rgba(255,255,255,.72);
            position: relative; z-index: 2;
        }

        /* ── Card body ── */
        .card-body {
            padding: 36px 36px 32px;
        }

        .field + .field { margin-top: 20px; }

        label {
            display: block;
            font-size: .82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }
        label i { color: #4f46e5; margin-right: 4px; }

        .input-box { position: relative; }
        .input-box .form-control {
            padding: 11px 14px 11px 42px;
            border-radius: 13px;
            border: 1.5px solid #e5e7eb;
            font-family: 'Outfit', sans-serif;
            font-size: .92rem;
            color: #111827;
            transition: border-color .2s, box-shadow .2s;
            background: #fafafa;
        }
        .input-box .form-control::placeholder { color: #9ca3af; }
        .input-box .form-control:focus {
            outline: none;
            border-color: #4f46e5;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(79,70,229,.1);
        }
        .input-box .ic {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            pointer-events: none;
            transition: color .2s;
        }
        .input-box .form-control:focus ~ .ic { color: #4f46e5; }

        .input-box .eye-btn {
            position: absolute;
            right: 10px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: #9ca3af; cursor: pointer;
            padding: 4px 6px;
            border-radius: 8px;
            display: flex; align-items: center;
            transition: color .2s, background .2s;
        }
        .input-box .eye-btn:hover { color: #4f46e5; background: rgba(79,70,229,.07); }
        .input-box .has-eye { padding-right: 40px; }

        /* ── Submit button ── */
        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px;
            margin-top: 28px;
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 100%);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: .95rem;
            font-weight: 700;
            border: none;
            border-radius: 13px;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s, filter .2s;
            box-shadow: 0 4px 16px rgba(79,70,229,.3);
        }
        .btn-submit:hover  { transform: translateY(-2px); box-shadow: 0 8px 26px rgba(79,70,229,.42); filter: brightness(1.06); }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit .spinner-border { display: none; width: 1rem; height: 1rem; }
        .btn-submit.loading .btn-text    { display: none; }
        .btn-submit.loading .spinner-border { display: inline-block; }

        /* ── Footer ── */
        .card-foot {
            text-align: center;
            padding: 16px 32px 20px;
            font-size: .74rem;
            color: #9ca3af;
            border-top: 1px solid #f3f4f6;
        }

        /* ── Toast ── */
        #toast-container {
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            display: flex; flex-direction: column; gap: 10px;
            max-width: 360px; width: calc(100% - 40px);
            pointer-events: none;
        }
        .spk-toast {
            display: flex; align-items: flex-start; gap: 12px;
            background: #fff; border-radius: 14px; padding: 14px 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,.12);
            border-left: 4px solid #4f46e5;
            pointer-events: auto;
            animation: toastIn .35s cubic-bezier(.22,.68,0,1.2) both;
            position: relative; overflow: hidden;
        }
        .spk-toast.hiding { animation: toastOut .3s ease forwards; }
        .spk-toast.toast-success { border-left-color: #22c55e; }
        .spk-toast.toast-success::after { background: linear-gradient(90deg,#22c55e,#4ade80); }
        .spk-toast.toast-error   { border-left-color: #ef4444; }
        .spk-toast.toast-error::after   { background: linear-gradient(90deg,#ef4444,#f87171); }
        .spk-toast.toast-warning { border-left-color: #f59e0b; }
        .spk-toast.toast-warning::after { background: linear-gradient(90deg,#f59e0b,#fbbf24); }
        .spk-toast.toast-info    { border-left-color: #3b82f6; }
        .spk-toast.toast-info::after    { background: linear-gradient(90deg,#3b82f6,#60a5fa); }
        .spk-toast::after {
            content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 3px;
            transform-origin: left; animation: toastProgress 4s linear forwards;
        }
        .spk-toast-icon { font-size: 1.25rem; flex-shrink: 0; margin-top: 1px; }
        .toast-success .spk-toast-icon { color: #22c55e; }
        .toast-error   .spk-toast-icon { color: #ef4444; }
        .toast-warning .spk-toast-icon { color: #f59e0b; }
        .toast-info    .spk-toast-icon { color: #3b82f6; }
        .spk-toast-body { flex: 1; min-width: 0; }
        .spk-toast-title { font-weight: 700; font-size: .86rem; color: #0f172a; margin-bottom: 2px; }
        .spk-toast-msg   { font-size: .82rem; color: #475569; line-height: 1.4; }
        .spk-toast-close { background: none; border: none; color: #94a3b8; font-size: 1rem; cursor: pointer; padding: 0; transition: color .15s; }
        .spk-toast-close:hover { color: #1e293b; }
        @keyframes toastIn  { from { opacity: 0; transform: translateX(40px) scale(.95); } to { opacity: 1; transform: translateX(0) scale(1); } }
        @keyframes toastOut { from { opacity: 1; max-height: 120px; } to { opacity: 0; transform: translateX(40px); max-height: 0; padding: 0; margin: 0; } }
        @keyframes toastProgress { from { transform: scaleX(1); } to { transform: scaleX(0); } }

        /* ══════════════════ CENTERED ALERT SYSTEM ══════════════════ */
        .spk-alert-backdrop {
            position: fixed;
            inset: 0;
            z-index: 10000;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .spk-alert-backdrop.show {
            opacity: 1;
        }
        .spk-alert-card {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.15), 0 8px 16px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 420px;
            padding: 36px 30px;
            text-align: center;
            transform: scale(0.9) translateY(20px);
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease;
            opacity: 0;
        }
        .spk-alert-backdrop.show .spk-alert-card {
            transform: scale(1) translateY(0);
            opacity: 1;
        }
        .spk-alert-icon-wrapper {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            position: relative;
        }
        .spk-alert-icon-wrapper.success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.2);
            animation: iconPulseSuccess 2s infinite;
        }
        .spk-alert-icon-wrapper.error {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.2);
            animation: iconPulseError 2s infinite;
        }
        @keyframes iconPulseSuccess {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }
        @keyframes iconPulseError {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .spk-alert-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 12px;
        }
        .spk-alert-message {
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            color: #475569;
            line-height: 1.6;
            margin-bottom: 28px;
        }
        .btn-spk-alert {
            width: 100%;
            padding: 13px;
            border-radius: 16px;
            border: none;
            font-family: 'Outfit', sans-serif;
            font-size: 0.98rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-spk-alert.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
        }
        .btn-spk-alert.success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
        }
        .btn-spk-alert.error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
        }
        .btn-spk-alert.error:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        }
        .btn-spk-alert:active {
            transform: translateY(0);
        }

        @media(max-width:480px) {
            .card-head  { padding: 28px 22px 24px; }
            .card-body  { padding: 28px 22px 22px; }
        }
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div id="toast-container" role="alert" aria-live="polite"></div>

    <div class="wrapper">
        <div class="role-pill">
            <span><div class="pill-dot"></div><i class="bi bi-shield-lock-fill"></i> Portal Administrator</span>
        </div>

        <div class="card">
            {{-- Header --}}
            <div class="card-head">
                <div class="logo-box">
                    <img src="/img/logo.png" alt="Logo SMPN 6 Cirebon"
                         onerror="this.outerHTML='<i class=\'bi bi-shield-lock\'></i>'">
                </div>
                <div class="head-school">SMP Negeri 6 Kota Cirebon</div>
                <div class="head-role-tag"><i class="bi bi-shield-fill-check"></i> Administrator</div>
                <h1>Masuk sebagai Admin</h1>
                <p class="sub">Sistem Rekomendasi Pemilihan Jurusan SMK &mdash; Metode AHP &amp; SAW</p>
            </div>

            {{-- Body --}}
            <div class="card-body">
                <form action="{{ route('admin.proses.login') }}" method="POST" id="login-form" novalidate>
                    @csrf

                    <div class="field">
                        <label for="username"><i class="bi bi-person-badge-fill"></i>Username Admin</label>
                        <div class="input-box">
                            <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror"
                                   placeholder="Masukkan username admin"
                                   value="{{ old('username') }}" required autocomplete="username">
                            <i class="bi bi-person ic"></i>
                            @error('username')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="field">
                        <label for="password"><i class="bi bi-key-fill"></i>Password</label>
                        <div class="input-box">
                            <input type="password" name="password" id="password"
                                   class="form-control has-eye @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password"
                                   required autocomplete="current-password">
                            <i class="bi bi-lock ic"></i>
                            <button type="button" class="eye-btn" id="toggle-pass" aria-label="Tampilkan password">
                                <i class="bi bi-eye" id="eye-icon"></i>
                            </button>
                            @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="btn-submit">
                        <span class="btn-text"><i class="bi bi-shield-lock-fill me-1"></i>Masuk sebagai Admin</span>
                        <span class="spinner-border spinner-border-sm" role="status"></span>
                    </button>
                </form>
            </div>

            <div class="card-foot">&copy; {{ date('Y') }} Sistem Rekomendasi Pemilihan Jurusan SMK &mdash; SMPN 6 Kota Cirebon</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    (function () {
        window.showCenterAlert = function (message, type = 'success') {
            const backdrop = document.createElement('div');
            backdrop.className = 'spk-alert-backdrop';
            
            let title = 'Berhasil!';
            let btnText = 'Lanjutkan';
            let btnClass = 'success';
            let iconHtml = '<i class="bi bi-check-lg"></i>';
            
            if (type === 'success') {
                btnClass = 'success';
                iconHtml = '<i class="bi bi-check-lg"></i>';
                if (message.includes('masuk') || message.includes('Selamat')) {
                    title = 'Berhasil Masuk';
                    btnText = 'Lanjutkan';
                } else if (message.includes('keluar') || message.includes('jumpa')) {
                    title = 'Berhasil Keluar';
                    btnText = 'OK';
                }
            } else if (type === 'error') {
                btnClass = 'error';
                iconHtml = '<i class="bi bi-x-lg"></i>';
                if (message.toLowerCase().includes('salah') || message.toLowerCase().includes('gagal')) {
                    title = 'Login Gagal';
                    btnText = 'Coba Lagi';
                } else {
                    title = 'Gagal!';
                }
            } else if (type === 'warning') {
                btnClass = 'warning';
                iconHtml = '<i class="bi bi-exclamation-triangle"></i>';
                title = 'Perhatian!';
            } else {
                btnClass = 'info';
                iconHtml = '<i class="bi bi-info-lg"></i>';
                title = 'Informasi';
            }
            
            backdrop.innerHTML = `
                <div class="spk-alert-card">
                    <div class="spk-alert-icon-wrapper ${type}">
                        ${iconHtml}
                    </div>
                    <h3 class="spk-alert-title">${title}</h3>
                    <p class="spk-alert-message">${message}</p>
                    <button class="btn-spk-alert ${btnClass}">
                        ${btnText}
                    </button>
                </div>
            `;
            
            document.body.appendChild(backdrop);
            
            setTimeout(() => backdrop.classList.add('show'), 10);
            
            const closeAlert = () => {
                backdrop.classList.remove('show');
                backdrop.addEventListener('transitionend', () => {
                    backdrop.remove();
                }, { once: true });
            };
            
            backdrop.querySelector('.btn-spk-alert').addEventListener('click', closeAlert);
            backdrop.addEventListener('click', (e) => {
                if (e.target === backdrop) closeAlert();
            });
            
            const handleKeyDown = (e) => {
                if (e.key === 'Enter' || e.key === 'Escape') {
                    closeAlert();
                    document.removeEventListener('keydown', handleKeyDown);
                }
            };
            document.addEventListener('keydown', handleKeyDown);
        };

        window.showToast = function (message, type = 'info', duration = 5000) {
            window.showCenterAlert(message, type);
        };

        const flashes = [
            @if(session('success')) { msg: @json(session('success')), type: 'success' }, @endif
            @if(session('error'))   { msg: @json(session('error')),   type: 'error'   }, @endif
            @if(session('warning')) { msg: @json(session('warning')), type: 'warning' }, @endif
            @if(session('info'))    { msg: @json(session('info')),    type: 'info'    }, @endif
            @if($errors->any())
                @foreach($errors->all() as $err) { msg: @json($err), type: 'error' }, @endforeach
            @endif
        ];
        window.addEventListener('DOMContentLoaded', () => {
            flashes.forEach((f, i) => setTimeout(() => window.showToast(f.msg, f.type), i * 200));
        });

        @if(session('swal_title') || session('swal_error'))
        window.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'error',
                title: @json(session('swal_title', 'Akses Ditolak!')),
                text: @json(session('swal_error') ?? session('swal_text')),
                confirmButtonText: 'OK',
                confirmButtonColor: '#e11d48',
            });
        });
        @endif
    })();

    // Password toggle
    document.getElementById('toggle-pass')?.addEventListener('click', function () {
        const pass = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        pass.type = pass.type === 'password' ? 'text' : 'password';
        icon.className = pass.type === 'text' ? 'bi bi-eye-slash' : 'bi bi-eye';
    });

    // Loading state
    document.getElementById('login-form')?.addEventListener('submit', function () {
        const btn = document.getElementById('btn-submit');
        btn.classList.add('loading');
        btn.disabled = true;
    });
    </script>
</body>
</html>
