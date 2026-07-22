@extends('layouts.app', ['page_title' => 'Ana Sayfa'])

@section('styles')
<style>
/* KPI KARTLAR */
.kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
@media (max-width: 1100px) { .kpi-grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 640px)  { .kpi-grid { grid-template-columns: 1fr; } }

.kpi-kart { background: var(--white); border: 1px solid var(--border); border-radius: 4px; padding: 22px 24px; position: relative; overflow: hidden; }
.kpi-kart::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--gold); }
.kpi-label { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--muted); margin-bottom: 10px; }
.kpi-value { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; color: var(--ink); line-height: 1; }
.kpi-sub { font-size: 0.75rem; color: var(--muted); margin-top: 6px; }
.kpi-kart.gold::before { background: var(--gold); }
.kpi-kart.green::before { background: var(--success); }
.kpi-kart.crimson::before { background: var(--crimson); }

/* AKTİF DÖNEM BANNER */
.aktif-banner { background: var(--ink); border-radius: 4px; padding: 20px 28px; margin-bottom: 28px; display: flex; align-items: center; gap: 28px; color: var(--white); }
.aktif-banner-label { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.45); margin-bottom: 4px; }
.aktif-banner-ad { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--gold); }
.aktif-banner-prog { flex: 1; }
.prog-bar-wrap { background: rgba(255,255,255,0.12); border-radius: 2px; height: 8px; margin-top: 6px; overflow: hidden; }
.prog-bar-fill { height: 100%; background: var(--gold); border-radius: 2px; transition: width 0.4s ease; }
.aktif-banner-aksiyon { display: flex; gap: 10px; flex-shrink: 0; }

/* DÖNEMLER LISTESI */
.donem-list-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
.donem-list-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; }
.donem-form-toggle { cursor: pointer; }

/* YENİ DÖNEM FORMU */
.donem-form-box { background: var(--white); border: 1px solid var(--gold-light); border-radius: 4px; padding: 22px 24px; margin-bottom: 20px; display: none; }
.donem-form-box.open { display: block; }
.donem-form-grid { display: grid; grid-template-columns: 1fr 140px 140px auto; gap: 12px; align-items: end; }
@media (max-width: 900px) { .donem-form-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 700px) { .donem-form-grid { grid-template-columns: 1fr; } }

