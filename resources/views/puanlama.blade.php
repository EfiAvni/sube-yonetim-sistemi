@extends('layouts.app', ['page_title' => $page_title])

@section('styles')
<style>
/* ── GENEL DÜZEN ── */
.puan-wrap { display: flex; flex-direction: column; gap: 0; height: calc(100vh - 140px); min-height: 600px; }
.puan-top-bar { background: var(--white); border: 1px solid var(--border); border-radius: 4px 4px 0 0; padding: 12px 18px; display: flex; align-items: center; gap: 16px; border-bottom: none; flex-shrink: 0; }
.puan-top-label { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); white-space: nowrap; }
.puan-top-sel { width: 280px; margin: 0; padding: 8px 12px; font-size: 0.85rem; }
.puan-main { display: flex; flex: 1; overflow: hidden; border: 1px solid var(--border); border-radius: 0 0 4px 4px; background: var(--paper); }
.puan-sol { width: 260px; flex-shrink: 0; background: var(--white); border-right: 1px solid var(--border); display: flex; flex-direction: column; overflow: hidden; }
.sol-header { padding: 11px 14px; background: var(--paper); border-bottom: 1px solid var(--border); font-size: 0.68rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--muted); flex-shrink: 0; }
.sol-arama { padding: 8px 10px; border-bottom: 1px solid var(--border); flex-shrink: 0; }
.sol-arama input { width: 100%; padding: 6px 10px; font-size: 0.8rem; border: 1px solid var(--border); border-radius: 2px; background: var(--paper); outline: none; margin: 0; }
.sol-arama input:focus { border-color: var(--gold); }
.sube-listesi { flex: 1; overflow-y: auto; }
.sube-item { padding: 10px 14px; border-bottom: 1px solid var(--paper-dark); cursor: pointer; font-size: 0.83rem; color: var(--muted); transition: all 0.12s; display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.sube-item:hover { background: var(--paper); color: var(--ink); }
.sube-item.active { background: var(--gold-dim); color: var(--ink); font-weight: 600; border-left: 3px solid var(--gold); padding-left: 11px; }
.sube-item-ad { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.sube-badge { font-size: 0.65rem; font-weight: 700; padding: 2px 6px; border-radius: 2px; white-space: nowrap; flex-shrink: 0; }
.badge-full { background: rgba(26,107,58,0.12); color: var(--success); }
.badge-part { background: var(--gold-dim); color: #7a5a20; }
.badge-empty { background: var(--paper-dark); color: var(--muted); }
.puan-sag { flex: 1; display: flex; flex-direction: column; overflow: hidden; background: var(--white); }
.sag-header { padding: 12px 18px; background: var(--paper); border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 16px; flex-shrink: 0; }
.sag-header-info { flex: 1; }
.sag-header-sube { font-size: 0.95rem; font-weight: 700; color: var(--ink); }
.sag-header-meta { font-size: 0.72rem; color: var(--muted); margin-top: 2px; }
.uye-group { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }
.uye-label { font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; color: var(--muted); }
.uye-input { width: 80px; padding: 5px 8px; font-size: 0.82rem; border: 1px solid var(--border); border-radius: 2px; text-align: center; margin: 0; }
.uye-input:focus { border-color: var(--gold); outline: none; }
.grid-container { flex: 1; overflow: auto; }
.puan-tablo { border-collapse: collapse; min-width: 900px; width: 100%; }
.puan-tablo th { position: sticky; top: 0; z-index: 10; background: var(--ink); color: rgba(255,255,255,0.85); font-size: 0.65rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 9px 8px; text-align: center; white-space: nowrap; border-right: 1px solid rgba(255,255,255,0.07); }
.puan-tablo th:first-child { text-align: left; padding-left: 16px; min-width: 180px; }
.puan-tablo th.col-total { background: #1a1a2e; }
.puan-tablo th.col-hedef { background: #1a1a2e; }
.puan-tablo th.col-puan { background: var(--gold); color: var(--white); }
.puan-tablo td { padding: 0; border-bottom: 1px solid var(--paper-dark); border-right: 1px solid var(--paper-dark); text-align: center; vertical-align: middle; }
.puan-tablo td:first-child { text-align: left; padding: 8px 10px 8px 16px; min-width: 180px; background: var(--white); font-size: 0.82rem; font-weight: 600; color: var(--ink); }
.puan-tablo tr:nth-child(even) td { background: var(--paper); }
.puan-tablo tr:nth-child(even) td:first-child { background: #f7f3eb; }
.puan-tablo tr:hover td { background: var(--gold-dim) !important; }
.cell-input { width: 100%; min-width: 48px; padding: 7px 4px; border: none; background: transparent; text-align: center; font-size: 0.82rem; font-family: 'DM Sans', sans-serif; color: var(--ink); outline: none; }
.cell-input:focus { background: rgba(201,168,76,0.15); }
.cell-input::-webkit-inner-spin-button { display: none; }
.col-total-val { font-weight: 700; font-size: 0.85rem; color: var(--ink); padding: 8px; }
.col-hedef-val { font-size: 0.78rem; color: var(--muted); padding: 8px; }
.col-puan-val { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 0.95rem; color: var(--gold); padding: 8px; }
.sag-footer { padding: 12px 18px; background: var(--paper); border-top: 1px solid var(--border); display: flex; align-items: center; gap: 20px; flex-shrink: 0; }
.footer-puan-label { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); }
.footer-puan-val { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--gold); }
.footer-puan-max { font-size: 0.78rem; color: var(--muted); }
.footer-prog { flex: 1; background: var(--paper-dark); border-radius: 1px; height: 6px; overflow: hidden; }
.footer-prog-fill { height: 100%; background: var(--gold); border-radius: 1px; transition: width 0.25s ease; }
#save-msg { font-size: 0.82rem; color: var(--success); font-weight: 500; display: none; }
#save-err { font-size: 0.82rem; color: var(--crimson); display: none; }
.bos-modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 2000; display: flex; align-items: center; justify-content: center; animation: fadeInOverlay 0.15s ease; }
@keyframes fadeInOverlay { from { opacity:0 } to { opacity:1 } }
.bos-modal-box { background: var(--white); border-radius: 6px; padding: 28px 30px 24px; max-width: 400px; width: 92%; box-shadow: 0 12px 40px rgba(0,0,0,0.18); animation: slideInModal 0.18s ease; }
@keyframes slideInModal { from { transform:translateY(-12px); opacity:0 } to { transform:translateY(0); opacity:1 } }
.bos-modal-icon { font-size: 2rem; margin-bottom: 10px; }
.bos-modal-title { font-size: 0.95rem; font-weight: 700; color: var(--ink); margin-bottom: 6px; }
.bos-modal-body { font-size: 0.83rem; color: var(--muted); line-height: 1.65; margin-bottom: 22px; }
.bos-modal-body strong { color: var(--ink); }
.bos-modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
.puan-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--muted); text-align: center; padding: 40px; }
.puan-empty-icon { font-size: 3rem; margin-bottom: 16px; opacity: 0.4; }
</style>
@endsection

@section('content')
<div class="puan-wrap">
  <div class="puan-top-bar">
    <span class="puan-top-label">Dönem</span>
    <select id="donem-select" class="puan-top-sel" onchange="donemDegistir(this.value)">
      <option value="">— Dönem seçin —</option>
      @foreach ($donemler as $d)
        <option value="{{ $d['id'] }}" {{ $d['id'] === $url_donem ? 'selected' : '' }}>
          {{ $d['ad'] }} {{ ($d['durum'] ?? '') === 'AÇIK' ? '' : ' [KAPALI]' }}
        </option>
      @endforeach
    </select>
    <a href="{{ route('dashboard') }}" class="btn btn-outline btn-sm" style="margin-left:auto">← Anasayfa</a>
  </div>

  <div class="puan-main">
    <div class="puan-sol">
      <div class="sol-header">Şubeler</div>
      <div class="sol-arama">
        <input type="text" id="sube-arama" placeholder="Ara…" oninput="aramaYap(this.value)">
      </div>
      <div class="sube-listesi" id="sube-listesi">
        <div style="padding:20px 14px;color:var(--muted);font-size:0.82rem;">Önce dönem seçin.</div>
      </div>
    </div>

    <div class="puan-sag" id="puan-sag">
      <div id="bos-modal" class="bos-modal-overlay" style="display:none">
        <div class="bos-modal-box">
          <div class="bos-modal-icon">⚠️</div>
          <div class="bos-modal-title">Boş Alanlar Bulundu</div>
          <div class="bos-modal-body" id="bos-modal-body"></div>
          <div class="bos-modal-actions">
            <button class="btn btn-outline btn-sm" onclick="modalDevamEt()">Devam Et</button>
            <button class="btn btn-gold btn-sm" onclick="modalKaydet()">Kaydet (0 Doldur)</button>
          </div>
        </div>
      </div>

      <div class="puan-empty" id="puan-empty">
        <div class="puan-empty-icon">📋</div>
        <strong style="font-size:0.95rem;">Başlamak için:</strong>
        <div style="font-size:0.8rem;margin-top:8px;line-height:1.7">
          1. Yukarıdan dönem seçin<br>
          2. Soldan şube seçin<br>
          3. Hücrelere değerleri girin<br>
          4. Kaydet butonuna basın
        </div>
      </div>

      <div id="sag-icerik" style="display:none;flex-direction:column;flex:1;overflow:hidden;">
        <div class="sag-header">
          <div class="sag-header-info">
            <div class="sag-header-sube" id="sag-sube-adi">—</div>
            <div class="sag-header-meta" id="sag-sube-meta">—</div>
          </div>
          <div class="uye-group">
            <span class="uye-label">Üye</span>
            <input type="number" id="uye-sayisi" class="uye-input" min="0" placeholder="0" title="Üye sayısı">
            <button class="btn btn-sm btn-outline" onclick="guncelleUyeSayisi()" style="padding:5px 12px">Güncelle</button>
          </div>
        </div>

        <div class="grid-container">
          <table class="puan-tablo">
            <thead id="puan-thead"></thead>
            <tbody id="puan-tbody"></tbody>
          </table>
        </div>

        <div class="sag-footer">
          <div>
            <div class="footer-puan-label">Yıllık Toplam</div>
            <div style="display:flex;align-items:baseline;gap:6px">
              <span class="footer-puan-val" id="footer-puan">0.0</span>
              <span class="footer-puan-max" id="footer-max">/ 0 puan</span>
            </div>
          </div>
          <div class="footer-prog">
            <div class="footer-prog-fill" id="footer-prog-fill" style="width:0%"></div>
          </div>
          <span id="save-msg"></span>
          <span id="save-err"></span>
          <button class="btn btn-gold" id="kaydet-btn" onclick="kaydet()">✓ Kaydet</button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
let kategoriler = [];
const AY_KISALTMA_TUM = ['Oca','Şub','Mar','Nis','May','Haz','Tem','Ağu','Eyl','Eki','Kas','Ara'];
const AY_TAM_TUM      = ['Ocak','Şubat','Mart','Nisan','Mayıs','Haziran','Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık'];

let AY_KISALTMA = [];
let AY_TAM = [];
let secilenAylar = [1,2,3,4,5,6,7,8,9,10,11,12];

let secilenDonem = null;
let secilenSube  = null;
let uyeSayisi    = 0;
let veriler = {};
let subeBadgelar = {};

function aylarGuncelle(aylar) {
  secilenAylar = aylar || [1,2,3,4,5,6,7,8,9,10,11,12];
  AY_KISALTMA = secilenAylar.map(ay => AY_KISALTMA_TUM[ay - 1]);
  AY_TAM = secilenAylar.map(ay => AY_TAM_TUM[ay - 1]);
}
aylarGuncelle([1,2,3,4,5,6,7,8,9,10,11,12]);

function makeSlug(text) {
  text = text.toLowerCase();
  text = text.replace(/[\s()]/g, '_').replace(/[ü]/g, 'u').replace(/[ş]/g, 's')
    .replace(/[ç]/g, 'c').replace(/[ğ]/g, 'g').replace(/[ı]/g, 'i')
    .replace(/[ö]/g, 'o').replace(/[âîû]/g, (m) => ({â:'a',î:'i',û:'u'}[m]));
  return text.replace(/[^a-z0-9_-]/g, '');
}

async function donemDegistir(donemId) {
  secilenDonem = donemId || null;
  secilenSube  = null;
  veriler      = {};
  subeBadgelar = {};
  kategoriler  = [];

  const listEl = document.getElementById('sube-listesi');
  if (!secilenDonem) {
    listEl.innerHTML = '<div style="padding:20px 14px;color:var(--muted);font-size:0.82rem;">Önce dönem seçin.</div>';
    gizleSagPanel();
    return;
  }

  try {
    const katRes = await fetch(`/api/donem_kategorileri_getir?donem=${encodeURIComponent(secilenDonem)}`);
    const katData = await katRes.json();
    if (katData.ok) {
      kategoriler = katData.kategoriler;
      if (katData.aylar) aylarGuncelle(katData.aylar);
      const donem_adi = katData.donem_adi || 'Puanlama';
      const donem_slug = makeSlug(donem_adi);
      window.history.replaceState({}, '', `?donem=${encodeURIComponent(donem_slug)}`);
      document.title = `Puanlama — ${donem_adi}`;
    }
  } catch(e) { console.error('Kategoriler yüklenemedi:', e); }

  let donemSubeleri = [];
  try {
    const subRes = await fetch(`/api/donem_subelerini_getir?donem=${encodeURIComponent(secilenDonem)}`);
    const subData = await subRes.json();
    if (subData.ok && subData.subeler && Array.isArray(subData.subeler)) {
      donemSubeleri = subData.subeler;
      subeBadgelar = {};
      donemSubeleri.forEach(s => {
        if (s && typeof s === 'object' && s.id) {
          subeBadgelar[s.id] = typeof s.tamamlanma_pct === 'number' ? s.tamamlanma_pct : 0;
        }
      });
    }
  } catch(e) { console.error('Dönem şubeler yüklenemedi:', e); }

  window.donemSubeleri = donemSubeleri;
  renderSubeListesi('');
  gizleSagPanel();
}

function renderSubeListesi(arama) {
  const listEl = document.getElementById('sube-listesi');
  const q = arama.toLowerCase();
  const donemSubeleri = window.donemSubeleri || [];
  const filtred = donemSubeleri.filter(s => {
    if (!s || typeof s !== 'object') return false;
    return (s.sube_adi||'').toLowerCase().includes(q) || (s.il||'').toLowerCase().includes(q);
  });
  if (filtred.length === 0) {
    listEl.innerHTML = '<div style="padding:16px 14px;color:var(--muted);font-size:0.8rem;">Sonuç yok.</div>';
    return;
  }
  listEl.innerHTML = filtred.map(s => {
    const pct  = subeBadgelar[s.id] ?? null;
    let badge  = '';
    if (pct !== null) {
      if (pct === 100)    badge = `<span class="sube-badge badge-full">✓ Yapıldı</span>`;
      else if (pct > 0)   badge = `<span class="sube-badge badge-part">%${pct}</span>`;
      else                badge = `<span class="sube-badge badge-empty">%0</span>`;
    }
    const active = secilenSube === s.id ? ' active' : '';
    return `<div class="sube-item${active}" data-id="${s.id}" onclick="secSube('${s.id}')">
      <span class="sube-item-ad" title="${escHtml(s.sube_adi)}">${escHtml(s.sube_adi)}</span>
      ${badge}
    </div>`;
  }).join('');
}

function aramaYap(q) { renderSubeListesi(q); }

function secSube(subeId) {
  if (!secilenDonem) return;
  secilenSube = subeId;
  veriler     = {};

  secilenAylar.forEach((ay) => {
    const k = pad2(ay);
    veriler[k] = {};
    kategoriler.forEach(kat => { veriler[k][kat.id] = null; });
  });

  const donemSubeleri = window.donemSubeleri || [];
  const sube = donemSubeleri.find(s => s.id === subeId);
  uyeSayisi = sube ? (sube.uye_sayisi || 0) : 0;

  loadSubeData(subeId, sube);

  document.querySelectorAll('.sube-item').forEach(el => el.classList.remove('active'));
  const aktif = document.querySelector(`.sube-item[data-id="${subeId}"]`);
  if (aktif) aktif.classList.add('active');
}

function loadSubeData(subeId, sube) {
  fetch(`/api/sube_verisi_getir?donem=${encodeURIComponent(secilenDonem)}&sube=${encodeURIComponent(subeId)}`)
    .then(r => r.json())
    .then(d => {
      if (d.ok) {
        uyeSayisi = d.uye_sayisi;
        document.getElementById('uye-sayisi').value = uyeSayisi;

        const raw = d.veriler || {};
        if (typeof raw === 'object' && !Array.isArray(raw)) {
          secilenAylar.forEach((ay) => {
            const k = pad2(ay);
            const ayVeri = raw[k] || {};
            if (!veriler[k]) veriler[k] = {};
            kategoriler.forEach(kat => {
              const v = ayVeri[kat.id];
              veriler[k][kat.id] = (v !== undefined && v !== null) ? parseInt(v) : null;
            });
          });
        }
        subeBadgelar[subeId] = d.tamamlanma_pct;
        renderSubeListesi(document.getElementById('sube-arama').value);
      }

      const donemSubeleri = window.donemSubeleri || [];
      const sube_obj = sube || donemSubeleri.find(s => s.id === subeId);
      document.getElementById('sag-sube-adi').textContent = sube_obj ? sube_obj.sube_adi : subeId;
      document.getElementById('sag-sube-meta').textContent =
        (sube_obj ? (sube_obj.il + ' / ' + sube_obj.ilce + ' · ') : '') +
        (d.guncelleme ? 'Son güncelleme: ' + d.guncelleme : 'Henüz kayıt yok');
      document.getElementById('uye-sayisi').value = uyeSayisi;

      gosterSagPanel();
      buildGrid();
      recalcAll();
    })
    .catch(err => {
      console.error('Veri yüklenemedi:', err);
      gosterSagPanel();
      buildGrid();
      recalcAll();
    });
}

function buildGrid() {
  let thHtml = '<tr><th>Kategori</th>';
  AY_KISALTMA.forEach((ay, i) => { thHtml += `<th title="${AY_TAM[i]}">${ay}</th>`; });
  thHtml += '<th class="col-total">TOPLAM</th><th class="col-hedef">HEDEF</th><th class="col-puan">PUAN</th></tr>';
  document.getElementById('puan-thead').innerHTML = thHtml;

  let tbHtml = '';
  kategoriler.forEach((kat, ki) => {
    tbHtml += `<tr data-kat="${kat.id}">`;
    tbHtml += `<td title="${escHtml(kat.aciklama||'')}"><span style="font-weight:600">${ki+1}. ${escHtml(kat.ad)}</span>`;
    if (kat.aciklama) tbHtml += `<span style="display:block;font-size:0.68rem;color:var(--muted);font-weight:400;margin-top:1px">${escHtml(kat.aciklama)}</span>`;
    tbHtml += `</td>`;
    secilenAylar.forEach((ay) => {
      const k = pad2(ay);
      tbHtml += `<td><input type="number" class="cell-input" min="0" step="1"
        data-ay="${k}" data-kat="${kat.id}"
        value="${(veriler[k]?.[kat.id] !== null && veriler[k]?.[kat.id] !== undefined) ? veriler[k][kat.id] : ''}"
        oninput="updateCell('${k}','${kat.id}',this.value)"
        onfocus="this.select()"></td>`;
    });
    tbHtml += `<td class="col-total-val" id="total-${kat.id}">0</td>`;
    tbHtml += `<td class="col-hedef-val" id="hedef-${kat.id}">—</td>`;
    tbHtml += `<td class="col-puan-val" id="puan-${kat.id}">0.0</td>`;
    tbHtml += '</tr>';
  });
  document.getElementById('puan-tbody').innerHTML = tbHtml;
}

function updateCell(ay, katId, strVal) {
  if (!veriler[ay]) veriler[ay] = {};
  if (strVal === '' || strVal === null || strVal === undefined) { veriler[ay][katId] = null; }
  else { veriler[ay][katId] = Math.max(0, parseInt(strVal) || 0); }
  recalcRow(katId);
  recalcFooter();
}

function recalcRow(katId) {
  const kat = kategoriler.find(k => k.id == katId);
  if (!kat) return;

  let yillik = 0;
  secilenAylar.forEach((ay) => {
    const k = pad2(ay);
    const v = veriler[k]?.[katId];
    yillik += (v !== null && v !== undefined) ? parseInt(v) : 0;
  });

  let hedef = parseFloat(kat.hedef);
  if (kat.hedef_tip === 'uye_oran') { hedef = uyeSayisi * hedef; }
  const puan = hedef > 0 ? Math.min(kat.puan_max, (yillik / hedef) * kat.puan_max) : 0;

  const totalEl = document.getElementById('total-' + katId);
  const hedefEl = document.getElementById('hedef-' + katId);
  const puanEl  = document.getElementById('puan-'  + katId);

  if (totalEl) totalEl.textContent = yillik;
  if (hedefEl) {
    const hedefLabel = kat.hedef_tip === 'uye_oran'
      ? `${Math.round(hedef)} (${uyeSayisi}×${(kat.hedef*100).toFixed(0)}%)`
      : Math.round(hedef);
    hedefEl.textContent = hedefLabel;
  }
  if (puanEl) {
    puanEl.textContent = puan.toFixed(1);
    puanEl.style.color = puan >= kat.puan_max ? 'var(--success)' : (puan > 0 ? 'var(--gold)' : 'var(--muted)');
  }
}

function recalcAll() {
  kategoriler.forEach(kat => recalcRow(kat.id));
  recalcFooter();
}

function recalcFooter() {
  let toplamPuan = 0;
  let toplamMax  = 0;
  kategoriler.forEach(kat => {
    const p = parseFloat(document.getElementById('puan-' + kat.id)?.textContent || 0);
    toplamPuan += p;
    toplamMax  += kat.puan_max;
  });

  document.getElementById('footer-puan').textContent = toplamPuan.toFixed(1);
  document.getElementById('footer-max').textContent  = '/ ' + toplamMax + ' puan';

  const toplam_hucre = kategoriler.length * secilenAylar.length;
  let dolu_hucre = 0;
  secilenAylar.forEach((ay) => {
    const k = pad2(ay);
    kategoriler.forEach(kat => {
      const val = veriler[k]?.[kat.id];
      if (val !== null && val !== undefined && val !== '') dolu_hucre++;
    });
  });
  const pct = toplam_hucre > 0 ? Math.min(100, (dolu_hucre / toplam_hucre) * 100) : 0;
  const fill = document.getElementById('footer-prog-fill');
  if (fill) fill.style.width = pct.toFixed(1) + '%';
}

async function guncelleUyeSayisi() {
  if (!secilenDonem || !secilenSube) { alert('Dönem ve şube seçin'); return; }

  const uyeInput = document.getElementById('uye-sayisi');
  const yeniUyeSayisi = parseInt(uyeInput.value) || 0;

  if (yeniUyeSayisi === uyeSayisi) {
    alert(`Üye sayısı değiştirilmedi (Mevcut: ${uyeSayisi}, Yeni: ${yeniUyeSayisi})`);
    return;
  }

  const btn = uyeInput.nextElementSibling;
  const orijinalText = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Güncelleniyor…';

  try {
    const res = await fetch('/api/puanlama_kaydet', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ donem_id: secilenDonem, sube_id: secilenSube, veriler: veriler, uye_sayisi: yeniUyeSayisi })
    });

    const d = await res.json();
    if (d.ok) {
      uyeSayisi = yeniUyeSayisi;
      alert('✓ Üye sayısı güncellendi');
      subeBadgelar[secilenSube] = d.tamamlanma_pct;
      renderSubeListesi(document.getElementById('sube-arama').value);
    } else {
      alert('✗ Güncelleme hatası: ' + (d.hata || 'Bilinmeyen hata'));
    }
  } catch (e) {
    alert('✗ Sunucu hatası');
  }

  btn.disabled = false;
  btn.textContent = orijinalText;
}

