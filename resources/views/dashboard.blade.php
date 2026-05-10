<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Padeline</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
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
        }

        body {
            min-height: 100vh;
            background: #edeae3;
            font-family: 'DM Sans', sans-serif;
            color: var(--text-dark);
        }

        /* Navbar */
        nav {
            background: var(--warm-white);
            border-bottom: 1px solid rgba(107,124,94,0.12);
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 16px rgba(74,89,65,0.08);
            animation: navSlide 0.5s ease both;
        }

        @keyframes navSlide {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-size: 26px;
            font-weight: 700;
            color: var(--sage-dark);
        }

        .nav-badge {
            background: var(--sage);
            color: #fff;
            font-size: 9px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-greeting {
            font-size: 13px;
            color: var(--text-mid);
        }

        .nav-greeting strong {
            color: var(--sage-dark);
            font-weight: 500;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            background: none;
            border: 1.5px solid var(--input-border, #ddd8ce);
            border-radius: 8px;
            padding: 7px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            color: var(--text-mid);
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-logout:hover { border-color: #c0392b; color: #c0392b; background: #fff0ee; }

        /* Main Content */
        main {
            padding: 40px;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Hero Welcome */
        .welcome-section {
            background: linear-gradient(135deg, var(--sage-dark) 0%, #3d5232 60%, #2c3d24 100%);
            border-radius: 20px;
            padding: 40px 48px;
            position: relative;
            overflow: hidden;
            margin-bottom: 32px;
            animation: cardIn 0.6s cubic-bezier(0.22,1,0.36,1) 0.1s both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .welcome-section::after {
            content: '';
            position: absolute;
            right: -40px; bottom: -60px;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(143,166,127,0.25) 0%, transparent 65%);
            border-radius: 50%;
        }

        /* Floating balls in hero */
        .welcome-balls {
            position: absolute;
            top: 20px; right: 180px;
            z-index: 1;
        }
        .w-ball {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #d4e8a0, #a8c060);
            border: 2px solid rgba(255,255,255,0.3);
            animation: floatBall 3s ease-in-out infinite alternate;
        }
        .w-ball-1 { width: 20px; height: 20px; top: 0; left: 0; }
        .w-ball-2 { width: 14px; height: 14px; top: 28px; left: 26px; animation-delay: -1.5s; }
        .w-ball-3 { width: 12px; height: 12px; top: 10px; left: 50px; animation-delay: -0.8s; }
        @keyframes floatBall { 0% { transform: translateY(0); } 100% { transform: translateY(-10px); } }

        .welcome-label {
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .welcome-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .welcome-title span {
            font-style: italic;
            color: #c5dfa0;
        }

        .welcome-desc {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            font-weight: 300;
            position: relative;
            z-index: 1;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--warm-white);
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: 0 4px 20px rgba(74,89,65,0.08);
            border: 1px solid rgba(107,124,94,0.1);
            position: relative;
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
            animation: cardIn 0.6s cubic-bezier(0.22,1,0.36,1) both;
        }
        .stat-card:nth-child(1) { animation-delay: 0.15s; }
        .stat-card:nth-child(2) { animation-delay: 0.22s; }
        .stat-card:nth-child(3) { animation-delay: 0.29s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(74,89,65,0.14); }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -30px; right: -30px;
            width: 90px; height: 90px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(107,124,94,0.08), transparent);
        }

        .stat-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, rgba(107,124,94,0.15), rgba(107,124,94,0.05));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            color: var(--sage);
        }

        .stat-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            font-weight: 600;
            color: var(--sage-dark);
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-mid);
            font-weight: 400;
        }

        .stat-trend {
            font-size: 11px;
            color: #4caf50;
            font-weight: 500;
            margin-top: 6px;
        }

        /* Bottom Grid */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .section-card {
            background: var(--warm-white);
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 20px rgba(74,89,65,0.08);
            border: 1px solid rgba(107,124,94,0.1);
            animation: cardIn 0.6s cubic-bezier(0.22,1,0.36,1) 0.35s both;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .section-action {
            font-size: 11.5px;
            color: var(--sage);
            font-weight: 500;
            text-decoration: none;
            letter-spacing: 0.5px;
            border-bottom: 1px solid transparent;
            transition: border-color 0.2s;
        }
        .section-action:hover { border-color: var(--sage); }

        /* Session List */
        .session-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #f0ece4;
        }
        .session-item:last-child { border-bottom: none; padding-bottom: 0; }

        .session-dot {
            width: 36px; height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .dot-green { background: rgba(107,124,94,0.12); color: var(--sage); }
        .dot-amber { background: rgba(200,160,60,0.12); color: #c8a03c; }
        .dot-blue  { background: rgba(60,100,180,0.12); color: #3c64b4; }

        .session-info { flex: 1; }
        .session-name { font-size: 13px; font-weight: 500; color: var(--text-dark); }
        .session-meta { font-size: 11px; color: #a09080; margin-top: 2px; }
        .session-badge { font-size: 10.5px; font-weight: 500; padding: 3px 10px; border-radius: 20px; }
        .badge-done { background: rgba(107,124,94,0.12); color: var(--sage-dark); }
        .badge-upcoming { background: rgba(200,160,60,0.12); color: #a07820; }

        /* Profile Info */
        .profile-avatar {
            width: 64px; height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--sage-light), var(--sage-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 600;
            color: #fff;
            margin: 0 auto 16px;
            box-shadow: 0 6px 20px rgba(74,89,65,0.25);
        }

        .profile-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 600;
            text-align: center;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .profile-email {
            text-align: center;
            font-size: 12px;
            color: #a09080;
            margin-bottom: 20px;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .pstat {
            background: var(--cream);
            border-radius: 10px;
            padding: 14px;
            text-align: center;
        }

        .pstat-val {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 600;
            color: var(--sage-dark);
        }

        .pstat-lbl {
            font-size: 10.5px;
            color: var(--text-mid);
            margin-top: 2px;
        }

        /* Counter animation */
        .count-up { transition: all 0.5s; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div class="nav-brand">
            <div class="nav-logo-text">Padeline</div>
            <span class="nav-badge">Pro Athlete</span>
        </div>
        <div class="nav-right">
            <span class="nav-greeting">Halo, <strong>{{ Auth::user()->name }}</strong> 👋</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main>
        <!-- Welcome Hero -->
        <div class="welcome-section">
            <div class="welcome-balls">
                <div class="w-ball w-ball-1"></div>
                <div class="w-ball w-ball-2"></div>
                <div class="w-ball w-ball-3"></div>
            </div>
            <p class="welcome-label">Dashboard Atlet</p>
            <h1 class="welcome-title">Selamat Datang, <span>{{ Auth::user()->name }}</span>!</h1>
            <p class="welcome-desc">Pantau performa & sesi latihan padel kamu di sini.</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                </div>
                <div class="stat-value" id="sessCount">24</div>
                <div class="stat-label">Total Sesi Latihan</div>
                <div class="stat-trend">↑ +3 minggu ini</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <div class="stat-value">48<span style="font-size:20px;font-style:italic">h</span></div>
                <div class="stat-label">Jam Latihan Total</div>
                <div class="stat-trend">↑ +6h bulan ini</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <div class="stat-value">4.8</div>
                <div class="stat-label">Rating Performa</div>
                <div class="stat-trend">↑ Top 10% Player</div>
            </div>
        </div>

        <!-- Bottom -->
        <div class="bottom-grid">
            <!-- Sessions -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">Sesi Terakhir</h2>
                    <a href="#" class="section-action">Lihat semua →</a>
                </div>

                <div class="session-item">
                    <div class="session-dot dot-green">🎾</div>
                    <div class="session-info">
                        <div class="session-name">Latihan Singles</div>
                        <div class="session-meta">Hari ini · 09:00 – 11:00</div>
                    </div>
                    <span class="session-badge badge-done">Selesai</span>
                </div>

                <div class="session-item">
                    <div class="session-dot dot-amber">🏆</div>
                    <div class="session-info">
                        <div class="session-name">Match Doubles</div>
                        <div class="session-meta">Besok · 14:00 – 16:00</div>
                    </div>
                    <span class="session-badge badge-upcoming">Segera</span>
                </div>

                <div class="session-item">
                    <div class="session-dot dot-blue">💪</div>
                    <div class="session-info">
                        <div class="session-name">Fitness & Conditioning</div>
                        <div class="session-meta">Rabu · 07:00 – 08:30</div>
                    </div>
                    <span class="session-badge badge-upcoming">Segera</span>
                </div>

                <div class="session-item">
                    <div class="session-dot dot-green">🎾</div>
                    <div class="session-info">
                        <div class="session-name">Sparring Partner</div>
                        <div class="session-meta">Kemarin · 16:00 – 18:00</div>
                    </div>
                    <span class="session-badge badge-done">Selesai</span>
                </div>
            </div>

            <!-- Profile -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">Profil Atlet</h2>
                    <a href="{{ route('profile.edit') }}" class="section-action">Edit →</a>
                </div>

                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="profile-name">{{ Auth::user()->name }}</div>
                <div class="profile-email">{{ Auth::user()->email }}</div>

                <div class="profile-stats">
                    <div class="pstat">
                        <div class="pstat-val">A+</div>
                        <div class="pstat-lbl">Level</div>
                    </div>
                    <div class="pstat">
                        <div class="pstat-val">12</div>
                        <div class="pstat-lbl">Turnamen</div>
                    </div>
                    <div class="pstat">
                        <div class="pstat-val">8</div>
                        <div class="pstat-lbl">Kemenangan</div>
                    </div>
                    <div class="pstat">
                        <div class="pstat-val">#5</div>
                        <div class="pstat-lbl">Ranking</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
