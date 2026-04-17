<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suhu Jawa Timur</title>
    <style>
        :root {
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #122031;
            --muted: #5f6f82;
            --line: #dfe7f1;
            --accent: #0077b6;
            --accent-2: #00b4d8;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 20% 20%, rgba(0, 180, 216, 0.17), transparent 40%),
                radial-gradient(circle at 80% 10%, rgba(0, 119, 182, 0.2), transparent 35%),
                var(--bg);
            min-height: 100vh;
        }
        .container {
            width: min(980px, 94%);
            margin: 42px auto;
        }
        .panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(7, 30, 64, 0.08);
            overflow: hidden;
        }
        .header {
            padding: 24px 24px 14px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(110deg, rgba(0, 119, 182, 0.08), rgba(0, 180, 216, 0.03));
        }
        h1 {
            margin: 0;
            font-size: 1.65rem;
            letter-spacing: 0.3px;
        }
        p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 0.95rem;
        }
        .table-wrap {
            overflow-x: auto;
            padding: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }
        thead th {
            text-align: left;
            font-size: 0.83rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--muted);
            padding: 14px 24px;
            background: #f9fcff;
        }
        tbody td {
            padding: 14px 24px;
            border-top: 1px solid var(--line);
            font-size: 0.95rem;
        }
        tbody tr:hover {
            background: #f7fcff;
        }
        .temp {
            color: var(--accent);
            font-weight: 700;
            font-size: 1.1rem;
        }
        .chip {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid rgba(0, 119, 182, 0.25);
            background: rgba(0, 119, 182, 0.08);
            color: #0a4a77;
            font-size: 0.82rem;
            font-weight: 600;
        }
        .na {
            color: #9aa9ba;
        }
        .footer {
            padding: 14px 24px 18px;
            color: var(--muted);
            font-size: 0.86rem;
            border-top: 1px solid var(--line);
        }

        @media (max-width: 760px) {
            .container { margin: 22px auto; }
            .header { padding: 20px 16px 12px; }
            h1 { font-size: 1.35rem; }
            p { font-size: 0.9rem; }
            thead th, tbody td { padding: 12px 14px; }
        }
    </style>
</head>
<body>
    <main class="container">
        <section class="panel">
            <header class="header">
                <h1>Monitoring Suhu Jawa Timur</h1>
                <p>Data realtime dari Open-Meteo untuk beberapa kota di Jawa Timur.</p>
            </header>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kota</th>
                            <th>Kondisi</th>
                            <th>Suhu</th>
                            <th>Kelembapan</th>
                            <th>Angin</th>
                            <th>Waktu Pengamatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($weatherByCity as $cityWeather)
                            <tr>
                                <td>{{ $cityWeather['city'] }}</td>
                                <td><span class="chip">{{ $cityWeather['condition'] }}</span></td>
                                <td>
                                    @if (!is_null($cityWeather['temperature']))
                                        <span class="temp">{{ number_format($cityWeather['temperature'], 1) }}&deg;C</span>
                                    @else
                                        <span class="na">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!is_null($cityWeather['humidity']))
                                        {{ number_format($cityWeather['humidity'], 0) }}%
                                    @else
                                        <span class="na">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!is_null($cityWeather['wind']))
                                        {{ number_format($cityWeather['wind'], 1) }} km/jam
                                    @else
                                        <span class="na">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($cityWeather['observed_at'])
                                        {{ \Illuminate\Support\Carbon::parse($cityWeather['observed_at'])->format('d M Y H:i') }} WIB
                                    @else
                                        <span class="na">Tidak ada data</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <footer class="footer">
                Diperbarui pada: {{ $generatedAt->format('d M Y H:i:s') }} WIB
            </footer>
        </section>
    </main>
</body>
</html>
