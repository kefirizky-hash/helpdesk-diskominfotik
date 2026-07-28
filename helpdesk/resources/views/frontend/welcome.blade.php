@extends('backend.auth.index')

@push('title', 'Helpdesk Kominfo Provinsi Riau - Masuk')

@section('content')
    <div class="welcome-page" role="main" aria-label="Halaman login Helpdesk">
        <div class="welcome-bg" aria-hidden="true"></div>

        <header class="welcome-header">
            <div class="welcome-brand">
                <img src="{{ asset('images/riau (2).png') }}" alt="Logo Provinsi Riau" class="brand-logo">
                <img src="{{ asset('images/diskotik.png') }}" alt="Logo Diskominfotik Provinsi Riau" class="brand-logo brand-logo-kominfo">
                <div class="brand-text">
                    <strong>HELPDESK</strong>
                    <span>PROVINSI RIAU</span>
                </div>
            </div>
        </header>

        <div class="welcome-layout">
            <section class="welcome-left" aria-label="Informasi Helpdesk">
                <div class="welcome-copy">
                    <span class="welcome-subtitle">SELAMAT DATANG DI</span>
                    <h1>Helpdesk Kominfo<br>Provinsi Riau</h1>
                    <p>Sistem layanan pengaduan dan bantuan teknologi informasi untuk mendukung layanan pemerintahan yang lebih efektif.</p>
                </div>

                <div class="welcome-features" aria-label="Keunggulan sistem">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <div>
                            <strong>AMAN</strong>
                            <p>Sistem aman dan terpercaya</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-headset"></i></div>
                        <div>
                            <strong>RESPONSIF</strong>
                            <p>Siap membantu setiap saat</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <strong>CEPAT</strong>
                            <p>Proses penanganan lebih efisien</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="welcome-right" aria-label="Form login">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <h2>Masuk Ke Sistem</h2>
                        <p>Silahkan Masuk Untuk Melanjutkan</p>
                    </div>

                    <form method="post" name="login-form" id="login-form">
                        @csrf
                        <div class="form-field">
                            <label for="email">USERNAME</label>
                            <div class="input-wrap">
                                <span class="input-icon"><i class="fas fa-user"></i></span>
                                <input type="text" name="email" id="email" class="form-control"
                                       placeholder="Masukkan Username" required aria-label="Username">
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="password">PASSWORD</label>
                            <div class="input-wrap">
                                <span class="input-icon"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control"
                                       placeholder="Masukkan Password" required aria-label="Password">
                                <button type="button"
                                        class="show-hide-password show-btn"
                                        id="togglePassword">SHOW</button>
                            </div>
                        </div>

                        <div class="checkbox-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                            <a href="#">LUPA PASSWORD?</a>
                        </div>

                        <div class="info-login"></div>
                        <button type="button" id="go-login" class="btn signin-btn w-100" data-label="MASUK">MASUK</button>
                        <div class="separator">atau</div>
                        <button type="button" class="btn sso-btn w-100">Login dengan Akun SSO Riau</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body.hold-transition.theme-primary.bg-img {
            background: #5ba8e8 !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            padding: 0 !important;
            margin: 0 !important;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
        }

        #particles-js {
            display: none !important;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-48px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bgSlideDown {
            from {
                opacity: 0;
                transform: translateY(-24px) scale(1.04);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .welcome-page {
            position: relative;
            min-height: 100vh;
            color: #1a2f6b;
            overflow: hidden;
        }

        .welcome-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            opacity: 0;
            animation: bgSlideDown 1s ease-out forwards;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.06) 0%, rgba(255, 255, 255, 0.02) 45%, rgba(26, 47, 107, 0.14) 100%),
                url('{{ asset('images/masjid agung.jpeg') }}') center center / cover no-repeat fixed;
        }

        .welcome-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.02) 50%, rgba(255, 255, 255, 0.22) 100%);
        }

        .welcome-header {
            position: relative;
            z-index: 2;
            padding: 28px 48px 0;
            opacity: 0;
            animation: slideDown 0.75s ease-out 0.15s forwards;
        }

        .welcome-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
            filter: drop-shadow(0 4px 10px rgba(26, 47, 107, 0.12));
        }

        .brand-logo-kominfo {
            width: 48px;
            height: 48px;
            padding: 5px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(26, 47, 107, 0.1);
            object-fit: contain;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .brand-text strong {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.04em;
            color: #ffffff;
        }

        .brand-text span {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.18em;
            color: #ffffff;
            opacity: 0.9;
        }

        .welcome-layout {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: minmax(320px, 1.15fr) minmax(340px, 0.85fr);
            gap: 24px;
            align-items: center;
            min-height: calc(100vh - 96px);
            padding: 24px 48px 40px;
            max-width: 1440px;
            margin: 0 auto;
        }

        .welcome-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 48px;
            min-height: 520px;
            padding-right: 24px;
        }

        .welcome-copy {
            opacity: 0;
            animation: slideDown 0.8s ease-out 0.3s forwards;
        }

        .welcome-subtitle {
            display: block;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.22em;
            color: #ffffff;
            margin-bottom: 18px;
        }

        .welcome-copy h1 {
            margin: 0 0 22px;
            font-size: clamp(42px, 4.5vw, 64px);
            line-height: 1.05;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #ffffff;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
        }

        .welcome-copy p {
            max-width: 620px;
            margin: 0;
            font-size: 17px;
            line-height: 1.75;
            font-weight: 500;
            color: #ffffff;
            opacity: 0.95;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.12);
        }

        .welcome-features {
            display: flex;
            flex-wrap: wrap;
            gap: 0;
            background: rgba(255, 255, 255, 0.92);
            border-radius: 999px;
            padding: 10px 16px;
            box-shadow: 0 10px 28px rgba(26, 47, 107, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            max-width: fit-content;
            opacity: 0;
            animation: slideDown 0.8s ease-out 0.5s forwards;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 14px;
            position: relative;
        }

        .feature-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 1px;
            height: 28px;
            background: rgba(26, 47, 107, 0.12);
        }

        .feature-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #eef2ff;
            color: #1a2f6b;
            font-size: 11px;
            flex-shrink: 0;
        }

        .feature-item strong {
            display: block;
            font-size: 10px;
            letter-spacing: 0.06em;
            color: #1a2f6b;
            margin-bottom: 1px;
        }

        .feature-item p {
            margin: 0;
            font-size: 9px;
            color: #475569;
            line-height: 1.3;
            white-space: nowrap;
        }

        .welcome-right {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(26, 47, 107, 0.16);
            padding: 36px 34px 32px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            opacity: 0;
            animation: slideDown 0.85s ease-out 0.4s forwards;
        }

        .auth-card-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-card-header h2 {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            color: #1a2f6b;
            letter-spacing: -0.02em;
        }

        .auth-card-header p {
            margin: 10px 0 0;
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        .form-field {
            margin-bottom: 18px;
        }

        .form-field label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #64748b;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 14px;
            z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 15px 46px 15px 44px;
            height: 54px;
            border-radius: 14px;
            border: 1px solid #dbe3f0;
            background: #f8fafc;
            font-size: 14px;
            color: #1e293b;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #1a2f6b;
            box-shadow: 0 0 0 4px rgba(26, 47, 107, 0.1);
            background: #fff;
        }

        .show-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            cursor: pointer;
            padding: 4px 6px;
        }

        .checkbox-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 12px;
        }

        .checkbox-row .form-check-label {
            font-size: 13px;
            color: #475569;
            font-weight: 500;
        }

        .checkbox-row a {
            color: #1a2f6b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-decoration: none;
            white-space: nowrap;
        }

        .checkbox-row a:hover {
            text-decoration: underline;
        }

        .signin-btn {
            padding: 15px 0;
            border-radius: 14px;
            font-size: 15px;
            letter-spacing: 0.08em;
            font-weight: 800;
            background: #1a2f6b;
            border: none;
            color: #fff;
            box-shadow: 0 14px 28px rgba(26, 47, 107, 0.22);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .signin-btn:hover {
            background: #152656;
            transform: translateY(-1px);
            color: #fff;
        }

        .separator {
            margin: 20px 0 18px;
            text-align: center;
            position: relative;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
        }

        .separator::before,
        .separator::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #e2e8f0;
        }

        .separator::before { left: 0; }
        .separator::after { right: 0; }

        .sso-btn {
            padding: 14px 0;
            border-radius: 14px;
            border: 1.5px solid #1a2f6b;
            background: #fff;
            color: #1a2f6b;
            font-weight: 700;
            font-size: 14px;
            transition: background 0.15s ease;
        }

        .sso-btn:hover {
            background: #f1f5f9;
            color: #1a2f6b;
        }

        .info-login {
            min-height: 0;
            margin-bottom: 12px;
            font-size: 13px;
        }

        @media (prefers-reduced-motion: reduce) {
            .welcome-bg,
            .welcome-header,
            .welcome-copy,
            .welcome-features,
            .auth-card {
                animation: none;
                opacity: 1;
                transform: none;
            }
        }

        @media (max-width: 1080px) {
            .welcome-layout {
                grid-template-columns: 1fr;
                min-height: auto;
                padding: 20px 24px 36px;
            }

            .welcome-left {
                min-height: auto;
                padding-right: 0;
                gap: 32px;
            }

            .welcome-right {
                width: 100%;
            }

            .auth-card {
                max-width: 520px;
            }
        }

        @media (max-width: 768px) {
            .welcome-header {
                padding: 20px 20px 0;
            }

            .welcome-layout {
                padding: 16px 16px 28px;
            }

            .welcome-features {
                flex-direction: column;
                border-radius: 18px;
                max-width: 100%;
                padding: 12px 16px;
            }

            .feature-item {
                padding: 8px 0;
                width: 100%;
            }

            .feature-item:not(:last-child)::after {
                display: none;
            }

            .feature-item p {
                white-space: normal;
            }
        }
    </style>
@endpush