/* DÖNEM SATIRI */
.donem-satir { background: var(--white); border: 1px solid var(--border); border-radius: 4px; padding: 16px 20px; margin-bottom: 10px; display: grid; grid-template-columns: auto 1fr auto; gap: 20px; align-items: center; transition: border-color 0.15s; }
.donem-satir:hover { border-color: var(--gold-light); }
.donem-durum-badge { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; padding: 4px 10px; border-radius: 2px; white-space: nowrap; }
.durum-acik  { background: rgba(26,107,58,0.1);  color: var(--success); }
.durum-kapali { background: var(--paper-dark);    color: var(--muted); }
.donem-info-ad { font-size: 1rem; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
.donem-info-meta { font-size: 0.75rem; color: var(--muted); margin-bottom: 8px; }
.donem-prog-wrap { background: var(--paper-dark); border-radius: 1px; height: 5px; overflow: hidden; width: 100%; }
.donem-prog-fill { height: 100%; background: var(--gold); border-radius: 1px; }
.donem-aksiyonlar { display: flex; gap: 8px; flex-shrink: 0; }
.bos-msg { background: var(--white); border: 1px solid var(--border); border-radius: 4px; padding: 56px 24px; text-align: center; color: var(--muted); }
.bos-msg-icon { font-size: 2.5rem; margin-bottom: 14px; }
</style>
@endsection

@section('content')

@php
    $aktif_kayitli_sube = $aktif_donem ? ($istatistikler[$aktif_donem->id]['kayitli'] ?? 0) : 0;
    $toplam_sube = $aktif_donem ? ($istatistikler[$aktif_donem->id]['toplam'] ?? 0) : 0;
    $aktif_tamamlanma = $toplam_sube > 0 ? round(($aktif_kayitli_sube / $toplam_sube) * 100) : 0;
@endphp

<!-- KPI KARTLAR -->
<div class="kpi-grid">
  <div class="kpi-kart gold">
    <div class="kpi-label">Aktif Dönem</div>
    <div class="kpi-value" style="font-size:1.3rem;margin-top:4px">
      {{ $aktif_donem ? $aktif_donem->ad : '—' }}
    </div>
    <div class="kpi-sub">{{ $aktif_donem ? 'Durum: ' . $aktif_donem->durum : 'Açık dönem yok' }}</div>
  </div>
  <div class="kpi-kart">
    <div class="kpi-label">Toplam Şube</div>
    <div class="kpi-value">{{ $toplam_sube }}</div>
    <div class="kpi-sub">Sistemde kayıtlı</div>
  </div>
  <div class="kpi-kart green">
    <div class="kpi-label">Kayıtlı Şube</div>
    <div class="kpi-value">{{ $aktif_kayitli_sube }}</div>
    <div class="kpi-sub">Aktif dönemde veri girilmiş</div>
  </div>
  <div class="kpi-kart">
    <div class="kpi-label">Tamamlanma</div>
    <div class="kpi-value">{{ $aktif_tamamlanma }}%</div>
    <div class="kpi-sub">{{ $aktif_kayitli_sube }} / {{ $toplam_sube }} şube</div>
  </div>
</div>

<!-- AKTİF DÖNEM BANNER -->
@if ($aktif_donem)
<div class="aktif-banner">
  <div>
    <div class="aktif-banner-label">Aktif Dönem</div>
    <div class="aktif-banner-ad">{{ $aktif_donem->ad }}</div>
  </div>
  <div class="aktif-banner-prog">
    <div style="font-size:0.75rem;color:rgba(255,255,255,0.55);">
      İlerleme: {{ $aktif_kayitli_sube }} / {{ $toplam_sube }} şube · %{{ $aktif_tamamlanma }}
    </div>
    <div class="prog-bar-wrap">
      <div class="prog-bar-fill" style="width:{{ $aktif_tamamlanma }}%"></div>
    </div>
  </div>
  <div class="aktif-banner-aksiyon">
    <a href="{{ route('puanlama', ['donem' => Str::slug($aktif_donem->ad)]) }}" class="btn btn-gold btn-sm">✎ Puanla</a>
    <a href="{{ route('raporlar', ['donem' => Str::slug($aktif_donem->ad)]) }}" class="btn btn-outline btn-sm" style="color:rgba(255,255,255,0.7);border-color:rgba(255,255,255,0.2)">📊 Rapor</a>
    <a href="{{ route('subeler', ['donem' => Str::slug($aktif_donem->ad)]) }}" class="btn btn-outline btn-sm" style="color:rgba(255,255,255,0.7);border-color:rgba(255,255,255,0.2)">◉ Şubeler</a>
  </div>
</div>
@endif

<!-- DÖNEMLER LİSTESİ BAŞLIĞI -->
<div class="donem-list-header">
  <div class="donem-list-title">Dönemler ({{ count($donemler) }})</div>
  <button class="btn btn-gold btn-sm donem-form-toggle" onclick="toggleForm()">+ Yeni Dönem</button>
</div>

<!-- YENİ DÖNEM FORMU -->
<div class="donem-form-box" id="donem-form-box">
  <div style="font-size:0.75rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--muted);margin-bottom:14px;">Yeni Dönem Oluştur</div>
  <form id="donem-form" onsubmit="createDonem(event)">
    <div class="donem-form-grid">
      <div class="form-group" style="margin:0">
        <label class="form-label">Dönem Adı</label>
        <input type="text" id="donem-adi" placeholder="Örn: 2025 Şube Değerlendirme" required>
      </div>
      <div class="form-group" style="margin:0">
        <label class="form-label">Yıl</label>
        <input type="number" id="donem-yil" value="{{ date('Y') }}" min="2020" max="2050">
      </div>
      <div class="form-group" style="margin:0">
        <label class="form-label">Dönem Tipi</label>
        <select id="donem-tipi" onchange="donemTipiDegistir()" required style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:3px;background:var(--white);font-size:0.85rem;">
          <option value="12">12 Aylık</option>
          <option value="ozel">Özel Aylar</option>
        </select>
      </div>
      <div>
        <button type="submit" class="btn btn-gold" id="donem-create-btn">Oluştur</button>
      </div>
    </div>
    <div id="ozel-aylar-box" style="display:none;margin-top:14px;padding:14px;background:var(--paper-dark);border-radius:3px;">
      <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--muted);margin-bottom:10px;">Ayları Seç</div>
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;">
        @foreach(range(1, 12) as $ay)
        <label style="font-size:0.82rem;display:flex;align-items:center;gap:6px;cursor:pointer;">
          <input type="checkbox" class="ay-checkbox" value="{{ $ay }}"> {{ $ay }}. Ay
        </label>
        @endforeach
      </div>
    </div>
    <div id="donem-msg" style="margin-top:10px;font-size:0.82rem;display:none;"></div>
  </form>
