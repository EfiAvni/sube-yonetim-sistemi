<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $page_title ?? 'Panel' }} — MÜSİAD</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<style>
:root {
  --ink: #0f0f0f;
  --paper: #f5f0e8;
  --paper-dark: #ece7dd;
  --gold: #c9a84c;
  --gold-light: #e8d5a3;
  --gold-dim: rgba(201,168,76,0.15);
  --crimson: #8b1a1a;
  --success: #1a6b3a;
  --muted: #6b6459;
  --border: #d4cec4;
  --white: #ffffff;
  --sidebar-w: 240px;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body { height: 100%; }
body {
  font-family: 'DM Sans', sans-serif;
  background: var(--paper);
  color: var(--ink);
  display: flex;
  min-height: 100vh;
}

/* ── SIDEBAR ── */
.sidebar {
  width: var(--sidebar-w);
  background: var(--ink);
  min-height: 100vh;
  position: fixed;
  left: 0; top: 0; bottom: 0;
  display: flex;
  flex-direction: column;
  z-index: 100;
}
.sidebar-brand {
  padding: 28px 24px 20px;
  border-bottom: 1px solid rgba(255,255,255,0.06);
}
.sidebar-brand .logo {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--gold);
  letter-spacing: -0.01em;
}
.sidebar-brand .birim-badge {
  display: inline-block;
  margin-top: 6px;
  font-size: 0.7rem;
  font-weight: 600;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.4);
  background: rgba(255,255,255,0.06);
  padding: 3px 8px;
  border-radius: 2px;
}
.sidebar-nav {
  flex: 1;
  padding: 16px 0;
  overflow-y: auto;
}
.nav-section {
  padding: 8px 16px 4px;
  font-size: 0.65rem;
  font-weight: 600;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.25);
}
.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 24px;
  font-size: 0.875rem;
  font-weight: 400;
  color: rgba(255,255,255,0.55);
  text-decoration: none;
  transition: color 0.15s, background 0.15s;
  position: relative;
}
.nav-item:hover { color: rgba(255,255,255,0.9); background: rgba(255,255,255,0.04); }
.nav-item.active {
  color: var(--gold);
  background: rgba(201,168,76,0.08);
  font-weight: 500;
}
.nav-item.active::before {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 3px;
  background: var(--gold);
}
.nav-icon { font-size: 1rem; width: 20px; text-align: center; flex-shrink: 0; }
.sidebar-footer {
  padding: 16px 24px;
  border-top: 1px solid rgba(255,255,255,0.06);
}
.btn-cikis {
  display: block;
  width: 100%;
  padding: 9px 12px;
  background: rgba(255,255,255,0.05);
  color: rgba(255,255,255,0.4);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 3px;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.8rem;
  text-align: center;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.15s;
}
.btn-cikis:hover { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.7); }

/* ── ANA İÇERİK ── */
.main {
  margin-left: var(--sidebar-w);
  flex: 1;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.topbar {
  background: var(--white);
  border-bottom: 1px solid var(--border);
  padding: 18px 36px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 50;
}
.topbar-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--ink);
  letter-spacing: -0.01em;
}
.topbar-meta {
  font-size: 0.8rem;
  color: var(--muted);
}
.content {
  padding: 36px;
  flex: 1;
}