let _modalKaydetCb = null;
function modalDevamEt() { document.getElementById('bos-modal').style.display = 'none'; }
function modalKaydet() { document.getElementById('bos-modal').style.display = 'none'; if (_modalKaydetCb) _modalKaydetCb(); }

async function kaydet() {
  if (!secilenDonem || !secilenSube) { alert('Dönem ve şube seçin'); return; }

  const uyeInput = document.getElementById('uye-sayisi');
  if (uyeInput) uyeSayisi = parseInt(uyeInput.value) || 0;

  let bosAdet = 0;
  kategoriler.forEach(kat => {
    secilenAylar.forEach((ay) => {
      const v = veriler[pad2(ay)]?.[kat.id];
      if (v === null || v === undefined || v === '') bosAdet++;
    });
  });

  if (bosAdet > 0) {
    document.getElementById('bos-modal-body').innerHTML =
      `<strong>${bosAdet} hücre</strong> boş bırakılmış.<br><br>` +
      `<b>Devam Et</b> → Puanlama yapmaya devam edin<br>` +
      `<b>Kaydet (0 Doldur)</b> → Boş alanları <b>0</b> olarak kaydeder`;
    document.getElementById('bos-modal').style.display = 'flex';
    _modalKaydetCb = () => _doKaydet(true);
    return;
  }
  await _doKaydet(false);
}