</div>

<!-- DÖNEMLER LİSTESİ -->
@if ($donemler->isEmpty())
<div class="bos-msg">
  <div class="bos-msg-icon">📅</div>
  <p style="margin:0;font-size:0.95rem;">Henüz dönem oluşturulmamış.</p>
  <p style="margin:8px 0 0;font-size:0.82rem;">Sağ üstteki <strong>"+ Yeni Dönem"</strong> butonuna tıkla.</p>
</div>
@else
  @foreach ($donemler as $d)
    @php
      $kayitli = $istatistikler[$d->id]['kayitli'] ?? 0;
      $toplam_donem_sube = $istatistikler[$d->id]['toplam'] ?? 0;
      $prog_pct = $toplam_donem_sube > 0 ? min(100, round($kayitli / $toplam_donem_sube * 100)) : 0;
      $is_acik  = $d->durum === 'AÇIK';
    @endphp
    <div class="donem-satir" id="satir-{{ $d->id }}">
      <div>
        <span class="donem-durum-badge {{ $is_acik ? 'durum-acik' : 'durum-kapali' }}">
          {{ $is_acik ? '● AÇIK' : '○ KAPALI' }}
        </span>
      </div>
      <div>
        <div class="donem-info-ad">{{ $d->ad }}</div>
        <div class="donem-info-meta">
          {{ $d->yil }} · 
          {{ $kayitli }} / {{ $toplam_donem_sube }} şube · %{{ $prog_pct }} tamamlandı
          · Oluşturuldu: {{ $d->created_at->format('d.m.Y') }}
        </div>
        <div class="donem-prog-wrap">
          <div class="donem-prog-fill" style="width:{{ $prog_pct }}%"></div>
        </div>
      </div>
      <div class="donem-aksiyonlar">
        <a href="{{ route('puanlama', ['donem' => Str::slug($d->ad)]) }}" class="btn btn-sm btn-outline">✎ Puanla</a>
        <a href="{{ route('raporlar', ['donem' => Str::slug($d->ad)]) }}" class="btn btn-sm btn-gold">📊 Rapor</a>
        <a href="{{ route('kategoriler', ['donem' => Str::slug($d->ad)]) }}" class="btn btn-sm btn-outline" title="Dönem Kategorileri">⊟ Kategoriler</a>
        <a href="{{ route('subeler', ['donem' => Str::slug($d->ad)]) }}" class="btn btn-sm btn-outline" title="Dönem Şubeler">◉ Şubeler</a>
        <button class="btn btn-sm {{ $is_acik ? 'btn-success' : 'btn-warning' }}" onclick="durumuDegistir('{{ $d->id }}','{{ $is_acik ? 'KAPALI' : 'AÇIK' }}')">
          {{ $is_acik ? '⊙ Kapat' : '⊙ Aç' }}
        </button>
        <button class="btn btn-sm btn-danger" onclick="silDonem('{{ $d->id }}','{{ addslashes($d->ad) }}')">✕</button>
      </div>
    </div>
  @endforeach