/* ── FLASH ── */
.flash {
  padding: 13px 18px;
  border-radius: 3px;
  font-size: 0.875rem;
  margin-bottom: 24px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.flash-success { background: rgba(26,107,58,0.08); border: 1px solid rgba(26,107,58,0.2); color: var(--success); }
.flash-error   { background: rgba(139,26,26,0.08); border: 1px solid rgba(139,26,26,0.2); color: var(--crimson); }
.flash-info    { background: var(--gold-dim); border: 1px solid var(--gold-light); color: #7a5a20; }

/* ── ORTAK BİLEŞENLER ── */
.card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 4px;
  padding: 28px;
  margin-bottom: 24px;
}
.card-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 20px;
  padding-bottom: 14px;
  border-bottom: 1px solid var(--border);
}
.btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 10px 20px;
  border-radius: 3px;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  border: none;
  text-decoration: none;
  transition: all 0.15s;
}
.btn-primary { background: var(--ink); color: var(--white); }
.btn-primary:hover { background: #2a2a2a; }
.btn-gold { background: var(--gold); color: var(--white); }
.btn-gold:hover { background: #b8963e; }
.btn-outline { background: transparent; color: var(--ink); border: 1.5px solid var(--border); }
.btn-outline:hover { border-color: var(--ink); }
.btn-danger { background: var(--crimson); color: var(--white); }
.btn-danger:hover { background: #6b1414; }
.btn-sm { padding: 7px 14px; font-size: 0.8rem; }

table { width: 100%; border-collapse: collapse; }
th {
  text-align: left;
  font-size: 0.72rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--muted);
  padding: 10px 14px;
  border-bottom: 2px solid var(--border);
  white-space: nowrap;
}
td {
  padding: 12px 14px;
  border-bottom: 1px solid var(--paper-dark);
  font-size: 0.875rem;
  vertical-align: middle;
}
tr:last-child td { border-bottom: none; }
tr:hover td { background: var(--paper); }

.badge {
  display: inline-block;
  padding: 3px 9px;
  border-radius: 2px;
  font-size: 0.72rem;
  font-weight: 600;
  letter-spacing: 0.05em;
}
.badge-gold { background: var(--gold-dim); color: #7a5a20; }
.badge-green { background: rgba(26,107,58,0.1); color: var(--success); }
.badge-red { background: rgba(139,26,26,0.1); color: var(--crimson); }
.badge-gray { background: var(--paper-dark); color: var(--muted); }

input[type="text"], input[type="number"], input[type="password"], select, textarea {
  width: 100%;
  padding: 10px 14px;
  border: 1.5px solid var(--border);
  border-radius: 3px;
  background: var(--white);
  font-family: 'DM Sans', sans-serif;
  font-size: 0.9rem;
  color: var(--ink);
  outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}
input:focus, select:focus, textarea:focus {
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(201,168,76,0.1);
}
select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%236b6459' d='M5 6L0 0h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; }
label.form-label { display: block; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--muted); margin-bottom: 6px; }
.form-group { margin-bottom: 20px; }

.stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
.stat-card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: 4px;
  padding: 22px 24px;
}
.stat-label { font-size: 0.72rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
.stat-value { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--ink); }
.stat-sub { font-size: 0.78rem; color: var(--muted); margin-top: 4px; }
</style>
@yield('styles')
</head>
<body>

<script>
// Tüm same-origin POST/PUT/PATCH/DELETE fetch çağrılarına otomatik CSRF token ekler.
(function () {
  var meta = document.querySelector('meta[name="csrf-token"]');
  var token = meta ? meta.getAttribute('content') : null;
  if (!token || !window.fetch) return;
  var origFetch = window.fetch.bind(window);
  window.fetch = function (input, init) {
    init = init || {};
    var method = (init.method || (input instanceof Request ? input.method : 'GET') || 'GET').toUpperCase();
    var url = typeof input === 'string' ? input : (input instanceof Request ? input.url : String(input));
    var sameOrigin = url.indexOf('/') === 0 || url.indexOf(window.location.origin) === 0;
    if (sameOrigin && method !== 'GET' && method !== 'HEAD') {
      var headers = new Headers(init.headers || (input instanceof Request ? input.headers : undefined));
      if (!headers.has('X-CSRF-TOKEN')) headers.set('X-CSRF-TOKEN', token);
      init = Object.assign({}, init, { headers: headers });
    }
    return origFetch(input, init);
  };
})();
</script>

@php
$birim_label = config('birimler.labels')[session('birim')] ?? '';
$current_route = request()->route()->getName();
@endphp

<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="logo">MÜSİAD</div>
    <span class="birim-badge">{{ $birim_label }}</span>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Yönetim</div>
    <a href="{{ route('dashboard') }}" class="nav-item {{ $current_route == 'dashboard' ? 'active' : '' }}">
      <span class="nav-icon">⊞</span> Ana Sayfa
    </a>
    <a href="{{ route('puanlama') }}" class="nav-item {{ $current_route == 'puanlama' ? 'active' : '' }}">
      <span class="nav-icon">✎</span> Puanlama
    </a>
    <a href="{{ route('raporlar') }}" class="nav-item {{ $current_route == 'raporlar' ? 'active' : '' }}">
      <span class="nav-icon">📊</span> Raporlar
    </a>
    <a href="{{ route('subeler') }}" class="nav-item {{ $current_route == 'subeler' ? 'active' : '' }}">
      <span class="nav-icon">◉</span> Şubeler
    </a>
    <a href="{{ route('kategoriler') }}" class="nav-item {{ $current_route == 'kategoriler' ? 'active' : '' }}">
      <span class="nav-icon">⊟</span> Kategoriler
    </a>
  </nav>
  <div class="sidebar-footer">
    <a href="{{ route('logout') }}" class="btn-cikis">← Çıkış Yap</a>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <div class="topbar-title">{{ $page_title ?? '' }}</div>
    <div class="topbar-meta">{{ date('d.m.Y') }} · {{ $birim_label }}</div>
  </div>
  <div class="content">
    @if(session('success'))
      <div class="flash flash-success">
        ✓ {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="flash flash-error">
        ⚠ {{ session('error') }}
      </div>
    @endif
    @if(session('info'))
      <div class="flash flash-info">
        ℹ {{ session('info') }}
      </div>
    @endif

    @yield('content')
  </div>
</main>
@yield('scripts')
</body>
</html>
