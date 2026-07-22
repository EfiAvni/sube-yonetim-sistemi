@extends('layouts.app', ['page_title' => $page_title])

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
      <p style="font-size:0.875rem;color:var(--muted);">
        Bu dönemin kategorilerini düzenliyorsunuz. Diğer dönemleri etkilemez. Toplam maks. puan: <strong>{{ $toplam_max_puan }}</strong>
      </p>
    @else
      <h1>{{ $page_title }}</h1>
      <p style="font-size:0.875rem;color:var(--muted);">
        Tüm dönemlerde kullanılacak kategori şablonunu düzenliyorsunuz.
      </p>
    @endif
  </div>
</div>

@if ($donem_id && $donemler_liste->isNotEmpty())
<div id="copy-form" style="margin-bottom:20px;padding:24px;display:none;background:linear-gradient(135deg, var(--gold-dim) 0%, rgba(232,213,163,0.5) 100%);border:2px solid var(--gold);border-radius:6px;box-shadow:0 4px 12px rgba(201,168,76,0.15);">
  <h3 style="font-size:1.1rem;font-weight:700;color:var(--ink);margin:0 0 4px 0;">📋 Eski Dönemden Kopyala</h3>
  <p style="font-size:0.8rem;color:var(--muted);margin:0 0 16px 0;">Önceki dönemin kategorilerini buraya kopyalamak için seçin</p>
  <div style="display:flex;gap:12px;align-items:flex-end;">
    <div style="flex:1;min-width:220px;">
      <label style="display:block;font-size:0.75rem;margin-bottom:8px;font-weight:700;text-transform:uppercase;color:var(--ink);">Kaynak Dönem Seçin</label>
      <select id="copy-from-donem" style="width:100%;padding:12px 14px;font-size:0.9rem;font-weight:600;border:2px solid var(--border);border-radius:4px;background:var(--white);cursor:pointer;">
        <option value="">— Dönem Seçin —</option>
        @foreach ($donemler_liste as $dm)
          @if ($dm->id !== $donem_id)
            <option value="{{ $dm->id }}">📋 {{ $dm->ad }}</option>
          @endif
        @endforeach
      </select>
    </div>
    <button type="button" style="padding:12px 28px;background:var(--gold);color:var(--white);border:none;border-radius:4px;font-weight:700;font-size:0.9rem;cursor:pointer;transition:all 0.2s;" onmouseover="this.style.background='#a07830'" onmouseout="this.style.background='var(--gold)'" onclick="kopyalaKategoriler()">✓ Kopyala</button>
  </div>
</div>

<form id="kat-form" onsubmit="return kaydetKategoriler(event)">
  @csrf
  <input type="hidden" name="donem_id" value="{{ $donem_id }}">
  <input type="hidden" name="action" value="save">
  <div class="card" style="padding:0;overflow:hidden;">
    <table>
      <thead>
        <tr>
          <th style="width:40px;">#</th>
          <th>Kategori Adı</th>
          <th style="width:90px;">Maks. Puan</th>
          <th style="width:100px;">Hedef</th>
          <th style="width:120px;">Hedef Tipi</th>
          <th style="flex:1">Açıklama</th>
          <th style="width:80px;">Sıra</th>
        </tr>
      </thead>
      <tbody id="kat-tbody">
        @foreach ($kategoriler as $i => $kat)
        <tr id="row-{{ $i }}">
          <td style="color:var(--muted);font-size:0.8rem;text-align:center;">{{ $i+1 }}</td>
          <td>
            <input type="text" name="kategoriler[{{ $i }}][ad]" value="{{ $kat->ad }}" style="font-size:0.85rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;" required>
          </td>
          <td>
            <input type="number" name="kategoriler[{{ $i }}][puan_max]" value="{{ $kat->puan_max }}" step="1" min="0" style="font-size:0.85rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;">
          </td>
          <td>
            <input type="number" name="kategoriler[{{ $i }}][hedef]" value="{{ $kat->hedef }}" step="0.01" min="0" style="font-size:0.85rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;">
          </td>
          <td>
            <select name="kategoriler[{{ $i }}][hedef_tip]" style="font-size:0.82rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;">
              <option value="sabit"    {{ $kat->hedef_tip==='sabit'    ? 'selected':'' }}>Sabit Sayı</option>
              <option value="uye_oran" {{ $kat->hedef_tip==='uye_oran' ? 'selected':'' }}>Üye Oranı</option>
            </select>
          </td>
          <td>
            <input type="text" name="kategoriler[{{ $i }}][aciklama]" value="{{ $kat->aciklama }}" style="font-size:0.8rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;">
          </td>
          <td style="text-align:center;white-space:nowrap;">
            @if ($i > 0)
              <button type="button" onclick="tasıKategori('{{ $kat->id }}', 'up')" style="background:none;border:none;cursor:pointer;color:var(--blue);font-size:1.1rem;padding:0;margin-right:4px;" title="Yukarı taşı">↑</button>
            @endif
            @if ($i < count($kategoriler) - 1)
              <button type="button" onclick="tasıKategori('{{ $kat->id }}', 'down')" style="background:none;border:none;cursor:pointer;color:var(--blue);font-size:1.1rem;padding:0;margin-right:4px;" title="Aşağı taşı">↓</button>
            @endif
            <button type="button" onclick="removeRow({{ $i }})" style="background:none;border:none;cursor:pointer;color:var(--error);font-size:1.2rem;padding:0;" title="Kaldır">×</button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="margin-top:16px;display:flex;gap:12px;">
    <button type="button" class="btn btn-outline btn-sm" onclick="addRow()">+ Kategori Ekle</button>
    <button type="submit" class="btn btn-primary">💾 Kaydet</button>
  </div>
