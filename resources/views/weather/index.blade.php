<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WeatherCritic - Monitoring Cuaca</title>
    <style>
        :root {
            --ink: #17352f;
            --muted: #668077;
            --paper: #ffffff;
            --line: rgba(24, 77, 67, 0.12);
            --mint: #24d07d;
            --teal: #13a887;
            --blue: #4fb4d8;
            --forest: #25654c;
            --danger: #c2410c;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            font-family: "Segoe UI", Arial, sans-serif;
            background:
                linear-gradient(180deg, rgba(78, 178, 214, 0.95) 0%, rgba(152, 212, 218, 0.85) 38%, rgba(213, 238, 220, 0.95) 100%),
                #bde2df;
            overflow-x: hidden;
        }
        body::before,
        body::after {
            content: "";
            position: fixed;
            inset: auto 0 0;
            z-index: -1;
            pointer-events: none;
        }
        body::before {
            height: 62vh;
            background:
                linear-gradient(160deg, transparent 56%, rgba(25, 87, 76, 0.48) 57%, rgba(25, 87, 76, 0.48) 67%, transparent 68%) 0 100% / 48% 100% no-repeat,
                linear-gradient(150deg, transparent 48%, rgba(39, 112, 91, 0.58) 49%, rgba(39, 112, 91, 0.58) 65%, transparent 66%) 100% 100% / 62% 100% no-repeat;
        }
        body::after {
            height: 28vh;
            background:
                linear-gradient(150deg, transparent 36%, rgba(31, 103, 75, 0.9) 37%, rgba(31, 103, 75, 0.9) 64%, transparent 65%) 0 100% / 45% 100% no-repeat,
                linear-gradient(160deg, transparent 33%, rgba(45, 130, 84, 0.84) 34%, rgba(45, 130, 84, 0.84) 70%, transparent 71%) 100% 100% / 70% 100% no-repeat;
        }
        button, input, textarea { font: inherit; }
        a { color: inherit; text-decoration: none; }
        .shell {
            width: min(1180px, calc(100% - 28px));
            margin: 34px auto;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.72);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 24px 70px rgba(14, 63, 65, 0.26);
            backdrop-filter: blur(16px);
        }
        .topbar {
            display: grid;
            grid-template-columns: auto minmax(220px, 1fr) auto;
            gap: 18px;
            align-items: center;
            margin-bottom: 20px;
        }
        .brand {
            color: var(--teal);
            font-size: 0.95rem;
            font-weight: 800;
        }
        .search {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-self: end;
            width: min(390px, 100%);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 6px 8px 6px 13px;
            background: rgba(255, 255, 255, 0.86);
        }
        .search input {
            min-width: 0;
            width: 100%;
            border: 0;
            outline: 0;
            color: var(--ink);
            background: transparent;
            font-size: 0.9rem;
        }
        .icon-btn,
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            color: var(--ink);
            font-weight: 800;
            cursor: pointer;
        }
        .icon-btn {
            width: 38px;
            color: var(--teal);
        }
        .btn {
            gap: 8px;
            padding: 9px 14px;
        }
        .btn-primary {
            border-color: transparent;
            color: #fff;
            background: linear-gradient(135deg, var(--mint), var(--teal));
            box-shadow: 0 10px 18px rgba(19, 168, 135, 0.22);
        }
        .btn-danger {
            color: var(--danger);
            background: #fff8f1;
            border-color: rgba(194, 65, 12, 0.2);
        }
        .account-menu {
            position: relative;
            justify-self: end;
        }
        .account-menu summary {
            list-style: none;
        }
        .account-menu summary::-webkit-details-marker { display: none; }
        .account-panel {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            z-index: 10;
            width: min(390px, calc(100vw - 48px));
            display: block;
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 18px 44px rgba(19, 57, 52, 0.18);
        }
        .account-panel.single {
            width: 260px;
            display: block;
        }
        .auth-card,
        .comment-box {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px;
            background: #fbfffc;
        }
        .auth-panel > input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .auth-card {
            display: none;
            padding: 0;
            border: 0;
            background: transparent;
        }
        #auth-login:checked ~ .login-card,
        #auth-register:checked ~ .register-card {
            display: block;
        }
        .auth-title {
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--line);
        }
        .auth-card h2,
        .comment-box h3 {
            margin: 0 0 12px;
            font-size: 1rem;
        }
        .auth-title h2 {
            margin: 0;
            font-size: 1.15rem;
        }
        .auth-title p,
        .auth-helper,
        .comment-box p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.45;
        }
        .auth-helper {
            margin-top: 14px;
        }
        .switch-link {
            display: inline;
            margin: 0;
            color: var(--teal);
            font-size: inherit;
            font-weight: 900;
            cursor: pointer;
        }
        .switch-link:hover {
            text-decoration: underline;
        }
        label {
            display: grid;
            gap: 6px;
            margin-bottom: 10px;
            color: var(--forest);
            font-size: 0.82rem;
            font-weight: 800;
        }
        input,
        textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px 11px;
            outline-color: rgba(19, 168, 135, 0.45);
            color: var(--ink);
            background: #fff;
        }
        textarea {
            min-height: 92px;
            resize: vertical;
        }
        .alert {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 8px;
            font-weight: 700;
        }
        .alert-success {
            color: #166534;
            background: #dcfce7;
        }
        .alert-error {
            color: #991b1b;
            background: #fee2e2;
        }
        .hero {
            position: relative;
            min-height: 300px;
            display: grid;
            align-items: end;
            overflow: hidden;
            border-radius: 8px;
            padding: 34px;
            color: #fff;
            background:
                radial-gradient(circle at 18% 28%, rgba(255, 255, 255, 0.88) 0 4%, transparent 15%),
                linear-gradient(180deg, rgba(56, 165, 192, 0.55), rgba(19, 93, 61, 0.72)),
                linear-gradient(150deg, transparent 44%, #275d6f 45% 63%, transparent 64%) 100% 60% / 70% 75% no-repeat,
                linear-gradient(145deg, transparent 48%, #377d63 49% 69%, transparent 70%) 0 100% / 76% 72% no-repeat,
                #9fd7d8;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                repeating-linear-gradient(115deg, transparent 0 34px, rgba(255, 255, 255, 0.12) 35px 36px),
                linear-gradient(0deg, rgba(28, 94, 51, 0.92), transparent 38%);
            opacity: 0.8;
        }
        .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            gap: 24px;
            align-items: end;
        }
        .weather-mark {
            display: inline-grid;
            place-items: center;
            width: 48px;
            height: 48px;
            margin-bottom: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            font-size: 1.5rem;
        }
        .hero h1 {
            margin: 0;
            font-size: clamp(2rem, 5vw, 4.4rem);
            line-height: 0.95;
            letter-spacing: 0;
        }
        .hero p {
            max-width: 520px;
            margin: 8px 0 0;
            color: rgba(255, 255, 255, 0.88);
        }
        .hero-time {
            text-align: right;
            font-size: 0.9rem;
            font-weight: 700;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin: 16px 0 18px;
        }
        .stat-card {
            min-height: 88px;
            display: grid;
            align-content: center;
            gap: 6px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px;
            background: #fff;
            box-shadow: 0 12px 26px rgba(28, 92, 80, 0.08);
        }
        .stat-card strong {
            font-size: 1.12rem;
        }
        .stat-card span {
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 700;
        }
        .section-head {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            align-items: end;
            margin: 22px 0 12px;
        }
        .section-head h2 {
            margin: 0;
            font-size: 1.2rem;
        }
        .section-head p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 0.9rem;
        }
        .weather-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .city-card {
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 14px 30px rgba(28, 92, 80, 0.09);
        }
        .city-top {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
            padding: 16px;
            background: linear-gradient(135deg, rgba(36, 208, 125, 0.12), rgba(79, 180, 216, 0.12));
            border-bottom: 1px solid var(--line);
        }
        .city-top h3 {
            margin: 0;
            font-size: 1.25rem;
        }
        .chip {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            padding: 5px 10px;
            border-radius: 8px;
            color: var(--forest);
            border: 1px solid rgba(19, 168, 135, 0.18);
            background: rgba(36, 208, 125, 0.1);
            font-weight: 800;
            font-size: 0.82rem;
        }
        .city-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            padding: 14px 16px;
        }
        .metric {
            min-height: 72px;
            display: grid;
            align-content: center;
            gap: 4px;
            border-radius: 8px;
            background: #f5fbf7;
            padding: 11px;
        }
        .metric span {
            color: var(--muted);
            font-size: 0.78rem;
            font-weight: 800;
        }
        .metric strong {
            font-size: 1.05rem;
        }
        .comment-area {
            padding: 0 16px 16px;
        }
        .comment-box {
            display: grid;
            gap: 12px;
            background:
                linear-gradient(135deg, rgba(36, 208, 125, 0.08), rgba(79, 180, 216, 0.08)),
                #fbfffc;
        }
        .comment-box h3 {
            margin-bottom: 0;
            font-size: 1.05rem;
        }
        .comment-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }
        .comment-count {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 4px 9px;
            border-radius: 8px;
            color: var(--forest);
            background: rgba(36, 208, 125, 0.12);
            border: 1px solid rgba(19, 168, 135, 0.16);
            font-size: 0.78rem;
            font-weight: 900;
            white-space: nowrap;
        }
        .comment-locked {
            border-color: rgba(19, 168, 135, 0.18);
        }
        .comment-locked .btn {
            width: fit-content;
        }
        .comment-list {
            display: grid;
            gap: 10px;
            margin-top: 12px;
        }
        .comment-item {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 12px;
            background: #fff;
        }
        .comment-meta {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: start;
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 0.8rem;
        }
        .comment-meta strong {
            color: var(--forest);
            font-size: 0.9rem;
        }
        .comment-body {
            white-space: pre-wrap;
            line-height: 1.5;
            color: #27443d;
        }
        .empty {
            margin: 0;
            color: var(--muted);
            font-size: 0.9rem;
        }
        .no-results {
            grid-column: 1 / -1;
            padding: 30px;
            text-align: center;
            color: var(--muted);
            border: 1px dashed var(--line);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.82);
        }
        .updated {
            color: var(--muted);
            font-size: 0.86rem;
            font-weight: 700;
        }
        form { margin: 0; }
        @media (max-width: 880px) {
            .shell { padding: 16px; margin: 18px auto; }
            .topbar { grid-template-columns: 1fr auto; }
            .search { grid-column: 1 / -1; grid-row: 2; justify-self: stretch; width: 100%; }
            .account-panel { right: -2px; }
            .hero { padding: 24px; min-height: 260px; }
            .hero-content { align-items: flex-start; flex-direction: column; }
            .hero-time { text-align: left; }
            .stats, .weather-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 560px) {
            .city-metrics { grid-template-columns: 1fr; }
            .section-head { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
    @php
        $featured = $weatherByCity[0] ?? null;
        $totalHumidity = collect($weatherByCity)->whereNotNull('humidity')->avg('humidity');
        $totalWind = collect($weatherByCity)->whereNotNull('wind')->avg('wind');
        $activeComments = $commentsByCity->flatten(1)->count();
    @endphp

    <main class="shell">
        <nav class="topbar">
            <a class="brand" href="{{ route('weather.index') }}">WeatherCritic</a>

            <form class="search" method="GET" action="{{ route('weather.index') }}">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari daerah, contoh: Malang">
                <button class="icon-btn" type="submit" title="Cari daerah" aria-label="Cari daerah">⌕</button>
            </form>

            <details class="account-menu" id="akun">
                <summary class="icon-btn" title="Menu akun" aria-label="Menu akun">☰</summary>
                @auth
                    <div class="account-panel single">
                        <p class="empty" style="margin-bottom: 12px;">Masuk sebagai <strong>{{ auth()->user()->name }}</strong></p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn">Logout</button>
                        </form>
                    </div>
                @else
                    <div class="account-panel auth-panel">
                        <input type="radio" name="auth-panel" id="auth-login" checked>
                        <input type="radio" name="auth-panel" id="auth-register">

                        <form class="auth-card login-card" method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="auth-title">
                                <h2>Login dulu</h2>
                                <p>Masuk untuk menulis komentar kritik pada cuaca setiap daerah.</p>
                            </div>
                            <label>
                                Email
                                <input type="email" name="email" value="{{ old('email') }}" required>
                            </label>
                            <label>
                                Password
                                <input type="password" name="password" required>
                            </label>
                            <button type="submit" class="btn btn-primary">Masuk</button>
                            <div class="auth-helper">
                                Belum punya akun?
                                <label class="switch-link" for="auth-register">Buat akun di sini</label>
                            </div>
                        </form>

                        <form class="auth-card register-card" method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="auth-title">
                                <h2>Buat akun</h2>
                                <p>Daftar sekali, lalu kamu bisa mengirim dan menghapus komentarmu sendiri.</p>
                            </div>
                            <label>
                                Nama
                                <input type="text" name="name" value="{{ old('name') }}" required>
                            </label>
                            <label>
                                Email
                                <input type="email" name="email" required>
                            </label>
                            <label>
                                Password
                                <input type="password" name="password" required>
                            </label>
                            <label>
                                Konfirmasi Password
                                <input type="password" name="password_confirmation" required>
                            </label>
                            <button type="submit" class="btn btn-primary">Daftar</button>
                            <div class="auth-helper">
                                Sudah punya akun?
                                <label class="switch-link" for="auth-login">Login di sini</label>
                            </div>
                        </form>
                    </div>
                @endauth
            </details>
        </nav>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <section class="hero">
            <div class="hero-content">
                <div>
                    <span class="weather-mark">☼</span>
                    <h1>{{ $featured ? $featured['city'] : 'Cuaca Jawa Timur' }}</h1>
                    <p>
                        {{ $featured ? $featured['condition'] : 'Cari daerah untuk melihat cuaca.' }}
                        @if ($featured && !is_null($featured['temperature']))
                            Suhu saat ini {{ number_format($featured['temperature'], 1) }}&deg;C.
                        @endif
                    </p>
                </div>
                <div class="hero-time">
                    <div>{{ $generatedAt->format('H:i') }} WIB</div>
                    <div>{{ $generatedAt->translatedFormat('l, d M Y') }}</div>
                </div>
            </div>
        </section>

        <section class="stats" aria-label="Ringkasan cuaca">
            <div class="stat-card">
                <span>Daerah tampil</span>
                <strong>{{ count($weatherByCity) }}</strong>
            </div>
            <div class="stat-card">
                <span>Rata-rata kelembapan</span>
                <strong>{{ is_null($totalHumidity) ? '-' : number_format($totalHumidity, 0).'%' }}</strong>
            </div>
            <div class="stat-card">
                <span>Rata-rata angin</span>
                <strong>{{ is_null($totalWind) ? '-' : number_format($totalWind, 1).' km/jam' }}</strong>
            </div>
            <div class="stat-card">
                <span>Kritik terkirim</span>
                <strong>{{ $activeComments }}</strong>
            </div>
        </section>

        <div class="section-head">
            <div>
                <h2>Cuaca Setiap Daerah</h2>
                <p>Pilih daerah, baca kondisi, lalu kirim komentar kritik pada kartu yang sesuai.</p>
            </div>
            <div class="updated">Diperbarui {{ $generatedAt->format('d M Y H:i:s') }} WIB</div>
        </div>

        <section class="weather-grid">
            @forelse ($weatherByCity as $cityWeather)
                @php
                    $cityComments = $commentsByCity->get($cityWeather['city'], collect());
                @endphp
                <article class="city-card">
                    <div class="city-top">
                        <div>
                            <h3>{{ $cityWeather['city'] }}</h3>
                            <span class="chip">{{ $cityWeather['condition'] }}</span>
                        </div>
                        <div class="chip">
                            @if (!is_null($cityWeather['temperature']))
                                {{ number_format($cityWeather['temperature'], 1) }}&deg;C
                            @else
                                -
                            @endif
                        </div>
                    </div>

                    <div class="city-metrics">
                        <div class="metric">
                            <span>Kelembapan</span>
                            <strong>{{ is_null($cityWeather['humidity']) ? '-' : number_format($cityWeather['humidity'], 0).'%' }}</strong>
                        </div>
                        <div class="metric">
                            <span>Angin</span>
                            <strong>{{ is_null($cityWeather['wind']) ? '-' : number_format($cityWeather['wind'], 1).' km/jam' }}</strong>
                        </div>
                        <div class="metric">
                            <span>Observasi</span>
                            <strong>
                                @if ($cityWeather['observed_at'])
                                    {{ \Illuminate\Support\Carbon::parse($cityWeather['observed_at'])->format('H:i') }} WIB
                                @else
                                    -
                                @endif
                            </strong>
                        </div>
                    </div>

                    <div class="comment-area">
                        @auth
                            <form class="comment-box" method="POST" action="{{ route('comments.store') }}">
                                @csrf
                                <input type="hidden" name="city" value="{{ $cityWeather['city'] }}">
                                <div class="comment-head">
                                    <h3>Komentar untuk {{ $cityWeather['city'] }}</h3>
                                    <span class="comment-count">{{ $cityComments->count() }} komentar</span>
                                </div>
                                <label>
                                    Tulis komentar kritik
                                    <textarea name="body" placeholder="Tulis kritik atau catatan cuaca daerah ini..." required>{{ old('city') === $cityWeather['city'] ? old('body') : '' }}</textarea>
                                </label>
                                <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                            </form>
                        @else
                            <div class="comment-box comment-locked">
                                <div class="comment-head">
                                    <h3>Komentar untuk {{ $cityWeather['city'] }}</h3>
                                    <span class="comment-count">{{ $cityComments->count() }} komentar</span>
                                </div>
                                <p>Login dulu untuk mengirim komentar kritik. Kalau belum punya akun, pilih opsi <strong>buat akun di sini</strong> di menu akun.</p>
                                <a class="btn btn-primary" href="#akun" onclick="document.getElementById('akun').open = true">Login dulu</a>
                            </div>
                        @endauth

                        <div class="comment-list">
                            @forelse ($cityComments as $comment)
                                <article class="comment-item">
                                    <div class="comment-meta">
                                        <div>
                                            <strong>{{ $comment->user->name }}</strong><br>
                                            <span>{{ $comment->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                                        </div>
                                        @auth
                                            @if ($comment->user_id === auth()->id())
                                                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </form>
                                            @endif
                                        @endauth
                                    </div>
                                    <div class="comment-body">{{ $comment->body }}</div>
                                </article>
                            @empty
                                <p class="empty">Belum ada kritik untuk daerah ini.</p>
                            @endforelse
                        </div>
                    </div>
                </article>
            @empty
                <div class="no-results">
                    Daerah "{{ $search }}" tidak ditemukan. Coba cari Surabaya, Malang, Kediri, Madiun, Jember, Banyuwangi, Probolinggo, atau Pasuruan.
                </div>
            @endforelse
        </section>
    </main>
</body>
</html>