async function _doKaydet(doldurSifir) {
  if (doldurSifir) {
    kategoriler.forEach(kat => {
      secilenAylar.forEach((ay) => {
        const k = pad2(ay);
        if (!veriler[k]) veriler[k] = {};
        const v = veriler[k][kat.id];
        if (v === null || v === undefined || v === '') veriler[k][kat.id] = 0;
      });
    });
    buildGrid();
    recalcAll();
  }

  const btn = document.getElementById('kaydet-btn');
  btn.disabled = true;
  btn.textContent = 'Kaydediliyor…';
  document.getElementById('save-msg').style.display = 'none';
  document.getElementById('save-err').style.display = 'none';

  const gonderVeriler = {};
  secilenAylar.forEach((ay) => {
    const k = pad2(ay);
    gonderVeriler[k] = {};
    kategoriler.forEach(kat => {
      const v = veriler[k]?.[kat.id];
      gonderVeriler[k][kat.id] = (v !== null && v !== undefined && v !== '') ? parseInt(v) : 0;
    });
  });

  try {
    const res = await fetch('/api/puanlama_kaydet', {
      method:  'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ donem_id: secilenDonem, sube_id: secilenSube, veriler: gonderVeriler, uye_sayisi: uyeSayisi })
    });

    const d = await res.json();
    if (d.ok) {
      const msg = document.getElementById('save-msg');
      msg.textContent   = '✓ ' + d.sube_adi + ' kaydedildi';
      msg.style.display = 'inline';
      setTimeout(() => { msg.style.display = 'none'; }, 3500);

      subeBadgelar[secilenSube] = d.tamamlanma_pct;
      renderSubeListesi(document.getElementById('sube-arama').value);
    } else {
      const err = document.getElementById('save-err');
      err.textContent   = '✗ ' + (d.hata || 'Kayıt hatası');
      err.style.display = 'inline';
    }
  } catch (e) {
    const err = document.getElementById('save-err');
    err.textContent   = '✗ Sunucu hatası';
    err.style.display = 'inline';
  }

  btn.disabled = false;
  btn.textContent = '✓ Kaydet';
}

function gizleSagPanel() {
  document.getElementById('puan-empty').style.display = 'flex';
  document.getElementById('sag-icerik').style.display = 'none';
}
function gosterSagPanel() {
  document.getElementById('puan-empty').style.display = 'none';
  document.getElementById('sag-icerik').style.display = 'flex';
}
function pad2(n) { return String(n).padStart(2, '0'); }
function escHtml(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

const slugMap = @json($slug_map);

document.addEventListener('DOMContentLoaded', async function() {
  let urlDonem = '{{ $url_donem }}';
  const selectEl = document.getElementById('donem-select');

  if (urlDonem && slugMap[urlDonem]) {
    urlDonem = slugMap[urlDonem];
  }

  if (urlDonem && selectEl) {
    const options = Array.from(selectEl.options).map(o => o.value);
    if (options.includes(urlDonem)) {
      selectEl.value = urlDonem;
      try {
        await donemDegistir(urlDonem);
      } catch(e) {
        console.error('Dönem yükleme hatası:', e);
      }
    }
  }
});
</script>
@endsection
