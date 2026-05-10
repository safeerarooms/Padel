<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Padeline</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sage: #6b7c5e;
            --sage-dark: #4a5941;
            --sage-light: #8fa67f;
            --cream: #f7f3ed;
            --warm-white: #fdfcf9;
            --text-dark: #2c2c2c;
            --text-mid: #5a5a5a;
            --input-bg: #f5f1ea;
            --input-border: #ddd8ce;
            --shadow: rgba(74, 89, 65, 0.15);
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edeae3;
            font-family: 'DM Sans', sans-serif;
            overflow: hidden;
        }

        /* Animated background blobs */
        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.35;
            animation: floatBlob 8s ease-in-out infinite alternate;
        }
        body::before {
            width: 500px; height: 500px;
            background: radial-gradient(circle, #8fa67f, #6b7c5e);
            top: -100px; left: -100px;
        }
        body::after {
            width: 400px; height: 400px;
            background: radial-gradient(circle, #c4b99a, #a89070);
            bottom: -80px; right: -80px;
            animation-delay: -4s;
        }

        @keyframes floatBlob {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(40px, 30px) scale(1.08); }
        }

        .card-wrapper {
            display: flex;
            width: 820px;
            min-height: 580px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(74, 89, 65, 0.22), 0 8px 24px rgba(0,0,0,0.08);
            position: relative;
            z-index: 10;
            animation: slideUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* LEFT — Hero Panel */
        .hero-panel {
            width: 45%;
            background: linear-gradient(165deg, #5a7050 0%, #3d5232 60%, #2c3d24 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px 36px;
            overflow: hidden;
        }

        .hero-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 30% 20%, rgba(143, 166, 127, 0.4) 0%, transparent 55%),
                radial-gradient(ellipse at 80% 80%, rgba(44, 61, 36, 0.6) 0%, transparent 50%);
        }

        /* Grass texture dots */
        .hero-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 18px 18px;
        }

        .hero-ball {
            position: absolute;
            border-radius: 50%;
            animation: floatBall 4s ease-in-out infinite alternate;
        }
        .hero-ball-1 {
            width: 22px; height: 22px;
            background: radial-gradient(circle at 35% 35%, #d4e8a0, #a8c060);
            border: 2px solid rgba(255,255,255,0.3);
            top: 80px; right: 55px;
        }
        .hero-ball-2 {
            width: 16px; height: 16px;
            background: radial-gradient(circle at 35% 35%, #d4e8a0, #a8c060);
            border: 2px solid rgba(255,255,255,0.3);
            top: 115px; right: 80px;
            animation-delay: -1.5s;
        }
        .hero-ball-3 {
            width: 14px; height: 14px;
            background: radial-gradient(circle at 35% 35%, #d4e8a0, #a8c060);
            border: 2px solid rgba(255,255,255,0.3);
            top: 100px; right: 36px;
            animation-delay: -3s;
        }

        @keyframes floatBall {
            0%   { transform: translateY(0px); }
            100% { transform: translateY(-12px); }
        }

        /* Paddle SVG shapes */
        .paddle-shape {
            position: absolute;
            opacity: 0.9;
        }
        .paddle-1 {
            width: 130px;
            top: 130px; left: -20px;
            transform: rotate(-30deg);
            animation: swingPaddle 6s ease-in-out infinite alternate;
        }
        .paddle-2 {
            width: 110px;
            top: 150px; left: 60px;
            transform: rotate(15deg);
            animation: swingPaddle 6s ease-in-out infinite alternate-reverse;
        }

        @keyframes swingPaddle {
            0%   { transform: rotate(-30deg) translateY(0); }
            100% { transform: rotate(-25deg) translateY(-10px); }
        }

        .hero-text {
            position: relative;
            z-index: 2;
        }

        .hero-welcome {
            font-family: 'DM Sans', sans-serif;
            font-weight: 300;
            font-size: 13px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.6);
            margin-bottom: 6px;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 400;
            font-size: 38px;
            color: #fff;
            line-height: 1;
            margin-bottom: 4px;
        }

        .hero-brand {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-weight: 700;
            font-size: 52px;
            color: #fff;
            line-height: 1;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            animation: brandGlow 3s ease-in-out infinite alternate;
        }

        @keyframes brandGlow {
            0%   { text-shadow: 0 4px 20px rgba(0,0,0,0.3); }
            100% { text-shadow: 0 4px 40px rgba(180, 220, 130, 0.3); }
        }

        .hero-sub {
            margin-top: 12px;
            font-size: 12px;
            color: rgba(255,255,255,0.45);
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        /* RIGHT — Form Panel */
        .form-panel {
            width: 55%;
            background: var(--warm-white);
            padding: 44px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            animation: fadeIn 0.8s ease 0.3s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 3px;
        }

        .form-subtitle {
            font-size: 12.5px;
            color: var(--text-mid);
            font-weight: 300;
            margin-bottom: 26px;
        }

        .form-group {
            margin-bottom: 14px;
            animation: fieldSlide 0.5s ease both;
        }

        .form-group:nth-child(1) { animation-delay: 0.35s; }
        .form-group:nth-child(2) { animation-delay: 0.42s; }
        .form-group:nth-child(3) { animation-delay: 0.49s; }
        .form-group:nth-child(4) { animation-delay: 0.56s; }

        @keyframes fieldSlide {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .field-label {
            font-size: 10.5px;
            font-weight: 500;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--sage-dark);
            margin-bottom: 6px;
            display: block;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--sage-light);
            font-size: 14px;
            pointer-events: none;
            transition: color 0.25s;
        }

        .field-input {
            width: 100%;
            height: 42px;
            background: var(--input-bg);
            border: 1.5px solid var(--input-border);
            border-radius: 10px;
            padding: 0 14px 0 36px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--text-dark);
            outline: none;
            transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
        }

        .field-input::placeholder { color: #b8b0a4; font-size: 12.5px; }

        .field-input:focus {
            border-color: var(--sage);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(107, 124, 94, 0.12);
        }

        .field-input:focus + .input-icon,
        .input-wrap:focus-within .input-icon {
            color: var(--sage);
        }

        /* Password toggle */
        .pw-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #b8b0a4;
            font-size: 13px;
            padding: 0;
            transition: color 0.2s;
        }
        .pw-toggle:hover { color: var(--sage); }

        /* Error messages */
        .error-msg {
            font-size: 11px;
            color: #c0392b;
            margin-top: 4px;
            display: block;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            height: 44px;
            background: linear-gradient(135deg, var(--sage) 0%, var(--sage-dark) 100%);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            letter-spacing: 0.5px;
            cursor: pointer;
            margin-top: 6px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--sage-light) 0%, var(--sage) 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(74,89,65,0.35); }
        .btn-submit:hover::before { opacity: 1; }
        .btn-submit:active { transform: translateY(0); }

        .btn-submit span { position: relative; z-index: 1; }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 14px 0;
            color: #ccc;
            font-size: 10.5px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1;
            height: 1px; background: #e8e3dc;
        }

        /* Social Buttons */
        .social-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .btn-social {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            background: var(--warm-white);
            border: 1.5px solid var(--input-border);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            color: var(--text-dark);
            cursor: pointer;
            transition: background 0.2s, border-color 0.2s, transform 0.15s;
        }
        .btn-social:hover { background: var(--cream); border-color: var(--sage-light); transform: translateY(-1px); }

        /* Footer link */
        .form-footer {
            text-align: center;
            margin-top: 14px;
            font-size: 12px;
            color: var(--text-mid);
        }
        .form-footer a {
            color: var(--sage-dark);
            font-weight: 500;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: border-color 0.2s;
        }
        .form-footer a:hover { border-color: var(--sage-dark); }

        .terms-note {
            text-align: center;
            font-size: 10px;
            color: #bbb;
            margin-top: 10px;
            line-height: 1.5;
        }
        .terms-note a { color: #999; text-decoration: underline; }

        /* Validation shake */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-6px); }
            40%       { transform: translateX(6px); }
            60%       { transform: translateX(-4px); }
            80%       { transform: translateX(4px); }
        }
        .shake { animation: shake 0.4s ease; }
    </style>
