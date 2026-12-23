<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') | Admin Puskesmas Bagendit</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--hijau:#066b4a;--gelap:#0d2b20;--mint:#eaf6f0;--garis:#d7e8df;--kuning:#f2c94c}
*{box-sizing:border-box}
body{margin:0;font:15px/1.6 'Plus Jakarta Sans',sans-serif;color:var(--gelap);background:var(--mint)}
a{color:var(--hijau)}
.wrap{display:flex;min-height:100vh}
aside{width:230px;background:var(--gelap);padding:24px 16px}
aside b{display:block;color:var(--kuning);margin:0 12px 20px}
aside a{display:block;color:#fff;text-decoration:none;padding:9px 12px;border-radius:10px}
aside a.on,aside a:hover{background:var(--hijau)}
main{flex:1;padding:32px;min-width:0}
h1{font-size:30px;font-weight:800;letter-spacing:-.02em;margin:0 0 20px}
.card{background:#fff;border:1px solid var(--garis);border-radius:18px;padding:22px;margin-bottom:18px;overflow-x:auto}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px}
.num{font-size:34px;font-weight:800;color:var(--hijau);display:block}
table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:10px;border-bottom:1px solid var(--garis)}
label{display:block;font-weight:600;margin:12px 0 4px}
input:not([type=checkbox]),textarea{width:100%;padding:10px 12px;border:1px solid var(--garis);border-radius:10px;font:inherit}
.btn{display:inline-block;border:0;border-radius:30px;background:var(--hijau);color:#fff;padding:10px 20px;font:600 14px 'Plus Jakarta Sans',sans-serif;text-decoration:none;cursor:pointer}
.link{background:none;border:0;color:#b3261e;font:inherit;cursor:pointer}
.ok{background:#d5f0e2}.err{color:#b3261e}
.bar{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px}.bar form{flex:1}
@media(max-width:720px){.wrap{display:block}aside{width:auto}aside a{display:inline-block}main{padding:18px}}
</style>
</head>
<body>
<div class="wrap">
@auth
<aside>
  <b>UPT Puskesmas Bagendit</b>
  <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])>Dashboard</a>
  @foreach (\App\Models\Content::TYPES as $key => $label)
    <a href="{{ route('admin.content.index', $key) }}" @class(['on' => request()->route('type') === $key])>{{ $label }}</a>
  @endforeach
  <a href="{{ route('admin.settings') }}" @class(['on' => request()->routeIs('admin.settings')])>Pengaturan</a>
  <form method="post" action="{{ route('logout') }}">@csrf <button class="btn" style="margin-top:20px">Keluar</button></form>
</aside>
@endauth
<main>
  @if (session('ok'))<div class="card ok">{{ session('ok') }}</div>@endif
  @if ($errors->any())<div class="card err">{{ $errors->first() }}</div>@endif
  @yield('content')
</main>
</div>
</body>
</html>