@endif

@endsection

@section('scripts')
<script>
function donemTipiDegistir() {
  const tipi = document.getElementById('donem-tipi').value;
  const ozelBox = document.getElementById('ozel-aylar-box');
  ozelBox.style.display = (tipi === 'ozel') ? 'block' : 'none';
}

function toggleForm() {
  const box = document.getElementById('donem-form-box');
  box.classList.toggle('open');
  if (box.classList.contains('open')) {
    document.getElementById('donem-adi').focus();
  }
}

async function createDonem(e) {
  e.preventDefault();
  const ad   = document.getElementById('donem-adi').value.trim();
  const yil  = parseInt(document.getElementById('donem-yil').value);
  const tipi = document.getElementById('donem-tipi').value;

  if (!ad) { alert('Dönem adı gerekli'); return; }

  let secili_aylar = [];
  if (tipi === 'ozel') {
    secili_aylar = Array.from(document.querySelectorAll('.ay-checkbox:checked')).map(cb => parseInt(cb.value));
    if (secili_aylar.length === 0) {
      alert('En az bir ay seçmelisin');
      return;
    }
  }

  const btn = document.getElementById('donem-create-btn');
  btn.disabled = true;
  btn.textContent = 'Oluşturuluyor…';

  const payload = { ad, yil, tipi };
  if (tipi === 'ozel') payload.secili_aylar = secili_aylar;

  try {
    const res = await fetch('/api/donem_olustur', {
      method:  'POST',
      headers: {'Content-Type':'application/json'},
      body:    JSON.stringify(payload)
    });
    const data = await res.json();
    const msg  = document.getElementById('donem-msg');

    if (data.ok) {
      msg.textContent    = '✓ Dönem oluşturuldu! Sayfa yenileniyor…';
      msg.style.color    = 'var(--success)';
      msg.style.display  = 'block';
      setTimeout(() => location.reload(), 1000);
    } else {
      throw new Error(data.hata || 'Bilinmeyen hata');
    }
  } catch (err) {
    const msg = document.getElementById('donem-msg');
    msg.textContent   = '✗ Hata: ' + err.message;
    msg.style.color   = 'var(--crimson)';
    msg.style.display = 'block';
    btn.disabled      = false;
    btn.textContent   = 'Oluştur';
  }
}

function durumuDegistir(donemId, yeniDurum) {
  fetch('/api/donem_durum_degistir', {
    method:  'POST',
    headers: {'Content-Type':'application/json'},
    body:    JSON.stringify({donem_id: donemId, durum: yeniDurum})
  })
  .then(r => r.json())
  .then(data => {
    if (data.ok) {
      setTimeout(() => location.reload(), 300);
    } else {
      alert('Hata: ' + (data.hata || 'Güncellenemedi'));
    }
  })
  .catch(e => alert('Sunucu hatası: ' + e.message));
}

function silDonem(donemId, donemAd) {
  if (!confirm('"' + donemAd + '" dönemini silmek istediğine emin misin?\nBu işlem geri alınamaz ve tüm puanlama verileri silinir!')) return;

  fetch('/api/donem_sil', {
    method:  'POST',
    headers: {'Content-Type':'application/json'},
    body:    JSON.stringify({donem_id: donemId})
  })
  .then(r => r.json())
  .then(data => {
    if (data.ok) {
      const el = document.getElementById('satir-' + donemId);
      if (el) { el.style.opacity = '0.4'; el.style.pointerEvents = 'none'; }
      setTimeout(() => location.reload(), 600);
    } else {
      alert('Hata: ' + (data.hata || 'Silinemedi'));
    }
  })
  .catch(e => alert('Sunucu hatası: ' + e.message));
}
</script>
@endsection