</head>
<body>

<div class="card-wrapper">

    <!-- LEFT: Hero Panel -->
    <div class="hero-panel">
        <!-- Balls -->
        <div class="hero-ball hero-ball-1"></div>
        <div class="hero-ball hero-ball-2"></div>
        <div class="hero-ball hero-ball-3"></div>

        <!-- Paddle SVGs -->
        <svg class="paddle-shape paddle-1" viewBox="0 0 120 220" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="60" cy="95" rx="55" ry="82" fill="#e8e0d0" opacity="0.92"/>
            <ellipse cx="60" cy="95" rx="48" ry="75" fill="none" stroke="#c8c0b0" stroke-width="2"/>
            <!-- Grid lines -->
            <line x1="18" y1="60" x2="102" y2="60" stroke="#c8c0b0" stroke-width="1" opacity="0.5"/>
            <line x1="12" y1="80" x2="108" y2="80" stroke="#c8c0b0" stroke-width="1" opacity="0.5"/>
            <line x1="10" y1="100" x2="110" y2="100" stroke="#c8c0b0" stroke-width="1" opacity="0.5"/>
            <line x1="12" y1="120" x2="108" y2="120" stroke="#c8c0b0" stroke-width="1" opacity="0.5"/>
            <line x1="35" y1="25" x2="20" y2="165" stroke="#c8c0b0" stroke-width="1" opacity="0.5"/>
            <line x1="55" y1="14" x2="45" y2="170" stroke="#c8c0b0" stroke-width="1" opacity="0.5"/>
            <line x1="75" y1="14" x2="75" y2="170" stroke="#c8c0b0" stroke-width="1" opacity="0.5"/>
            <line x1="95" y1="25" x2="100" y2="165" stroke="#c8c0b0" stroke-width="1" opacity="0.5"/>
            <!-- Handle -->
            <rect x="47" y="170" width="26" height="46" rx="13" fill="#5a4a3a" opacity="0.85"/>
            <rect x="50" y="178" width="20" height="30" rx="6" fill="#7a6a5a" opacity="0.5"/>
        </svg>

        <svg class="paddle-shape paddle-2" viewBox="0 0 120 220" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="60" cy="95" rx="55" ry="82" fill="#c8cfc2" opacity="0.85"/>
            <ellipse cx="60" cy="95" rx="48" ry="75" fill="none" stroke="#a8b5a0" stroke-width="2"/>
            <line x1="18" y1="60" x2="102" y2="60" stroke="#a8b5a0" stroke-width="1" opacity="0.5"/>
            <line x1="12" y1="80" x2="108" y2="80" stroke="#a8b5a0" stroke-width="1" opacity="0.5"/>
            <line x1="10" y1="100" x2="110" y2="100" stroke="#a8b5a0" stroke-width="1" opacity="0.5"/>
            <line x1="12" y1="120" x2="108" y2="120" stroke="#a8b5a0" stroke-width="1" opacity="0.5"/>
            <line x1="35" y1="25" x2="20" y2="165" stroke="#a8b5a0" stroke-width="1" opacity="0.5"/>
            <line x1="55" y1="14" x2="45" y2="170" stroke="#a8b5a0" stroke-width="1" opacity="0.5"/>
            <line x1="75" y1="14" x2="75" y2="170" stroke="#a8b5a0" stroke-width="1" opacity="0.5"/>
            <line x1="95" y1="25" x2="100" y2="165" stroke="#a8b5a0" stroke-width="1" opacity="0.5"/>
            <rect x="47" y="170" width="26" height="46" rx="13" fill="#3a3530" opacity="0.85"/>
            <rect x="50" y="178" width="20" height="30" rx="6" fill="#5a5048" opacity="0.5"/>
        </svg>

        <!-- Hero Text -->
        <div class="hero-text">
            <p class="hero-welcome">Welcome To</p>
            <h1 class="hero-title">PADELINE</h1>
            <div class="hero-brand">Padeline</div>
            <p class="hero-sub">Start your sporty day with us.</p>
        </div>
    </div>

    <!-- RIGHT: Form Panel -->
    <div class="form-panel">
        <h2 class="form-title">Create Account</h2>
        <p class="form-subtitle">Start your sporty day with us.</p>

        {{-- Laravel errors --}}
        @if ($errors->any())
            <div style="background:#fff0ee;border:1px solid #f5c6c0;border-radius:8px;padding:10px 14px;margin-bottom:14px;font-size:12px;color:#c0392b;">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- Full Name -->
            <div class="form-group">
                <label class="field-label">Full Name</label>
                <div class="input-wrap">
                    <input type="text" name="name" class="field-input"
                           placeholder="Adinda Surensi"
                           value="{{ old('name') }}" required autofocus>
                    <svg class="input-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                </div>
                @error('name')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="field-label">Email Address</label>
                <div class="input-wrap">
                    <input type="email" name="email" class="field-input"
                           placeholder="adindastrensi@gmail.com"
                           value="{{ old('email') }}" required>
                    <svg class="input-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
                    </svg>
                </div>
                @error('email')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label class="field-label">Phone Number</label>
                <div class="input-wrap">
                    <input type="text" name="phone" class="field-input"
                           placeholder="+62 | 0895-PRO"
                           value="{{ old('phone') }}">
                    <svg class="input-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/>
                    </svg>
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="field-label">Password</label>
                <div class="input-wrap">
                    <input type="password" name="password" id="regPassword" class="field-input"
                           placeholder="••••••••" required>
                    <svg class="input-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <button type="button" class="pw-toggle" onclick="togglePw('regPassword', this)">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label class="field-label">Confirm Password</label>
                <div class="input-wrap">
                    <input type="password" name="password_confirmation" id="regPasswordConf" class="field-input"
                           placeholder="••••••••" required>
                    <svg class="input-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <button type="button" class="pw-toggle" onclick="togglePw('regPasswordConf', this)">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit" onclick="this.innerText='Mendaftar…'">
                <span>Daftar Sekarang</span>
            </button>
        </form>

        <div class="divider">or register with</div>

        <div class="social-row">
            <button class="btn-social">
                <svg width="14" height="14" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                Google
            </button>
            <button class="btn-social">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                Apple
            </button>
        </div>

        <p class="form-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </p>

        <p class="terms-note">
            By signing up, you agree to our <a href="#">Terms of Service</a> & <a href="#">Privacy Policy</a>
        </p>
    </div>
</div>

<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.style.color = isText ? '#b8b0a4' : 'var(--sage)';
}
</script>
</body>
</html>
