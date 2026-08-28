<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Test Feature Flag — Card</title>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    :root { --bg: #f8fafc; --card: #ffffff; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
    .dark { --bg: #0f172a; --card: #1e293b; --text: #f1f5f9; --muted: #94a3b8; --border: #334155; }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; padding: 2rem; }
    .container { max-width: 960px; margin: 0 auto; }
    h1 { font-size: 1.6rem; margin-bottom: .3rem; display: flex; align-items: center; gap: .5rem; }
    .sub { color: var(--muted); margin-bottom: 2rem; font-size: .95rem; }
    .row { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem 1.75rem; transition: all .3s; }
    .card .icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
    .card h2 { font-size: 1.1rem; margin-bottom: .5rem; }
    .card p { color: var(--muted); font-size: .9rem; line-height: 1.6; }
    .card code { background: var(--bg); padding: .1rem .4rem; border-radius: 4px; font-size: .85em; }
    .c1 .icon { background: #dcfce7; color: #16a34a; }
    .c2 .icon { background: #dbeafe; color: #2563eb; }
    .card.c2 { border-color: #2563eb; box-shadow: 0 0 0 1px #2563eb33; }
    .badge { display: inline-flex; align-items: center; gap: .35rem; font-size: .72rem; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; padding: .25rem .6rem; border-radius: 99px; margin-bottom: .75rem; }
    .b-always { background: #dcfce7; color: #166534; }
    .b-flag   { background: #dbeafe; color: #1e40af; }
    form { display: inline; }
    button { border: none; border-radius: 8px; padding: .55rem 1.2rem; font-size: .85rem; font-weight: 600; cursor: pointer; transition: .2s; display: inline-flex; align-items: center; gap: .45rem; }
    .btn-on  { background: #16a34a; color: #fff; }
    .btn-off { background: #dc2626; color: #fff; }
    .link { color: var(--muted); font-size: .9rem; }
    .tip { margin-top: 2rem; padding: 1rem; border-left: 4px solid #f59e0b; background: var(--card); font-size: .85rem; color: var(--muted); display: flex; gap: .6rem; align-items: flex-start; }
    .tip code { background: var(--bg); padding: .1rem .4rem; border-radius: 4px; font-size: .85em; }
    svg.lucide { width: 1.1em; height: 1.1em; flex-shrink: 0; }
    h1 svg.lucide { width: 1.4rem; height: 1.4rem; color: #ef4444; }
    .icon svg.lucide { width: 1.4rem; height: 1.4rem; }
    button svg.lucide { width: 1em; height: 1em; }
</style>
</head>
<body>
<div class="container">
    <h1><i data-lucide="flask-conical"></i> Halaman Test: /test</h1>
    <p class="sub">Dua card <code>col-md-6</code> — card kiri selalu tampil, card kanan dilindungi feature flag <code>test-card</code>. <a class="link" href="/">← kembali ke demo utama</a></p>

    <div class="row">
        {{-- Card 1: TANPA feature flag — selalu muncul --}}
        <div class="card c1">
            <span class="badge b-always"><i data-lucide="eye"></i>Tanpa Feature Flag</span>
            <div class="icon"><i data-lucide="package"></i></div>
            <h2>Card 1 — Selalu Tampil</h2>
            <p>
                Card ini <b>tidak</b> dilindungi feature flag. Ia dirender langsung di Blade tanpa kondisi apa pun,
                sehingga selalu terlihat oleh semua visitor sejak halaman dibuka.
            </p>
        </div>

        {{-- Card 2: DI BALIK feature flag — hanya muncul jika 'test-card' aktif --}}
        @feature('test-card')
            <div class="card c2">
                <span class="badge b-flag"><i data-lucide="flag"></i>Feature Flag: test-card</span>
                <div class="icon"><i data-lucide="sparkles"></i></div>
                <h2>Card 2 — Dilindungi Flag</h2>
                <p>
                    Card ini berada di dalam directive <code>@@feature('test-card')</code>.
                    Saat flag nonaktif, blok HTML ini sama sekali tidak dirender ke browser.
                    Anda melihatnya sekarang karena flag <b>test-card</b> dalam kondisi <b>AKTIF</b>.
                </p>
            </div>
        @endfeature
    </div>

    <!-- {{-- Kontrol untuk mengaktifkan/mematikan card 2 --}} -->
    <!-- @feature('test-card')
        <form method="POST" action="/flags/test-card/deactivate">@csrf<button class="btn-off"><i data-lucide="power-off"></i>Deactivate test-card</button></form>
    @else
        <form method="POST" action="/flags/test-card/activate">@csrf<button class="btn-on"><i data-lucide="power"></i>Aktifkan Card 2 (test-card)</button></form>
    @endfeature -->

    <!-- <div class="tip">
        <i data-lucide="terminal"></i>
        <span>
            <b>Aktivasi via SSH/server (tanpa browser):</b><br>
            <code>php artisan tinker</code> lalu jalankan
            <code>Feature::activateForEveryone('test-card');</code> — refresh halaman ini dan card kanan akan muncul.
            Untuk mematikan: <code>Feature::deactivateForEveryone('test-card');</code>
        </span>
    </div> -->
</div>
<script>lucide.createIcons();</script>
</body>
</html>
