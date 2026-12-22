<?php
require_once '../config.php';

if (isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit;
}

$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ParkEase Hotel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        @keyframes kenBurnsZoom {
            from {
                transform: scale(1.08);
            }
            to {
                transform: scale(1);
            }
        }
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(28px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0f172a;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 24px;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: -1;
            background-color: #0f172a;
            background-image:
                linear-gradient(135deg, rgba(15, 23, 42, 0.84) 0%, rgba(15, 23, 42, 0.65) 100%),
                url('../assets/img/bg-parkir.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            animation: kenBurnsZoom 1.4s ease-out both;
            will-change: transform;
        }
        .login-wrapper {
            width: 100%;
            max-width: 1120px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 56px;
        }

        /* Sisi Kiri: Hero Branding */
        .hero-brand {
            flex: 1.1;
            max-width: 540px;
            animation: fadeSlideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .brand-top {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }
        .brand-badge-icon {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background-color: #d97706;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            box-shadow: 0 10px 24px rgba(217, 119, 6, 0.35);
            flex-shrink: 0;
        }
        .brand-kicker {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2.2px;
            text-transform: uppercase;
            color: #f59e0b;
        }
        .hero-brand h1 {
            font-size: 46px;
            font-weight: 800;
            line-height: 1.14;
            letter-spacing: -0.7px;
            color: #ffffff;
            margin-bottom: 18px;
            text-shadow: 0 2px 16px rgba(15, 23, 42, 0.45);
        }
        .hero-brand p {
            font-size: 16px;
            line-height: 1.65;
            color: #cbd5e1;
            max-width: 440px;
        }

        /* Sisi Kanan: Card Form Navy Glassmorphism */
        .glass-card {
            flex: 0.9;
            width: 100%;
            max-width: 430px;
            background: rgba(15, 23, 42, 0.82);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(217, 119, 6, 0.35);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.65);
            animation: cardEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both;
        }
        .card-header {
            margin-bottom: 30px;
            animation: fadeSlideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.25s both;
        }
        .card-header h2 {
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
        }
        .card-header p {
            font-size: 13px;
            color: #94a3b8;
            letter-spacing: 0.3px;
        }

        /* Alert Notifikasi */
        .alert {
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 22px;
            border: 1px solid;
        }
        .alert-danger {
            background-color: rgba(220, 38, 38, 0.18);
            color: #fecaca;
            border-color: rgba(248, 113, 113, 0.45);
        }
        .alert-warning {
            background-color: rgba(217, 119, 6, 0.2);
            color: #fde68a;
            border-color: rgba(245, 158, 11, 0.45);
        }
        .alert-success {
            background-color: rgba(22, 163, 74, 0.2);
            color: #bbf7d0;
            border-color: rgba(74, 222, 128, 0.45);
        }

        /* Input Minimalis Bottom-Border Only + Floating Label & Expanding Gold Underline */
        .form-group {
            margin-bottom: 24px;
            padding-top: 16px;
        }
        .form-group:nth-of-type(1) {
            animation: fadeSlideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.32s both;
        }
        .form-group:nth-of-type(2) {
            animation: fadeSlideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.38s both;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrap::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 2px;
            background-color: #d97706;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.15s ease, background-color 0.15s ease;
            pointer-events: none;
        }
        .input-wrap:focus-within::after {
            transform: scaleX(1);
        }
        .input-wrap.is-typing::after {
            background-color: #fbbf24;
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.75), 0 2px 14px rgba(217, 119, 6, 0.5);
        }
        .input-icon {
            position: absolute;
            left: 2px;
            width: 17px;
            height: 17px;
            color: #94a3b8;
            pointer-events: none;
            transition: color 0.18s ease;
        }
        .input-wrap:focus-within .input-icon {
            color: #d97706;
        }
        .input-wrap.is-typing .input-icon {
            color: #fbbf24;
        }
        .form-group label {
            position: absolute;
            left: 28px;
            top: 50%;
            transform: translateY(-50%);
            transform-origin: left center;
            font-size: 14px;
            font-weight: 500;
            color: #94a3b8;
            pointer-events: none;
            transition: top 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                        left 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                        color 0.25s ease,
                        letter-spacing 0.25s ease;
        }
        .input-wrap:focus-within label,
        .form-group.has-value label,
        .form-control:valid ~ label {
            top: -12px;
            left: 0;
            transform: translateY(0) scale(0.82);
            color: #f59e0b;
            font-weight: 600;
            letter-spacing: 0.9px;
            text-transform: uppercase;
        }
        .form-control {
            width: 100%;
            padding: 10px 38px 10px 28px;
            font-size: 15px;
            color: #ffffff;
            background: transparent;
            border: none;
            border-bottom: 1.5px solid rgba(255, 255, 255, 0.25);
            border-radius: 0;
            transition: border-color 0.25s ease;
        }
        .form-control::placeholder {
            color: transparent;
        }
        .form-control:focus {
            outline: none;
        }
        .toggle-password {
            position: absolute;
            right: 2px;
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }
        .toggle-password:hover {
            color: #f59e0b;
        }

        /* Tombol Submit Pill Gold */
        .btn-submit {
            width: 100%;
            padding: 14px 20px;
            margin-top: 8px;
            background-color: #d97706;
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.4px;
            border: none;
            border-radius: 999px;
            cursor: pointer;
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            animation: fadeSlideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.45s both;
        }
        .btn-submit:hover {
            background-color: #b45309;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(217, 119, 6, 0.45);
        }
        .btn-submit:active {
            transform: translateY(0);
        }

        /* Quick-fill Demo */
        .quick-fill-box {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            text-align: center;
            animation: fadeSlideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.48s both;
        }
        .quick-fill-title {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 10px;
        }
        .quick-fill-title strong {
            color: #f59e0b;
        }
        .quick-fill-actions {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-quick {
            background: rgba(255, 255, 255, 0.06);
            color: #e2e8f0;
            border: 1px solid rgba(217, 119, 6, 0.35);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-quick:hover {
            background: rgba(217, 119, 6, 0.22);
            border-color: #f59e0b;
            color: #ffffff;
        }

        /* Responsif Mobile */
        @media (max-width: 880px) {
            .login-wrapper {
                flex-direction: column;
                gap: 32px;
                text-align: center;
            }
            .hero-brand {
                max-width: 100%;
            }
            .brand-top {
                justify-content: center;
            }
            .hero-brand h1 {
                font-size: 34px;
            }
            .hero-brand p {
                margin: 0 auto;
            }
            .glass-card {
                padding: 32px 24px;
            }
            .card-header,
            .form-group label {
                text-align: left;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            body::before,
            .hero-brand,
            .glass-card,
            .card-header,
            .form-group:nth-of-type(1),
            .form-group:nth-of-type(2),
            .btn-submit,
            .quick-fill-box {
                animation: none !important;
            }
        }

        /* Login Transition Overlay */
        .login-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background-color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .login-overlay.is-active {
            opacity: 1;
            pointer-events: all;
        }
        .login-overlay-content {
            text-align: center;
            transform: translateY(8px) scale(0.98);
            opacity: 0;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .login-overlay.is-active .login-overlay-content {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
        .login-overlay-logo {
            color: #ffffff;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }
        .login-overlay-sub {
            color: #d97706;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.6px;
        }
        .login-wrapper {
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        body.is-logging-in .login-wrapper {
            transform: scale(0.98);
            opacity: 0.4;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <!-- Sisi Kiri: Hero Branding -->
    <div class="hero-brand">
        <div class="brand-top">
            <div class="brand-badge-icon">P</div>
            <span class="brand-kicker">HOSPITALITY SYSTEM</span>
        </div>
        <h1>ParkEase Hotel Parking Made Easy</h1>
        <p>Smart Valet &amp; Guest Parking Management System</p>
    </div>

    <!-- Sisi Kanan: Card Form Navy Glassmorphism -->
    <div class="glass-card">
        <div class="card-header">
            <h2>Staff Portal Login</h2>
            <p>24 Hours Valet &amp; Parking Access</p>
        </div>

        <?php if ($pesan === 'gagal'): ?>
            <div class="alert alert-danger">Username atau password salah.</div>
        <?php elseif ($pesan === 'nonaktif'): ?>
            <div class="alert alert-warning">Akun Anda dinonaktifkan. Hubungi Admin.</div>
        <?php elseif ($pesan === 'akses_ditolak'): ?>
            <div class="alert alert-danger">Akses ditolak. Silakan login terlebih dahulu.</div>
        <?php elseif ($pesan === 'logout'): ?>
            <div class="alert alert-success">Anda telah berhasil keluar dari sistem.</div>
        <?php endif; ?>

        <form id="loginForm" action="proses_login.php" method="POST">
            <div class="form-group">
                <div class="input-wrap">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <input type="text" class="form-control" id="username" name="username" placeholder=" " required autofocus>
                    <label for="username">Username</label>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrap">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input type="password" class="form-control" id="password" name="password" placeholder=" " required>
                    <label for="password">Password</label>
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan atau sembunyikan password" title="Tampilkan / Sembunyikan Password">
                        <svg id="eyeOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg id="eyeClosed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" name="login" id="submitBtn" class="btn-submit">Sign In</button>
        </form>

        <div class="quick-fill-box">
            <div class="quick-fill-title">Demo Login (Password: <strong>password</strong>)</div>
            <div class="quick-fill-actions">
                <button type="button" class="btn-quick" onclick="quickFill('admin')">admin</button>
                <button type="button" class="btn-quick" onclick="quickFill('petugas')">petugas</button>
                <button type="button" class="btn-quick" onclick="quickFill('owner')">owner</button>
            </div>
        </div>
    </div>
</div>

<div class="login-overlay" id="loginOverlay" aria-hidden="true">
    <div class="login-overlay-content">
        <div class="login-overlay-logo">ParkEase Hotel</div>
        <div class="login-overlay-sub">Sebentar ya, masuk dulu...</div>
    </div>
</div>

<script>
function syncFloatingLabels() {
    var inputs = document.querySelectorAll('.form-control');
    inputs.forEach(function (input) {
        var group = input.closest('.form-group');
        if (!group) return;
        if (input.value.trim() !== '') {
            group.classList.add('has-value');
        } else {
            group.classList.remove('has-value');
        }
    });
}

(function () {
    var passwordInput = document.getElementById('password');
    var toggleBtn     = document.getElementById('togglePassword');
    var eyeOpen       = document.getElementById('eyeOpen');
    var eyeClosed     = document.getElementById('eyeClosed');
    var loginForm     = document.getElementById('loginForm');
    var submitBtn     = document.getElementById('submitBtn');
    var formInputs    = document.querySelectorAll('.form-control');

    syncFloatingLabels();

    formInputs.forEach(function (input) {
        var typingTimer = null;
        var wrap = input.closest('.input-wrap');

        input.addEventListener('input', function () {
            syncFloatingLabels();
            if (!wrap) return;
            wrap.classList.add('is-typing');
            if (typingTimer) {
                clearTimeout(typingTimer);
            }
            typingTimer = setTimeout(function () {
                wrap.classList.remove('is-typing');
            }, 150);
        });

        input.addEventListener('change', syncFloatingLabels);
    });

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            var isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeOpen.style.display = isPassword ? 'none' : 'block';
            eyeClosed.style.display = isPassword ? 'block' : 'none';
        });
    }

    if (loginForm && submitBtn) {
        var isSubmitting = false;
        loginForm.addEventListener('submit', function (e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }
            var usernameInput = document.getElementById('username');
            if (!usernameInput || usernameInput.value.trim() === '' || !passwordInput || passwordInput.value === '') {
                return;
            }
            e.preventDefault();
            isSubmitting = true;
            submitBtn.textContent = 'Memverifikasi...';
            submitBtn.style.pointerEvents = 'none';
            submitBtn.style.opacity = '0.85';

            var loginOverlay = document.getElementById('loginOverlay');
            document.body.classList.add('is-logging-in');
            if (loginOverlay) {
                loginOverlay.classList.add('is-active');
                loginOverlay.setAttribute('aria-hidden', 'false');
            }

            setTimeout(function () {
                loginForm.submit();
            }, 380);
        });
    }
})();

function quickFill(role) {
    document.getElementById('username').value = role;
    document.getElementById('password').value = 'password';
    syncFloatingLabels();
    document.getElementById('username').focus();
}
</script>

</body>
</html>