</form>
@endif

@endsection

@section('scripts')
<script>
let rowCount = {{ count($kategoriler) }};

async function kaydetKategoriler(e) {
    e.preventDefault();
    const form = document.getElementById('kat-form');
    const formData = new FormData(form);

    try {
        const res = await fetch('/api/kategoriler_kaydet', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.ok) {
            alert('✓ Kategoriler kaydedildi (' + data.count + ' kategori)');
            location.reload();
        } else {
            alert('✗ Hata: ' + data.msg);
        }
    } catch (err) {
        alert('Hata: ' + err.message);
    }
    return false;
}

async function tasıKategori(katId, dir) {
    const donemId = '{{ $donem_id }}';
    const formData = new FormData();
    formData.append('action', 'move');
    formData.append('donem_id', donemId);
    formData.append('kat_id', katId);
    formData.append('direction', dir);

    try {
        const res = await fetch('/api/kategoriler_kaydet', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.ok) {
            location.reload();
        } else {
            alert('✗ Hata: ' + data.msg);
        }
    } catch (err) {
        alert('Hata: ' + err.message);
    }
}

function removeRow(i) {
    const row = document.getElementById('row-' + i);
    if (row) row.remove();
}

function addRow() {
    const tbody = document.getElementById('kat-tbody');
    const i = rowCount++;
    const tr = document.createElement('tr');
    tr.id = 'row-' + i;
    tr.innerHTML = `
        <td style="color:var(--muted);font-size:0.8rem;text-align:center;">${tbody.children.length+1}</td>
        <td><input type="text" name="kategoriler[${i}][ad]" placeholder="Kategori adı" style="font-size:0.85rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;" required></td>
        <td><input type="number" name="kategoriler[${i}][puan_max]" value="0" step="1" min="0" style="font-size:0.85rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;"></td>
        <td><input type="number" name="kategoriler[${i}][hedef]" value="0" step="0.01" min="0" style="font-size:0.85rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;"></td>
        <td>
            <select name="kategoriler[${i}][hedef_tip]" style="font-size:0.82rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;">
                <option value="sabit">Sabit Sayı</option>
                <option value="uye_oran">Üye Oranı</option>
            </select>
        </td>
        <td><input type="text" name="kategoriler[${i}][aciklama]" placeholder="Açıklama" style="font-size:0.8rem;padding:7px 10px;width:100%;border:1px solid var(--border);border-radius:3px;"></td>
        <td style="text-align:center;"><button type="button" onclick="removeRow(${i})" style="background:none;border:none;cursor:pointer;color:var(--error);font-size:1.2rem;padding:0;" title="Kaldır">×</button></td>
    `;
    tbody.appendChild(tr);
}

const phpDonemId = '{{ $donem_id }}';

async function kopyalaKategoriler() {
    const sourceDonem = document.getElementById('copy-from-donem').value;
    if (!sourceDonem) {
        alert('Lütfen kaynak dönem seçin');
        return;
    }

    if (!phpDonemId) {
        alert('Hedef dönem bulunamadı');
        return;
    }

    if (!confirm('Kategorileri kopyalamak istediğinize emin misiniz?')) return;

    try {
        const res = await fetch('/api/kategoriler_kopyala', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                from_donem: sourceDonem,
                to_donem: phpDonemId
            })
        });
        const d = await res.json();
        if (d.ok) {
            alert('✓ Kategoriler kopyalandı. Sayfayı yenileyiniz.');
            document.getElementById('copy-form').style.display = 'none';
            document.getElementById('copy-from-donem').value = '';
            window.location.reload();
        } else {
            alert('Hata: ' + (d.msg || 'Bilinmeyen hata'));
        }
    } catch (e) {
        alert('Hata: ' + e.message);
    }
}
</script>
@endsection
