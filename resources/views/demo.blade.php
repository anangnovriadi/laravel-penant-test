<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Demo Laravel Pennant</title>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    :root { --bg: #f8fafc; --card: #ffffff; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
    .dark { --bg: #0f172a; --card: #1e293b; --text: #f1f5f9; --muted: #94a3b8; --border: #334155; }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; padding: 2rem; transition: all .3s; }
    .container { max-width: 860px; margin: 0 auto; }
    h1 { font-size: 1.6rem; margin-bottom: .3rem; display: flex; align-items: center; gap: .5rem; }
    .sub { color: var(--muted); margin-bottom: 2rem; font-size: .95rem; display: flex; align-items: center; gap: .4rem; flex-wrap: wrap; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.25rem 1.5rem; margin-bottom: 1rem; transition: all .3s; }
    .row { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
    .fhead { display: flex; align-items: center; gap: .6rem; }
    .fname { font-family: ui-monospace, monospace; font-weight: 600; font-size: 1.05rem; }
    .ftype { color: var(--muted); font-size: .8rem; }
    .val { font-size: .9rem; margin-top: .6rem; padding: .4rem .7rem; border-radius: 6px; display: inline-flex; align-items: center; gap: .4rem; }
    .on  { background: #dcfce7; color: #166534; }
    .off { background: #fee2e2; color: #991b1b; }
    .str { background: #dbeafe; color: #1e40af; }
    .dark .on  { background: #14532d; color: #86efac; }
    .dark .off { background: #7f1d1d; color: #fca5a5; }
    .dark .str { background: #1e3a8a; color: #93c5fd; }
    form { display: inline; }
    button { border: none; border-radius: 8px; padding: .5rem 1.1rem; font-size: .85rem; font-weight: 600; cursor: pointer; transition: .2s; display: inline-flex; align-items: center; gap: .45rem; }
    .btn-on  { background: #16a34a; color: #fff; }
    .btn-off { background: #dc2626; color: #fff; }
    .btn-reset { background: transparent; color: var(--muted); border: 1px solid var(--border); margin-top: 1.5rem; }
    button:hover { opacity: .85; }
    .tip { margin-top: 2rem; padding: 1rem; border-left: 4px solid #f59e0b; background: var(--card); font-size: .85rem; color: var(--muted); display: flex; gap: .6rem; align-items: flex-start; }
    code { background: var(--bg); padding: .1rem .4rem; border-radius: 4px; font-size: .85em; }
    svg.lucide { width: 1.1em; height: 1.1em; flex-shrink: 0; }
    h1 svg.lucide { width: 1.4rem; height: 1.4rem; color: #ef4444; }
    .fhead svg.lucide { width: 1.25rem; height: 1.25rem; color: var(--muted); }
    .val svg.lucide { width: 1em; height: 1em; }
</style>
</head>
<body class="{{ $dark ? 'dark' : '' }}">
<div class="container">
    <h1><i data-lucide="flag"></i> Demo Laravel Pennant</h1>
    <p class="sub">
        <i data-lucide="server"></i>
        Server: {{ request()->getHost() }} &middot; nilai flag tersimpan di tabel <code>features</code> (SQLite) — persist antar request
    </p>

    @foreach ($flags as $name => $info)
        <div class="card">
            <div class="row">
                <div class="fhead">
                    @if ($name === 'dark-mode')
                        <i data-lucide="moon"></i>
                    @elseif ($name === 'announcement')
                        <i data-lucide="megaphone"></i>
                    @else
                        <i data-lucide="layout-dashboard"></i>
                    @endif
                    <span>
                        <span class="fname">{{ $name }}</span>
                        <span class="ftype"> — {{ $info['type'] }}</span>
                    </span>
                </div>
                <div>
                    @if ($info['value'])
                        <form method="POST" action="/flags/{{ $name }}/deactivate">@csrf<button class="btn-off"><i data-lucide="power-off"></i>Deactivate</button></form>
                    @else
                        <form method="POST" action="/flags/{{ $name }}/activate">@csrf<button class="btn-on"><i data-lucide="power"></i>Activate</button></form>
                    @endif
                </div>
            </div>
            <div>
                @if ($info['type'] === 'rich value (string)' && $info['value'])
                    <span class="val str"><i data-lucide="file-text"></i>{{ $info['value'] }}</span>
                @elseif ($info['value'])
                    <span class="val on"><i data-lucide="circle-check"></i>AKTIF</span>
                @else
                    <span class="val off"><i data-lucide="circle-x"></i>NONAKTIF</span>
                @endif
            </div>
        </div>
    @endforeach

    @feature('announcement')
        <div class="card"><i data-lucide="megaphone"></i> {{ Feature::value('announcement') }}</div>
    @endfeature

    <div class="tip">
        <i data-lucide="lightbulb"></i>
        <span>
            <b>Contoh nyata:</b> flag <code>dark-mode</code> benar-benar mengubah tema halaman ini via directive Blade
            <code>@@feature</code>. Flag <code>new-dashboard</code> pakai <code>Lottery::odds(0.5)</code> — tekan reset lalu refresh beberapa kali untuk lihat hasil acak.
        </span>
    </div>

    <form method="POST" action="/flags/reset">@csrf<button class="btn-reset"><i data-lucide="rotate-ccw"></i>Reset semua flag (purge)</button></form>
</div>
<script>lucide.createIcons();</script>
</body>
</html>
