<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Giriş — MÜSİAD Şube Değerlendirme</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --ink: #0f0f0f;
      --paper: #f5f0e8;
      --gold: #c9a84c;
      --gold-light: #e8d5a3;
      --crimson: #8b1a1a;
      --muted: #6b6459;
      --border: #d4cec4;
      --white: #ffffff;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--ink);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    body::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 20% 50%, rgba(201, 168, 76, 0.08) 0%, transparent 60%),
        radial-gradient(ellipse 60% 80% at 80% 30%, rgba(139, 26, 26, 0.06) 0%, transparent 60%);
      pointer-events: none;
    }
    body::after {
      content: 'MÜSİAD';
      position: absolute;
      font-family: 'Playfair Display', serif;
      font-size: 28vw;
      font-weight: 900;
      color: rgba(255, 255, 255, 0.015);
      letter-spacing: -0.05em;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      pointer-events: none;
      white-space: nowrap;
    }
    .login-wrap {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 340px 420px;
      min-height: 520px;
      border-radius: 4px;
      overflow: hidden;
      box-shadow: 0 40px 100px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(201, 168, 76, 0.2);
    }
    .login-brand {
      background: var(--gold);
      background: linear-gradient(160deg, #c9a84c 0%, #a07830 60%, #7a5a20 100%);
      padding: 56px 44px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }
    .login-brand::before {
      content: '';
      position: absolute;
      width: 400px;
      height: 400px;
      border: 60px solid rgba(255, 255, 255, 0.06);
      border-radius: 50%;
      bottom: -150px;
      right: -150px;
    }
    .login-brand::after {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      border: 40px solid rgba(255, 255, 255, 0.06);
      border-radius: 50%;
      top: -60px;
      left: -60px;
    }
    .brand-logo {
      font-family: 'Playfair Display', serif;
      font-weight: 900;
      font-size: 2.6rem;
      color: var(--white);
      letter-spacing: -0.02em;
      line-height: 1;
      position: relative;
      z-index: 1;
    }
    .brand-logo span {
      display: block;
      font-size: 0.9rem;
      font-family: 'DM Sans', sans-serif;
      font-weight: 400;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.7);
      margin-top: 6px;
    }
    .brand-tagline {
      position: relative;
      z-index: 1;
    }
    .brand-tagline p {
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.6);
      line-height: 1.7;
      font-weight: 300;
    }
    .brand-tagline strong {
      display: block;
      color: rgba(255, 255, 255, 0.9);
      font-size: 1.05rem;
      font-weight: 600;
      margin-bottom: 8px;
    }
    .login-form-panel {
      background: var(--paper);
      padding: 56px 48px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .form-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.9rem;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 8px;
      letter-spacing: -0.02em;
    }
    .form-subtitle {
      font-size: 0.875rem;
      color: var(--muted);
      margin-bottom: 40px;
      font-weight: 400;
    }
    .form-group {
      margin-bottom: 24px;
    }
    label {
      display: block;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 8px;
    }
    select, input[type="password"] {
      width: 100%;
      padding: 13px 16px;
      border: 1.5px solid var(--border);
      border-radius: 3px;
      background: var(--white);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.95rem;
      color: var(--ink);
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      appearance: none;
    }
    select {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%236b6459' d='M6 8L0 0h12z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 16px center;
      cursor: pointer;
    }
    select:focus, input[type="password"]:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.12);
    }
    .btn-login {
      width: 100%;
      padding: 14px;
      background: var(--ink);
      color: var(--white);
      border: none;
      border-radius: 3px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      transition: background 0.2s, transform 0.1s;
      margin-top: 8px;
    }
    .btn-login:hover { background: #2a2a2a; }
    .btn-login:active { transform: scale(0.99); }
    .error-msg {
      background: rgba(139, 26, 26, 0.08);
      border: 1px solid rgba(139, 26, 26, 0.2);
      color: var(--crimson);
      padding: 12px 16px;
      border-radius: 3px;
      font-size: 0.875rem;
      margin-bottom: 20px;
    }
    .version-note {
      margin-top: 32px;
      padding-top: 20px;
      border-top: 1px solid var(--border);
      font-size: 0.75rem;
      color: var(--border);
      text-align: center;
    }
    @media (max-width: 780px) {
      .login-wrap { grid-template-columns: 1fr; }
      .login-brand { display: none; }
      .login-form-panel { padding: 48px 32px; }
    }
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-brand">
      <div class="brand-logo">MÜSİAD<span>Türkiye</span></div>
      <div class="brand-tagline">
        <strong>Şube Değerlendirme Sistemi</strong>
        <p>81 şubenin faaliyet verilerini merkezi olarak toplayın, puanlayın ve analiz edin.</p>
      </div>
    </div>
    <div class="login-form-panel">
      <h1 class="form-title">Giriş Yap</h1>
      <p class="form-subtitle">Biriminizi seçin ve şifrenizi girin.</p>
      @if(session('error'))
        <div class="error-msg">⚠ {{ session('error') }}</div>
      @endif
      @if(session('info'))
        <div class="error-msg" style="background:rgba(201,168,76,0.1);border-color:var(--gold-light);color:#7a5a20;">ℹ {{ session('info') }}</div>
      @endif
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
          <label for="birim">Birim</label>
          <select name="birim" id="birim" required>
            <option value="">— Birim seçin —</option>
            @foreach(config('birimler.labels') as $kod => $ad)
              <option value="{{ $kod }}" {{ old('birim') === $kod ? 'selected' : '' }}>{{ $ad }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="sifre">Şifre</label>
          <input type="password" name="sifre" id="sifre" placeholder="••••••••••" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn-login">Sisteme Giriş Yap →</button>
      </form>
      <div class="version-note">v1.0.0 · MÜSİAD Şube Değerlendirme Sistemi</div>
    </div>
  </div>
</body>
</html>
