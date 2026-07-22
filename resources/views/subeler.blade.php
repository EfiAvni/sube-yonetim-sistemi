@extends('layouts.app', ['page_title' => $page_title])

@section('styles')
<style>
.hidden { display: none !important; }
.tip-toggle { display: flex; gap: 0; border: 2px solid #1e3a5f; border-radius: 4px; overflow: hidden; width: fit-content; margin-bottom: 20px; }
.tip-toggle button { padding: 9px 24px; border: none; background: #f0f4f8; color: #1e3a5f; font-size: 0.875rem; font-weight: 700; cursor: pointer; transition: background 0.15s, color 0.15s; }
.tip-toggle button.active { background: #1e3a5f; color: #ffffff; }
.tip-toggle button:first-child { border-right: 2px solid #1e3a5f; }
.aktif-badge { display: inline-block; padding: 3px 10px; border-radius: 3px; font-size: 0.78rem; font-weight: 600; cursor: pointer; border: none; color: #fff; transition: opacity 0.15s; }
.aktif-badge:hover { opacity: 0.8; }
</style>
@endsection

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
  <div style="flex:1">
    @if ($donem_id)
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
        <a href="{{ route($geri_url) }}" class="btn btn-outline btn-sm">← Anasayfa</a>
        <span style="font-size:0.78rem;background:var(--gold-dim);color:#7a5a20;padding:3px 10px;border-radius:2px;font-weight:600;">
          📁 {{ $donem_adi }}
        </span>
      </div>
      <p style="font-size:0.875rem;color:var(--muted);">Bu dönemin şubelerini düzenliyorsunuz.</p>
    @else
      <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:4px;">
        Şube Listesi <span class="badge badge-gold">{{ $subeler->count() }} şube</span>
      </h2>
      <p style="font-size:0.85rem;color:var(--muted);">Şubeleri buradan yönetin.</p>
    @endif
  </div>
  <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
    @if ($donemler_liste->isNotEmpty())
      <label style="font-size:0.7rem;font-weight:700;text-transform:uppercase;color:var(--muted);white-space:nowrap;">📅 Dönem:</label>
      <select onchange="if(this.value !== '') window.location.href='?donem='+encodeURIComponent(this.value); else window.location.href='{{ route('subeler') }}';"
              style="padding:10px 14px;font-size:0.9rem;font-weight:600;border:2px solid var(--gold);border-radius:4px;background:var(--white);cursor:pointer;min-width:200px;color:var(--ink);">
        <option value="">— Dönem Seçin —</option>
        @foreach ($donemler_liste as $dm)
          @php $slug = $donem_slug_map[$dm->id] ?? Str::slug($dm->ad); @endphp
          <option value="{{ $slug }}" {{ $donem_id === $dm->id ? 'selected' : '' }}>
            {{ $dm->ad }}
          </option>
        @endforeach
      </select>
    @else
      <div style="padding:12px 20px;background:#fff3cd;border:2px solid #ffc107;border-radius:4px;color:#856404;font-weight:600;display:flex;align-items:center;gap:10px;">
        <span>⚠️ Önce dönem oluşturun</span>
        <a href="{{ route('dashboard') }}" class="btn btn-outline btn-sm" style="background:#ffc107;color:#fff;border:none;">Dönem Oluştur</a>
      </div>
    @endif

    @if ($donem_id && $donemler_liste->isNotEmpty())
      <input type="text" id="sube-ara" placeholder="🔍 Şube ara..." style="padding:7px 12px;font-size:0.82rem;border:1px solid var(--border);border-radius:3px;width:200px;">
      <button class="btn btn-primary btn-sm" onclick="const form = document.getElementById('add-form'); form.style.display = form.style.display === 'none' ? 'block' : 'none';">+ Şube Ekle</button>
    @endif
  </div>
</div>

@if ($donem_id && $donemler_liste->isNotEmpty())
<div id="add-form" class="card" style="margin-bottom:24px;display:none;">
  <div class="card-title">Yeni Şube Ekle</div>
  <form method="POST" action="{{ route('subeler', ['donem' => request()->query('donem')]) }}" id="sube-form">
    @csrf
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="tip" id="form-tip" value="yurtici">

    <div class="tip-toggle">
      <button type="button" id="btn-yurtici" class="active" onclick="setTip('yurtici')">🇹🇷 Yurtiçi</button>
      <button type="button" id="btn-yurtdisi" onclick="setTip('yurtdisi')">🌍 Yurtdışı</button>
    </div>

    <!-- Yurtiçi -->
    <div id="panel-yurtici" style="display:block;">
      <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-end;">
        <div class="form-group" style="margin:0;flex:0 0 160px;">
          <label class="form-label">İL *</label>
          <select name="il" id="il-select" onchange="dolduIlce()" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:3px;">
            <option value="">-- İl Seçin --</option>
            @foreach (array_keys($IL_ILCELER) as $il)
              <option value="{{ $il }}">{{ $il }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group" style="margin:0;flex:0 0 160px;">
          <label class="form-label">İLÇE *</label>
          <select name="ilce" id="ilce-select" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:3px;">
            <option value="">-- İlçe Seçin --</option>
          </select>
        </div>
        <div class="form-group" style="margin:0;flex:1;min-width:160px;">
          <label class="form-label">ŞUBE ADI *</label>
          <input type="text" name="sube_adi" id="sube-adi-tr" placeholder="Örn: Bandırma" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:3px;">
        </div>
        <div class="form-group" style="margin:0;flex:0 0 120px;">
          <label class="form-label">ÜYE SAYISI</label>
          <input type="number" name="uye_sayisi" id="uye-sayisi-tr" placeholder="0" min="0" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:3px;">
        </div>
        <div style="display:flex;align-items:center;gap:12px;padding-bottom:2px;">
          <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:0.85rem;">
            <input type="checkbox" name="aktif" id="aktif-tr" value="1" checked> Aktif
          </label>
          <button type="submit" class="btn btn-primary">Ekle</button>
        </div>
      </div>
    </div>

    <!-- Yurtdışı -->
    <div id="panel-yurtdisi" class="hidden" style="display:none;">
      <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-end;">
        <div class="form-group" style="margin:0;flex:0 0 180px;">
          <label class="form-label">ÜLKE *</label>
          <select name="ulke" id="ulke-select" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:3px;">
            <option value="">-- Ülke Seçin --</option>
            @foreach ($ULKELER as $u)
              <option value="{{ $u }}">{{ $u }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group" style="margin:0;flex:0 0 180px;">
          <label class="form-label">ŞEHİR *</label>
          <select name="sehir" id="sehir-select" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:3px;">
            <option value="">-- Şehir Seçin --</option>
          </select>
        </div>
        <div class="form-group" style="margin:0;flex:1;min-width:160px;">
          <label class="form-label">ŞUBE ADI *</label>
          <input type="text" name="sube_adi" id="sube-adi-dis" placeholder="Örn: Frankfurt Şubesi" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:3px;">
        </div>
        <div class="form-group" style="margin:0;flex:0 0 120px;">
          <label class="form-label">ÜYE SAYISI</label>
          <input type="number" name="uye_sayisi" id="uye-sayisi-dis" placeholder="0" min="0" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:3px;">
        </div>
        <div style="display:flex;align-items:center;gap:12px;padding-bottom:2px;">
          <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:0.85rem;">
            <input type="checkbox" name="aktif" id="aktif-dis" value="1" checked> Aktif
          </label>
          <button type="submit" class="btn btn-primary">Ekle</button>
        </div>
      </div>
    </div>
  </form>
</div>
@endif

<div style="background:var(--gold-dim);border:1px solid var(--gold-light);border-radius:4px;padding:14px 18px;margin-bottom:24px;font-size:0.84rem;color:#7a5a20;line-height:1.6;">
  <strong>⚠ Üye Sayısı:</strong> Bazı kategorilerin puan hesabı üye sayısına göre değişir.
  200+ üye → katsayı 0.03 &nbsp;·&nbsp; 100–200 arası → 0.05 &nbsp;·&nbsp; 100 altı → 0.10
</div>

<div class="card" style="padding:0;overflow:hidden;">
  @if ($subeler->isEmpty())
    <p style="text-align:center;padding:48px;color:var(--muted);">Henüz şube eklenmemiş.</p>
  @else
  <table>
    <thead>
      <tr>
        <th style="width:32px;"><input type="checkbox" id="chk-all"></th>
        <th style="width:36px;">#</th>
        <th>Şube Adı</th>
        <th>Ülke</th>
        <th>İl / Şehir</th>
        <th>İlçe</th>
        <th>Üye Sayısı</th>
        <th>Segment</th>
        <th>Durum</th>
        <th>İşlemler</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($subeler as $i => $s)
      @php
        $uye = $s->uye_sayisi;
        if ($uye > 200)     { $seg = '200+';       $seg_cls = 'badge-green'; }
        elseif ($uye > 100) { $seg = '100–200';    $seg_cls = 'badge-gold';  }
        elseif ($uye > 0)   { $seg = '<100';       $seg_cls = 'badge-gray';  }
        else                { $seg = 'Girilmemiş'; $seg_cls = 'badge-red';   }
      @endphp
      <tr class="sube-row">
        <td style="text-align:center;"><input type="checkbox" class="row-checkbox" value="{{ $s->id }}"></td>
        <td style="color:var(--muted);font-size:0.8rem;">{{ $i + 1 }}</td>
        <td class="sube-name-cell">
          <form method="POST" action="{{ route('subeler', ['donem' => request()->query('donem')]) }}" style="display:flex;gap:6px;align-items:center;">
            @csrf
            <input type="hidden" name="action" value="update_name">
            <input type="hidden" name="sube_id" value="{{ $s->id }}">
            <input type="text" name="sube_adi" value="{{ $s->sube_adi }}" style="padding:5px 8px;font-size:0.85rem;border:1px solid var(--border);border-radius:3px;flex:1;min-width:150px;">
            <button type="submit" class="btn btn-outline btn-sm">✎</button>
          </form>
        </td>
        <td style="font-size:0.85rem;">{{ $s->ulke ?? 'Türkiye' }}</td>
        <td>{{ $s->il ?? '—' }}</td>
        <td style="font-size:0.85rem;color:var(--muted);">{{ $s->ilce ?: '—' }}</td>
        <td>
          <form method="POST" action="{{ route('subeler', ['donem' => request()->query('donem')]) }}" style="display:flex;gap:6px;align-items:center;">
            @csrf
            <input type="hidden" name="action" value="update_uye">
            <input type="hidden" name="sube_id" value="{{ $s->id }}">
            <input type="number" name="uye_sayisi" value="{{ $uye }}" min="0" style="width:80px;padding:5px 8px;font-size:0.85rem;border:1px solid var(--border);border-radius:3px;">
            <button type="submit" class="btn btn-outline btn-sm">Kaydet</button>
          </form>
        </td>
        <td><span class="badge {{ $seg_cls }}">{{ $seg }}</span></td>
        <td>
          <form method="POST" action="{{ route('subeler', ['donem' => request()->query('donem')]) }}">
            @csrf
            <input type="hidden" name="action" value="toggle_aktif">
            <input type="hidden" name="sube_id" value="{{ $s->id }}">
            <button type="submit" class="aktif-badge" style="background:{{ $s->aktif ? '#4caf50' : '#aaa' }};">
              {{ $s->aktif ? '✓ Aktif' : '✗ Pasif' }}
            </button>
          </form>
        </td>
        <td>
          <form method="POST" action="{{ route('subeler', ['donem' => request()->query('donem')]) }}" onsubmit="return confirm('Bu şube silinsin mi?');">
            @csrf
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="sube_id" value="{{ $s->id }}">
            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  
  <div id="bulk-delete-bar" style="display:none;background:#f5f5f5;border-top:1px solid #ddd;padding:12px;margin-top:12px;border-radius:4px;">
    <form method="POST" action="{{ route('subeler', ['donem' => request()->query('donem')]) }}" onsubmit="return confirm('Seçili şubeleri sil?');">
      @csrf
      <input type="hidden" name="action" value="delete_multi">
      <input type="hidden" name="sube_ids" id="bulk-ids" value="">
      <div style="display:flex;gap:12px;align-items:center;justify-content:space-between;">
        <span id="bulk-count" style="color:#666;">Seçili: 0</span>
        <button type="submit" class="btn btn-danger">Seçili Şubeleri Sil</button>
      </div>
    </form>
  </div>
  @endif
</div>
@endsection

@section('scripts')
<script>
const IL_ILCELER = @json($IL_ILCELER);
const DUNYA_VERISI = @json($DUNYA_VERISI);

function setTip(tip) {
    document.getElementById('form-tip').value = tip;
    document.getElementById('btn-yurtici').className = tip === 'yurtici' ? 'active' : '';
    document.getElementById('btn-yurtdisi').className = tip === 'yurtdisi' ? 'active' : '';
    
    document.getElementById('panel-yurtici').style.display = tip === 'yurtici' ? 'block' : 'none';
    document.getElementById('panel-yurtdisi').style.display = tip === 'yurtdisi' ? 'block' : 'none';
}

function dolduIlce() {
    const il = document.getElementById('il-select').value;
    const ilceSel = document.getElementById('ilce-select');
    ilceSel.innerHTML = '<option value="">-- İlçe Seçin --</option>';
    if(IL_ILCELER[il]) {
        IL_ILCELER[il].forEach(i => {
            const opt = document.createElement('option');
            opt.value = i; opt.textContent = i;
            ilceSel.appendChild(opt);
        });
    }
}

document.getElementById('ulke-select')?.addEventListener('change', function() {
    const u = this.value;
    const sel = document.getElementById('sehir-select');
    sel.innerHTML = '<option value="">-- Şehir Seçin --</option>';
    if(DUNYA_VERISI[u] && DUNYA_VERISI[u].şehirler) {
        DUNYA_VERISI[u].şehirler.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s; opt.textContent = s;
            sel.appendChild(opt);
        });
    }
});

// Arama
document.getElementById('sube-ara')?.addEventListener('input', function() {
    const v = this.value.toLowerCase();
    document.querySelectorAll('.sube-row').forEach(row => {
        const ad = row.querySelector('.sube-name-cell input[type="text"]').value.toLowerCase();
        row.style.display = ad.includes(v) ? '' : 'none';
    });
});

// Toplu silme
function updateBulkBar() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const bar = document.getElementById('bulk-delete-bar');
    if (checked.length > 0) {
        bar.style.display = 'block';
        document.getElementById('bulk-count').textContent = 'Seçili: ' + checked.length;
        document.getElementById('bulk-ids').value = Array.from(checked).map(c => c.value).join(',');
    } else {
        bar.style.display = 'none';
    }
}
document.getElementById('chk-all')?.addEventListener('change', function() {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
    updateBulkBar();
});
document.querySelectorAll('.row-checkbox').forEach(cb => cb.addEventListener('change', updateBulkBar));
</script>
@endsection
