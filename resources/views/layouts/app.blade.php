<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rekomendasi Pemilihan Jurusan SMK - SMP Negeri 6 Kota Cirebon</title>
    <link rel="icon" type="image/png" href="/img/logo.png">
    <meta name="description" content="Sistem Rekomendasi Pemilihan Jurusan SMK menggunakan Metode AHP dan SAW - SMP Negeri 6 Kota Cirebon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        /* ══════════════════ BASE ══════════════════ */
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            margin: 0;
            /* Space for fixed navbar (top) and fixed footer (bottom) */
            padding-top: 60px;
            padding-bottom: 52px;
        }

        /* ══════════════════ NAVBAR ══════════════════ */
        #main-navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1050;
            height: 60px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            box-shadow: 0 2px 12px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            padding: 0 18px;
        }
        .nav-brand-text { font-weight: 700; font-size: 1rem; color: #fff; letter-spacing: 0.3px; }
        .nav-school-text { font-size: 0.82rem; color: rgba(255,255,255,0.5); margin-left: 8px; }
        .nav-user-pill {
            font-size: 0.85rem; color: #c7d2fe;
        }
        .nav-user-pill strong { color: #a5b4fc; }
        #sidebar-toggle {
            display: none;
            background: none; border: none; color: #fff;
            font-size: 1.5rem; line-height: 1; cursor: pointer; padding: 0 6px;
        }
        @media (max-width: 767.98px) { #sidebar-toggle { display: inline-block; } }

        /* ══════════════════ SIDEBAR ══════════════════ */
        #sidebar {
            position: fixed;
            top: 60px; left: 0; bottom: 52px; /* leave space for footer */
            width: 250px;
            background: #fff;
            border-right: 1px solid #e2e8f0;
            overflow-y: auto; overflow-x: hidden;
            padding: 16px 10px 16px;
            z-index: 1040;
            transition: transform 0.3s cubic-bezier(.4,0,.2,1);
            scrollbar-width: thin;
            scrollbar-color: #c7d2fe transparent;
        }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 4px; }
        #sidebar-backdrop {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.45); z-index: 1035;
        }
        @media (max-width: 767.98px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #sidebar-backdrop.open { display: block; }
        }

        .sidebar-link {
            display: flex; align-items: center;
            padding: 10px 14px;
            color: #475569; text-decoration: none;
            border-radius: 10px;
            font-weight: 500; font-size: 0.88rem;
            margin-bottom: 3px;
            transition: background 0.18s, color 0.18s, transform 0.18s;
            white-space: nowrap;
        }
        .sidebar-link:hover { background: #f1f5f9; color: #4f46e5; transform: translateX(3px); }
        .sidebar-link.active {
            background: linear-gradient(135deg, #e0e7ff, #ede9fe);
            color: #4f46e5; font-weight: 600;
            box-shadow: 0 2px 6px rgba(79,70,229,.1);
        }
        .sidebar-link i { margin-right: 10px; font-size: 1rem; width: 20px; text-align: center; flex-shrink: 0; }

        /* ══════════════════ MAIN CONTENT ══════════════════ */
        #main-content {
            margin-left: 250px;
            min-height: calc(100vh - 60px - 52px);
            transition: margin-left 0.3s ease;
        }
        @media (max-width: 767.98px) { #main-content { margin-left: 0; } }
        .content-area { padding: 26px 26px 18px; }
        @media (max-width: 575.98px) { .content-area { padding: 16px 14px; } }

        /* ══════════════════ FOOTER (FIXED) ══════════════════ */
        #main-footer {
            position: fixed;
            bottom: 0;
            left: 250px; right: 0;
            height: 52px;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
            font-size: 0.8rem;
            color: #64748b;
            z-index: 1030;
            transition: left 0.3s ease;
        }
        @media (max-width: 767.98px) { #main-footer { left: 0; } }
        .footer-brand {
            font-weight: 700;
            background: linear-gradient(135deg, #4f46e5, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .footer-right { white-space: nowrap; }

        /* ══════════════════ CARDS & BUTTONS ══════════════════ */
        .card {
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
            background: #fff;
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            padding: 18px 22px;
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
        }
        .card-body { padding: 22px; }
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            border: none;
            box-shadow: 0 4px 10px rgba(79,70,229,.2);
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca 0%, #2563eb 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 12px rgba(79,70,229,.3);
        }
        .table th { font-weight: 600; background: #f8fafc; color: #475569; border-top: none; }
        .badge-role { padding: 5px 12px; border-radius: 50px; font-weight: 600; font-size: .75rem; }
        .badge-role-admin { background: #fee2e2; color: #ef4444; }
        .badge-role-guru  { background: #dcfce7; color: #22c55e; }
        .badge-role-siswa { background: #e0e7ff; color: #6366f1; }

        /* ══════════════════ TOAST NOTIFICATIONS ══════════════════ */
        #toast-container {
            position: fixed;
            top: 74px; /* below navbar */
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 360px;
            width: calc(100% - 40px);
            pointer-events: none;
        }
        .spk-toast {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #fff;
            border-radius: 14px;
            padding: 14px 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12), 0 2px 8px rgba(0,0,0,0.06);
            border-left: 4px solid #4f46e5;
            pointer-events: auto;
            animation: toastIn 0.35s cubic-bezier(.22,.68,0,1.2) both;
            position: relative;
            overflow: hidden;
        }
        .spk-toast.hiding {
            animation: toastOut 0.3s ease forwards;
        }
        .spk-toast::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            background: inherit;
            border-left: none;
            transform-origin: left;
            animation: toastProgress 4s linear forwards;
        }
        .spk-toast.toast-success { border-left-color: #22c55e; }
        .spk-toast.toast-success::after { background: linear-gradient(90deg, #22c55e, #4ade80); }
        .spk-toast.toast-error   { border-left-color: #ef4444; }
        .spk-toast.toast-error::after   { background: linear-gradient(90deg, #ef4444, #f87171); }
        .spk-toast.toast-warning { border-left-color: #f59e0b; }
        .spk-toast.toast-warning::after { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
        .spk-toast.toast-info    { border-left-color: #3b82f6; }
        .spk-toast.toast-info::after    { background: linear-gradient(90deg, #3b82f6, #60a5fa); }

        .spk-toast-icon {
            font-size: 1.35rem;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .toast-success .spk-toast-icon { color: #22c55e; }
        .toast-error   .spk-toast-icon { color: #ef4444; }
        .toast-warning .spk-toast-icon { color: #f59e0b; }
        .toast-info    .spk-toast-icon { color: #3b82f6; }

        .spk-toast-body { flex: 1; min-width: 0; }
        .spk-toast-title { font-weight: 700; font-size: 0.88rem; color: #0f172a; margin-bottom: 2px; }
        .spk-toast-msg   { font-size: 0.84rem; color: #475569; line-height: 1.4; word-break: break-word; }
        .spk-toast-close {
            background: none; border: none; color: #94a3b8;
            font-size: 1rem; cursor: pointer; padding: 0;
            line-height: 1; flex-shrink: 0;
            transition: color 0.15s;
        }
        .spk-toast-close:hover { color: #1e293b; }

        @keyframes toastIn {
            from { opacity: 0; transform: translateX(40px) scale(0.95); }
            to   { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes toastOut {
            from { opacity: 1; transform: translateX(0); max-height: 120px; margin-bottom: 0; }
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

        /* ══════════════════ SWEETALERT2 CUSTOM ══════════════════ */
        .swal-spk-popup {
            font-family: 'Outfit', sans-serif !important;
            border-radius: 20px !important;
            padding: 28px !important;
        }
        .swal2-title { font-weight: 700 !important; color: #0f172a !important; font-size: 1.2rem !important; }
        .swal2-html-container { color: #475569 !important; font-size: 0.9rem !important; }
        .swal-spk-confirm {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
            color: #fff !important;
            border: none !important;
            border-radius: 10px !important;
            padding: 10px 22px !important;
            font-weight: 600 !important;
            font-family: 'Outfit', sans-serif !important;
            font-size: 0.88rem !important;
            transition: all 0.2s ease !important;
            cursor: pointer !important;
        }
        .swal-spk-confirm:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(239,68,68,.35) !important; }
        .swal-spk-confirm.swal-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;
        }
        .swal-spk-confirm.swal-primary:hover { box-shadow: 0 4px 12px rgba(79,70,229,.35) !important; }
        .swal-spk-cancel {
            background: #f1f5f9 !important;
            color: #475569 !important;
            border: none !important;
            border-radius: 10px !important;
            padding: 10px 22px !important;
            font-weight: 600 !important;
            font-family: 'Outfit', sans-serif !important;
            font-size: 0.88rem !important;
            cursor: pointer !important;
        }
        .swal-spk-cancel:hover { background: #e2e8f0 !important; }
    </style>
</head>
<body>

{{-- ══ TOAST CONTAINER ══ --}}
<div id="toast-container" role="alert" aria-live="polite"></div>

{{-- ══ FIXED NAVBAR ══ --}}
<header id="main-navbar">
    <button id="sidebar-toggle" aria-label="Buka sidebar"><i class="bi bi-list"></i></button>

    <a href="#" class="text-decoration-none d-flex align-items-center me-auto ms-2">
        <img src="{{ asset('img/logo.png') }}" alt="Logo SMPN 6 Cirebon"
             style="height:38px;width:38px;object-fit:contain;border-radius:8px;margin-right:10px;"
             onerror="this.style.display='none'">
        <span class="nav-brand-text">REKOMENDASI JURUSAN SMK</span>
        <span class="nav-school-text d-none d-sm-inline">| SMPN 6 Cirebon</span>
    </a>

    @if(session()->has('role'))
    <div class="d-flex align-items-center gap-2 gap-md-3">
        <span class="nav-user-pill d-none d-md-inline">
            Halo, <strong>{{ session('nama') }}</strong>
            <span class="badge ms-1 {{ session('role') === 'admin' ? 'bg-danger' : (session('role') === 'guru' ? 'bg-success' : 'bg-info text-dark') }}">
                {{ strtoupper(session('role')) }}
            </span>
        </span>
        <a href="#" id="btn-logout"
           class="btn btn-sm btn-outline-light rounded-pill px-3 d-flex align-items-center gap-1"
           data-logout-url="{{ route('logout') }}">
            <i class="bi bi-box-arrow-right"></i>
            <span class="d-none d-sm-inline">Logout</span>
        </a>
    </div>
    @endif
</header>

{{-- ══ SIDEBAR BACKDROP (mobile) ══ --}}
<div id="sidebar-backdrop"></div>

{{-- ══ FIXED SIDEBAR ══ --}}
<nav id="sidebar">
    @include('layouts.sidebar')
</nav>

{{-- ══ MAIN CONTENT ══ --}}
<main id="main-content">
    <div class="content-area">
        @yield('content')
    </div>
</main>

{{-- ══ FIXED FOOTER ══ --}}
<footer id="main-footer">
    <div class="d-flex align-items-center gap-1">
        <span class="footer-brand">REKOMENDASI JURUSAN SMK</span>
        <span class="d-none d-sm-inline">— SMP Negeri 6 Kota Cirebon</span>
    </div>
    <div class="footer-right d-flex align-items-center gap-2">
        <span class="d-none d-md-inline">Metode <strong>AHP</strong> &amp; <strong>SAW</strong></span>
        <span class="text-muted d-none d-md-inline">·</span>
        <span>&copy; {{ date('Y') }} All Rights Reserved</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// ══════════════════════════════════════════════════════
//  GLOBAL TOAST NOTIFICATION SYSTEM
// ══════════════════════════════════════════════════════
(function() {
    const container = document.getElementById('toast-container');
    const ICONS = {
        success: 'bi-check-circle-fill',
        error:   'bi-x-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
        info:    'bi-info-circle-fill',
    };
    const TITLES = {
        success: 'Berhasil!',
        error:   'Gagal!',
        warning: 'Perhatian!',
        info:    'Informasi',
    };

    window.showCenterAlert = function(message, type = 'success') {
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
        
        // Trigger show class for transition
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

    window.showToast = function(message, type = 'info', duration = 3000) {
        // Intercept login/logout/login failure messages to show centered alert
        const isLoginSuccess = message.includes('berhasil masuk') || message.includes('Selamat datang');
        const isLogoutSuccess = message.includes('berhasil keluar') || message.includes('Sampai jumpa');
        const isLoginError = message.toLowerCase().includes('salah') || message.toLowerCase().includes('gagal');

        if (isLoginSuccess || isLogoutSuccess || isLoginError) {
            window.showCenterAlert(message, type);
            return;
        }

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: duration,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        Toast.fire({
            icon: type,
            title: message
        });
    };

    // ── Fire toasts from Laravel session flash messages ──
    const flashMessages = [
        @if(session('success'))
        { msg: @json(session('success')), type: 'success' },
        @endif
        @if(session('error'))
        { msg: @json(session('error')), type: 'error' },
        @endif
        @if(session('warning'))
        { msg: @json(session('warning')), type: 'warning' },
        @endif
        @if(session('info'))
        { msg: @json(session('info')), type: 'info' },
        @endif
        @if($errors->any())
        @foreach($errors->all() as $err)
        { msg: @json($err), type: 'error' },
        @endforeach
        @endif
    ];

    // Show after page is fully loaded for smooth UX
    window.addEventListener('DOMContentLoaded', () => {
        flashMessages.forEach((f, i) => {
            setTimeout(() => window.showToast(f.msg, f.type), i * 200);
        });
    });

    @if(session('swal_title') || session('swal_error'))
    window.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
            icon: 'error',
            title: @json(session('swal_title', 'Akses Ditolak!')),
            text: @json(session('swal_error') ?? session('swal_text')),
            confirmButtonText: '<i class="bi bi-check-lg me-1"></i> OK',
            buttonsStyling: false,
            customClass: {
                popup: 'swal-spk-popup',
                confirmButton: 'swal-spk-confirm',
            },
            backdrop: 'rgba(30,27,75,0.45)',
        });
    });
    @endif

})();

// ══════════════════════════════════════════════════════
//  SWEETALERT2 — KONFIRMASI GLOBAL
// ══════════════════════════════════════════════════════
(function () {
    // Konfigurasi SweetAlert2 default yang konsisten
    const SPK_CONFIRM = {
        customClass: {
            popup:         'swal-spk-popup',
            confirmButton: 'swal-spk-confirm',
            cancelButton:  'swal-spk-cancel',
        },
        buttonsStyling: false,
        reverseButtons: true,
        showCancelButton: true,
        cancelButtonText: '<i class="bi bi-x-lg me-1"></i> Batal',
        allowOutsideClick: true,
        backdrop: 'rgba(30,27,75,0.45)',
        showClass:  { popup: 'animate__animated animate__fadeInDown animate__faster' },
        hideClass:  { popup: 'animate__animated animate__fadeOutUp animate__faster' },
    };

    // ── Logout confirm ──
    const btnLogout = document.getElementById('btn-logout');
    if (btnLogout) {
        btnLogout.addEventListener('click', function (e) {
            e.preventDefault();
            const url = this.dataset.logoutUrl;
            Swal.fire({
                ...SPK_CONFIRM,
                title: 'Keluar dari Aplikasi?',
                text:  'Sesi Anda akan diakhiri.',
                icon:  'question',
                confirmButtonText: '<i class="bi bi-box-arrow-right me-1"></i> Ya, Keluar',
                iconColor: '#4f46e5',
            }).then(result => {
                if (result.isConfirmed) window.location.href = url;
            });
        });
    }

    // ── Hapus data confirm (dipakai oleh semua form hapus via data-confirm) ──
    // Cara pakai di blade: tambahkan class="btn-confirm-delete"
    //   dan data-confirm="Pesan konfirmasi" pada tombol submit form
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-confirm]');
        if (!btn) return;
        e.preventDefault();

        const msg   = btn.dataset.confirm   || 'Apakah Anda yakin?';
        const title = btn.dataset.title     || 'Konfirmasi Tindakan';
        const icon  = btn.dataset.icon      || 'warning';
        const confirmText = btn.dataset.confirmText || '<i class="bi bi-check-lg me-1"></i> Ya, Lanjutkan';
        const form  = btn.closest('form')   || document.getElementById(btn.dataset.formId);

        Swal.fire({
            ...SPK_CONFIRM,
            title,
            text: msg,
            icon,
            confirmButtonText: confirmText,
        }).then(result => {
            if (result.isConfirmed && form) form.submit();
        });
    });
})();

// ══════════════════════════════════════════════════════
//  SIDEBAR TOGGLE (MOBILE)
// ══════════════════════════════════════════════════════
(function() {
    const toggle   = document.getElementById('sidebar-toggle');
    const sidebar  = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');

    function open()  { sidebar.classList.add('open');  backdrop.classList.add('open'); }
    function close() { sidebar.classList.remove('open'); backdrop.classList.remove('open'); }

    toggle?.addEventListener('click', () => sidebar.classList.contains('open') ? close() : open());
    backdrop?.addEventListener('click', close);

    document.querySelectorAll('#sidebar .sidebar-link').forEach(link => {
        link.addEventListener('click', () => { if (window.innerWidth < 768) close(); });
    });
})();
</script>

</body>
</html>