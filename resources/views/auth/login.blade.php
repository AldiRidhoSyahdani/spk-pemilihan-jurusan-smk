<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Rekomendasi Pemilihan Jurusan SMK | SMPN 6 Cirebon</title>
    <link rel="icon" type="image/png" href="/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 50%, #06b6d4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        /* Floating particles */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(255,255,255,0.06) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255,255,255,0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .login-card {
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 20px 50px rgba(0,0,0,0.18);
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            animation: cardIn 0.5s cubic-bezier(.22,.68,0,1.1) both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(30px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .login-header {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            padding: 32px 30px 28px;
            color: #fff;
            text-align: center;
        }
        .login-header .school-badge {
            background: rgba(255,255,255,0.18);
            color: #e0e7ff;
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }
        .login-header h3 {
            font-weight: 700; margin: 0; font-size: 1.5rem; letter-spacing: 0.3px;
        }
        .login-header p {
            margin: 6px 0 0; opacity: 0.85; font-size: 0.875rem;
        }

        .login-body { padding: 36px 32px 32px; }

        .form-label { font-weight: 600; color: #374151; font-size: 0.88rem; margin-bottom: 6px; }
        .form-control, .form-select {
            border-radius: 12px; padding: 11px 14px;
            border: 1.5px solid #e2e8f0; font-size: 0.95rem;
            transition: all 0.25s ease; font-family: 'Outfit', sans-serif;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79,70,229,0.13);
        }

        .btn-login {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            border: none; border-radius: 12px; padding: 13px;
            font-weight: 700; color: #fff; font-size: 1rem;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(79,70,229,0.3);
            font-family: 'Outfit', sans-serif;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(79,70,229,0.4);
            background: linear-gradient(135deg, #4338ca 0%, #2563eb 100%);
            color: #fff;
        }
        .btn-login:active { transform: translateY(0); }

        /* Loading state */
        .btn-login .spinner { display: none; }
        .btn-login.loading .btn-text { display: none; }
        .btn-login.loading .spinner { display: inline-block; }

        /* ══ TOAST NOTIFICATIONS ══ */
        #toast-container {
            position: fixed;
            top: 20px; right: 20px;
            z-index: 9999;
            display: flex; flex-direction: column; gap: 10px;
            max-width: 360px; width: calc(100% - 40px);
            pointer-events: none;
        }
        .spk-toast {
            display: flex; align-items: flex-start; gap: 12px;
            background: #fff; border-radius: 14px;
            padding: 14px 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            border-left: 4px solid #4f46e5;
            pointer-events: auto;
            animation: toastIn 0.35s cubic-bezier(.22,.68,0,1.2) both;
            position: relative; overflow: hidden;
        }
        .spk-toast.hiding { animation: toastOut 0.3s ease forwards; }
        .spk-toast.toast-success { border-left-color: #22c55e; }
        .spk-toast.toast-success::after { background: linear-gradient(90deg, #22c55e, #4ade80); }
        .spk-toast.toast-error   { border-left-color: #ef4444; }
        .spk-toast.toast-error::after   { background: linear-gradient(90deg, #ef4444, #f87171); }
        .spk-toast.toast-warning { border-left-color: #f59e0b; }
        .spk-toast.toast-warning::after { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
        .spk-toast.toast-info    { border-left-color: #3b82f6; }
        .spk-toast.toast-info::after    { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
        .spk-toast::after {
            content: ''; position: absolute;
            bottom: 0; left: 0; right: 0; height: 3px;
            transform-origin: left;
            animation: toastProgress 4s linear forwards;
        }
        .spk-toast-icon { font-size: 1.3rem; flex-shrink: 0; margin-top: 1px; }
        .toast-success .spk-toast-icon { color: #22c55e; }
        .toast-error   .spk-toast-icon { color: #ef4444; }
        .toast-warning .spk-toast-icon { color: #f59e0b; }
        .toast-info    .spk-toast-icon { color: #3b82f6; }
        .spk-toast-body { flex: 1; min-width: 0; }
        .spk-toast-title { font-weight: 700; font-size: 0.88rem; color: #0f172a; margin-bottom: 2px; }
        .spk-toast-msg   { font-size: 0.84rem; color: #475569; line-height: 1.4; }
        .spk-toast-close {
            background: none; border: none; color: #94a3b8;
            font-size: 1rem; cursor: pointer; padding: 0; line-height: 1;
        }
        .spk-toast-close:hover { color: #1e293b; }
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(40px) scale(0.95); }
            to   { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes toastOut {
            from { opacity: 1; transform: translateX(0); max-height: 120px; }
            to   { opacity: 0; transform: translateX(40px); max-height: 0; padding: 0; margin: 0; }
        }
        @keyframes toastProgress {
            from { transform: scaleX(1); }
            to   { transform: scaleX(0); }
        }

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
    </style>
</head>
<body>

{{-- Toast Container --}}
<div id="toast-container" role="alert" aria-live="polite"></div>

<div class="login-card">
    <div class="login-header">
        <img src="/img/logo.png" alt="Logo SMPN 6 Cirebon"
             style="height:72px;width:72px;object-fit:contain;border-radius:16px;margin-bottom:14px;box-shadow:0 4px 16px rgba(0,0,0,0.2);background:rgba(255,255,255,0.15);padding:6px;"
             onerror="this.style.display='none'">
        <span class="school-badge"><i class="bi bi-geo-alt-fill me-1"></i>SMP Negeri 6 Kota Cirebon</span>
        <h3>Sistem Rekomendasi Pemilihan Jurusan SMK</h3>
        <p>Rekomendasi Jurusan SMA/SMK menggunakan Metode AHP &amp; SAW</p>
    </div>

    <div class="login-body">
        <form action="{{ route('proses.login') }}" method="POST" id="login-form">
            @csrf

            <div class="mb-3">
                <label for="role" class="form-label">Akses Sebagai</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="" disabled selected>Pilih Aktor...</option>
                    <option value="admin">Administrator (Admin)</option>
                    <option value="guru">Guru (Wali Kelas / BK)</option>
                    <option value="siswa">Siswa</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control"
                       placeholder="Masukkan username" required autocomplete="username">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Masukkan password" required autocomplete="current-password"
                           style="border-radius: 12px 0 0 12px; border-right: none;">
                    <button class="btn btn-outline-secondary" type="button" id="toggle-pass"
                            style="border-radius: 0 12px 12px 0; border-left: none; border-color: #e2e8f0;">
                        <i class="bi bi-eye" id="eye-icon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100 mt-3" id="btn-submit">
                <span class="btn-text"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sistem</span>
                <span class="spinner">
                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                    Memproses...
                </span>
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// ── Toast System ──
(function() {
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

    window.showToast = function(message, type = 'info', duration = 5000) {
        window.showCenterAlert(message, type);
    };

    // Flash messages from Laravel
    const flashes = [
        @if(session('success'))  { msg: @json(session('success')),  type: 'success' }, @endif
        @if(session('error'))    { msg: @json(session('error')),    type: 'error'   }, @endif
        @if(session('warning'))  { msg: @json(session('warning')),  type: 'warning' }, @endif
        @if(session('info'))     { msg: @json(session('info')),     type: 'info'    }, @endif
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

// ── Password toggle ──
document.getElementById('toggle-pass')?.addEventListener('click', function() {
    const pass = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (pass.type === 'password') {
        pass.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        pass.type = 'password';
        icon.className = 'bi bi-eye';
    }
});

// ── Loading state on submit ──
document.getElementById('login-form')?.addEventListener('submit', function() {
    const btn = document.getElementById('btn-submit');
    btn.classList.add('loading');
    btn.disabled = true;
});
</script>
</body>
</html>