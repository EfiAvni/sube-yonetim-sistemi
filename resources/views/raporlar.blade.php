@extends("layouts.app", ["page_title" => $page_title])
@section("content")

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
/* ═══════════════════════════════════════════
   RAPORLAR — Modern WOY Dashboard Redesign
   ═══════════════════════════════════════════ */

/* ── Page Header ── */
.r-topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 28px;
  gap: 16px;
  flex-wrap: wrap;
}
.r-topbar-left h1 {
  font-family: 'Playfair Display', serif;
  font-size: 1.6rem;
  font-weight: 700;
  color: var(--ink);
  letter-spacing: -0.02em;
  margin-bottom: 2px;
}
.r-topbar-left p {
  font-size: 0.8rem;
  color: var(--muted);
}
.r-topbar-right {
  display: flex;
  align-items: center;
  gap: 10px;
}
.r-donem-select {
  width: 240px;
  padding: 9px 36px 9px 13px;
  border: 1.5px solid var(--border);
  border-radius: 4px;
  background: var(--white);
  font-family: 'DM Sans', sans-serif;
  font-size: 0.875rem;
  color: var(--ink);
  cursor: pointer;
  transition: border-color 0.2s, box-shadow 0.2s;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%236b6459' d='M5 6L0 0h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
}
.r-donem-select:focus {
  outline: none;
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(201,168,76,0.12);
}

/* ── KPI Cards ── */
.kpi-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 28px;
}
@media (max-width: 900px) { .kpi-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 500px) { .kpi-grid { grid-template-columns: 1fr; } }

.kpi-card {
  background: var(--white);
  border-radius: 8px;
  padding: 22px 24px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
  border-top: 3px solid transparent;
  position: relative;
  overflow: hidden;
  transition: box-shadow 0.2s, transform 0.2s;
}
.kpi-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transform: translateY(-1px);
}
.kpi-card::after {
  content: '';
  position: absolute;
  right: -10px;
  bottom: -10px;
  width: 70px;
  height: 70px;
  border-radius: 50%;
  opacity: 0.06;
}
.kpi-card.kpi-gold   { border-top-color: var(--gold); }
.kpi-card.kpi-navy   { border-top-color: #1a2e4a; }
.kpi-card.kpi-green  { border-top-color: var(--success); }
.kpi-card.kpi-gray   { border-top-color: #9ba3ae; }
.kpi-card.kpi-gold::after   { background: var(--gold); }
.kpi-card.kpi-navy::after   { background: #1a2e4a; }
.kpi-card.kpi-green::after  { background: var(--success); }
.kpi-card.kpi-gray::after   { background: #9ba3ae; }

.kpi-icon {
  font-size: 1.4rem;
  margin-bottom: 12px;
  display: block;
}
.kpi-label {
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 6px;
}
.kpi-value {
  font-family: 'Playfair Display', serif;
  font-size: 2.2rem;
  font-weight: 700;
  line-height: 1;
  margin-bottom: 6px;
}
.kpi-card.kpi-gold  .kpi-value { color: #8a6a1a; }
.kpi-card.kpi-navy  .kpi-value { color: #1a2e4a; }
.kpi-card.kpi-green .kpi-value { color: var(--success); }
.kpi-card.kpi-gray  .kpi-value { color: #4a5568; }
.kpi-sub {
  font-size: 0.75rem;
  color: var(--muted);
}

/* ── Main Content Grid ── */
.r-grid {
  display: grid;
  grid-template-columns: 60fr 40fr;
  gap: 20px;
  margin-bottom: 32px;
  margin-top: 20px;
}
@media (max-width: 1000px) { .r-grid { grid-template-columns: 1fr; } }

/* ── Panel ── */
.r-panel {
  background: var(--white);
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
  overflow: hidden;
}
.r-panel-head {
  padding: 18px 22px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.r-panel-title {
  font-family: 'Playfair Display', serif;
  font-size: 1rem;
  font-weight: 700;
  color: var(--ink);
}
.r-panel-meta {
  font-size: 0.72rem;
  color: var(--muted);
  background: var(--paper-dark);
  padding: 3px 8px;
  border-radius: 2px;
}
.r-panel-body { overflow-x: auto; }

/* ── Sıralama Tablosu ── */
.sira-tablo {
  width: 100%;
  border-collapse: collapse;
}
.sira-tablo thead th {
  background: #1a2332;
  color: rgba(255,255,255,0.65);
  font-size: 0.65rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  padding: 10px 14px;
  text-align: left;
  white-space: nowrap;
  border-bottom: none;
}
.sira-tablo tbody tr {
  border-bottom: 1px solid var(--paper-dark);
  transition: background 0.12s;
}
.sira-tablo tbody tr:last-child { border-bottom: none; }
.sira-tablo tbody tr:nth-child(even) td { background: rgba(245,240,232,0.4); }
.sira-tablo tbody tr:hover td {
  background: rgba(201,168,76,0.07) !important;
  cursor: pointer;
}
.sira-tablo td {
  padding: 11px 14px;
  font-size: 0.855rem;
  vertical-align: middle;
  border-bottom: none;
}
.sira-tablo .col-check { width: 36px; text-align: center; }
.sira-tablo .col-rank  { width: 42px; text-align: center; }
.sira-tablo .col-sube  { min-width: 150px; }
.sira-tablo .col-num   { width: 60px; text-align: right; }
.sira-tablo .col-bar   { width: 160px; }

.rank-badge {
  font-family: 'Playfair Display', serif;
  font-size: 1.1rem;
  font-weight: 700;
  display: inline-block;
  width: 30px;
  text-align: center;
}
.rank-gold   { color: var(--gold); }
.rank-silver { color: #9ba3ae; }
.rank-bronze { color: #c4824a; }
.rank-normal { color: var(--muted); font-family: 'DM Sans', sans-serif; font-size: 0.8rem; }

.sube-name-link {
  font-weight: 600;
  color: var(--ink);
  cursor: pointer;
  transition: color 0.15s;
  display: block;
}
.sube-name-link:hover { color: #8a6a1a; text-decoration: underline; }
.sube-sub-info { font-size: 0.7rem; color: var(--muted); margin-top: 1px; }

.bar-wrap {
  display: flex;
  align-items: center;
  gap: 8px;
}
.bar-track {
  flex: 1;
  height: 6px;
  background: var(--paper-dark);
  border-radius: 3px;
  overflow: hidden;
}
.bar-fill {
  height: 100%;
  border-radius: 3px;
  transition: width 0.6s cubic-bezier(.4,0,.2,1);
}
.bar-high { background: linear-gradient(90deg, #1a6b3a, #2e9e55); }
.bar-mid  { background: linear-gradient(90deg, #c9a84c, #e8c97a); }
.bar-low  { background: linear-gradient(90deg, #8b1a1a, #c94040); }
.bar-pct  { font-size: 0.78rem; font-weight: 700; white-space: nowrap; min-width: 38px; text-align: right; }
.pct-high { color: var(--success); }
.pct-mid  { color: #7a5a20; }
.pct-low  { color: var(--crimson); }

/* ── Karşılaştırma Bar ── */
.compare-bar {
  padding: 12px 18px;
  background: linear-gradient(135deg, rgba(201,168,76,0.12), rgba(201,168,76,0.06));
  border-top: 1px solid var(--gold-light);
  display: none;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}
.compare-bar.show { display: flex; }
.compare-bar-label {
  font-size: 0.82rem;
  font-weight: 600;
  color: #7a5a20;
  display: flex;
  align-items: center;
  gap: 6px;
}
.compare-bar-label span {
  background: var(--gold);
  color: #fff;
  font-size: 0.72rem;
  font-weight: 700;
  padding: 2px 7px;
  border-radius: 10px;
}
.compare-actions { display: flex; gap: 8px; }

/* ── Kategori Analiz Panel ── */
.kat-list { padding: 6px 0; }
.kat-item {
  padding: 14px 22px;
  border-bottom: 1px solid var(--paper-dark);
  cursor: pointer;
  transition: background 0.12s;
}
.kat-item:last-child { border-bottom: none; }
.kat-item:hover { background: rgba(201,168,76,0.06); }
.kat-item-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 7px;
  gap: 8px;
}
.kat-item-name {
  font-size: 0.84rem;
  font-weight: 600;
  color: var(--ink);
  flex: 1;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.kat-item-pct {
  font-size: 0.78rem;
  font-weight: 700;
  white-space: nowrap;
}
.kat-bar-track {
  height: 7px;
  background: var(--paper-dark);
  border-radius: 4px;
  overflow: hidden;
}
.kat-bar-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 0.7s cubic-bezier(.4,0,.2,1);
}
.kat-item-meta {
  display: flex;
  justify-content: space-between;
  margin-top: 5px;
  font-size: 0.68rem;
  color: var(--muted);
}

/* ── Action Buttons Row ── */
.r-actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 8px;
}

/* ── Empty State ── */
.r-empty {
  padding: 72px 32px;
  text-align: center;
  color: var(--muted);
}
.r-empty-icon { font-size: 2.8rem; margin-bottom: 16px; opacity: 0.5; }
.r-empty-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--ink); margin-bottom: 8px; }
.r-empty-sub { font-size: 0.84rem; margin-bottom: 20px; }

/* ═══════════════════════════════════════════
   MODALS
   ═══════════════════════════════════════════ */
.r-modal-bg {
  display: none;
  position: fixed;
  inset: 0;
  z-index: 900;
  background: rgba(15,15,15,0.45);
  backdrop-filter: blur(2px);
  overflow-y: auto;
  padding: 24px 16px;
  pointer-events: none;
}
.r-modal-bg.open { display: flex; align-items: flex-start; justify-content: center; }

.r-modal {
  background: var(--white);
  border-radius: 10px;
  width: 100%;
  max-width: 1100px;
  margin: auto;
  box-shadow: 0 20px 60px rgba(0,0,0,0.18), 0 4px 16px rgba(0,0,0,0.1);
  display: flex;
  pointer-events: auto;
  flex-direction: column;
  max-height: 88vh;
  overflow: hidden;
}
.r-modal-sm { max-width: 700px; }
.r-modal-head {
  padding: 20px 26px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-shrink: 0;
}
.r-modal-head h2 {
  font-family: 'Playfair Display', serif;
  font-size: 1.15rem;
  font-weight: 700;
  color: var(--ink);
  margin: 0;
}
.r-modal-close {
  background: var(--paper-dark);
  border: none;
  border-radius: 50%;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  cursor: pointer;
  color: var(--muted);
  flex-shrink: 0;
  transition: background 0.15s, color 0.15s;
  line-height: 1;
}
.r-modal-close:hover { background: var(--border); color: var(--ink); }
.r-modal-body {
  padding: 24px 26px;
  overflow-y: auto;
  flex: 1;
}
.r-modal-foot {
  padding: 14px 26px;
  border-top: 1px solid var(--border);
  display: flex;
  gap: 10px;
  justify-content: flex-end;
  flex-shrink: 0;
}

/* ── Dual Modal (yan yana) ── */
.r-modal.side-left {
  max-width: 48vw !important;
  margin-right: 0;
  margin-left: auto;
}
.r-modal.side-right {
  max-width: 48vw !important;
  margin-left: 0;
  margin-right: auto;
}

/* ── Mobile Responsive ── */
@media (max-width: 1024px) {
  .r-modal.side-left,
  .r-modal.side-right {
    max-width: 95vw !important;
  }
}
@media (max-width: 768px) {
  .r-modal-bg { padding: 12px; }
  .r-modal { max-width: 95vw; max-height: 90vh; }
  .r-modal-sm { max-width: 95vw; }
  .r-modal.side-left,
  .r-modal.side-right {
    max-width: 95vw !important;
  }
  .r-modal-head { padding: 14px 16px; }
  .r-modal-head h2 { font-size: 1rem; }
  .r-modal-body { padding: 14px 16px; }
  .r-modal-foot { padding: 10px 16px; flex-wrap: wrap; }
}
@media (max-width: 480px) {
  .r-modal-bg { padding: 8px; }
  .r-modal { max-width: 100vw; }
  .r-modal-sm { max-width: 100vw; }
  .r-modal.side-left,
  .r-modal.side-right {
    max-width: 100vw !important;
  }
  .r-modal-head { padding: 12px 14px; }
  .r-modal-head h2 { font-size: 0.9rem; }
  .r-modal-body { padding: 12px 14px; font-size: 0.9rem; }
  .r-modal-foot { padding: 8px 14px; gap: 6px; }
  .btn-sm { padding: 6px 10px; font-size: 0.75rem; }
  background: var(--paper);
}

/* ── Karne Modal Table ── */
.karne-wrap { overflow-x: auto; }
.karne-tablo {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.82rem;
  white-space: nowrap;
}
.karne-tablo thead th {
  background: #1a2332;
  color: rgba(255,255,255,0.7);
  padding: 9px 10px;
  text-align: center;
  font-size: 0.66rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  border-right: 1px solid rgba(255,255,255,0.06);
}
.karne-tablo thead th:first-child { text-align: left; min-width: 160px; }
.karne-tablo tbody tr { border-bottom: 1px solid var(--paper-dark); }
.karne-tablo tbody tr:last-child { border-bottom: 2px solid var(--border); }
.karne-tablo tbody tr:nth-child(even) td { background: rgba(245,240,232,0.4); }
.karne-tablo tbody tr:hover td { background: rgba(201,168,76,0.06) !important; }
.karne-tablo td {
  padding: 8px 10px;
  text-align: center;
  border-bottom: none;
  border-right: 1px solid var(--paper-dark);
}
.karne-tablo td:first-child { text-align: left; font-weight: 600; }
.karne-tablo tfoot td {
  padding: 10px;
  font-weight: 700;
  background: var(--paper);
  text-align: center;
  font-size: 0.82rem;
  border-top: 2px solid var(--border);
  border-bottom: none;
}
.karne-tablo tfoot td:first-child { text-align: left; }

.basari-chip {
  display: inline-block;
  padding: 2px 7px;
  border-radius: 3px;
  font-size: 0.72rem;
  font-weight: 700;
}
.basari-high { background: rgba(26,107,58,0.12); color: var(--success); }
.basari-mid  { background: rgba(201,168,76,0.15); color: #7a5a20; }
.basari-low  { background: rgba(139,26,26,0.1); color: var(--crimson); }

/* ── Karne Summary Strip ── */
.karne-summary {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  margin-bottom: 20px;
  padding: 16px 20px;
  background: var(--paper);
  border-radius: 6px;
  border: 1px solid var(--border);
}
.karne-sum-item { display: flex; flex-direction: column; gap: 2px; }
.karne-sum-label { font-size: 0.67rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); }
.karne-sum-val   { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--ink); }

/* ── Karşılaştırma Modal ── */
.k-tablo { width: 100%; border-collapse: collapse; font-size: 0.83rem; }
.k-tablo thead th {
  background: #1a2332;
  color: rgba(255,255,255,0.7);
  padding: 10px 12px;
  text-align: center;
  font-size: 0.66rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  border-right: 1px solid rgba(255,255,255,0.06);
  white-space: nowrap;
}
.k-tablo thead th:first-child { text-align: left; min-width: 150px; }
.k-tablo tbody tr { border-bottom: 1px solid var(--paper-dark); }
.k-tablo tbody tr:nth-child(even) td { background: rgba(245,240,232,0.35); }
.k-tablo tbody tr:hover td { background: rgba(201,168,76,0.07) !important; }
.k-tablo td { padding: 9px 12px; text-align: center; border-bottom: none; }
.k-tablo td:first-child { text-align: left; font-weight: 600; }
.k-tablo tfoot td {
  padding: 10px 12px;
  font-weight: 700;
  background: #1a2332;
  color: var(--white);
  text-align: center;
  border-top: 2px solid var(--border);
  font-size: 0.85rem;
}
.k-tablo tfoot td:first-child { text-align: left; }

/* ── Kategori Karşılaştırma ── */
.kat-select-row {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}
.kat-select-row label {
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--muted);
  white-space: nowrap;
}
.kat-select-row select {
  flex: 1;
  max-width: 340px;
  padding: 9px 36px 9px 12px;
}

/* ── Win bar in comparison ── */
.mini-bar-wrap { display: flex; align-items: center; gap: 6px; }
.mini-bar-track { flex: 1; height: 5px; background: var(--paper-dark); border-radius: 3px; overflow: hidden; }
.mini-bar-fill { height: 100%; border-radius: 3px; }

/* ── Checkbox style ── */
input[type="checkbox"].r-chk {
  width: 16px;
  height: 16px;
  cursor: pointer;
  accent-color: var(--gold);
  padding: 0;
}

/* ── Loading placeholder ── */
.r-loading { padding: 32px; text-align: center; color: var(--muted); font-size: 0.875rem; }

/* ═══════════════════════════════════════════
   HARİTA & GRAFİKLER
   ═══════════════════════════════════════════ */

.harita-section {
  background: var(--white);
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
  overflow: hidden;
  margin-bottom: 32px;
  padding-bottom: 20px;
}

.harita-header {
  padding: 18px 22px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 8px;
}

.harita-header h2 {
  font-family: 'Playfair Display', serif;
  font-size: 1rem;
  font-weight: 700;
  color: var(--ink);
  margin: 0;
}

.harita-container {
  display: grid;
  grid-template-columns: 1fr;
  gap: 20px;
  padding: 20px;
  min-height: auto;
}

.harita-container.harita-map-container {
  min-height: 450px;
}

/* Harita */
.harita-map {
  border-radius: 6px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  background: #f5f5f5;
  min-height: 450px;
}

.leaflet-container {
  height: 100%;
  border-radius: 6px;
}

/* Charts - Separated */
.chart-wrapper {
  background: var(--white);
  border-radius: 0;
  padding: 0;
  box-shadow: none;
  display: flex;
  flex-direction: column;
  flex: 1;
  width: 100%;
}

.chart-wrapper.full-width {
  grid-column: 1 / -1;
}

.chart-title {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--ink);
  margin-bottom: 12px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  display: none;
}

#categoryChart, #heatmapChart {
  position: relative;
  width: 100% !important;
  height: auto !important;
  max-height: 400px;
}

.chart-wrapper {
  position: relative;
  min-height: 350px;
}

/* Leaflet Tooltip özelleştirmesi */
.leaflet-tooltip {
  background: rgba(15, 15, 15, 0.9) !important;
  color: white !important;
  border: none !important;
  border-radius: 4px !important;
  padding: 8px 12px !important;
  font-size: 0.85rem !important;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2) !important;
}

.leaflet-tooltip-left::before,
.leaflet-tooltip-right::before {
  border-color: rgba(15, 15, 15, 0.9) !important;
}

/* Province Markers */
.province-marker {
  transition: all 0.2s ease !important;
  cursor: pointer !important;
}

.province-marker:hover {
  filter: brightness(1.15) !important;
  box-shadow: 0 0 12px rgba(0,0,0,0.3) !important;
}

/* Province Popup */
.province-popup {
  font-size: 0.9rem;
  min-width: 180px;
}

.province-popup h3 {
  margin: 0 0 8px 0;
  font-size: 1.1rem;
  color: var(--ink);
}

.province-popup h4 {
  margin: 8px 0 6px 0;
  font-size: 0.9rem;
  color: var(--ink-secondary);
}

.province-popup p {
  margin: 4px 0;
  color: var(--ink);
}

.province-popup ul {
  margin: 0;
  padding-left: 16px;
  list-style: none;
}

.province-popup li {
  padding: 4px 0;
  cursor: pointer;
  color: var(--blue);
  transition: color 0.2s ease;
}

.province-popup li:hover {
  color: var(--blue-dark);
  text-decoration: underline;
}

/* Leaflet Map Container */
#map {
  z-index: 1;
}

.leaflet-popup-content {
  margin: 12px !important;
}

.leaflet-control-attribution {
  display: none !important;
}

/* ═══════════════════════════════════════════
   KATEGORİ ANALİZİ & BAŞARI ORANLARI
   ═══════════════════════════════════════════ */

.kategori-combined-section {
  background: var(--white);
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
  overflow: hidden;
  margin-bottom: 32px;
}

.kategori-combined-container {
  display: grid;
  grid-template-columns: 1fr 1.2fr;
  gap: 0;
  min-height: 500px;
  background: var(--white);
}

/* Kategori Listesi Paneli */
.kategori-list-panel {
  display: flex;
  flex-direction: column;
  border-right: 1px solid var(--border);
  background: var(--white);
}

.kategori-list-header {
  padding: 16px 20px;
  border-bottom: 1px solid var(--border);
  background: rgba(0,0,0,0.02);
}

.kategori-list-header h3 {
  margin: 0;
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--ink);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.kat-list-scrollable {
  flex: 1;
  overflow-y: auto;
  overflow-x: hidden;
  padding: 8px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.kat-list-scrollable::-webkit-scrollbar {
  width: 6px;
}

.kat-list-scrollable::-webkit-scrollbar-track {
  background: transparent;
}

.kat-list-scrollable::-webkit-scrollbar-thumb {
  background: rgba(0,0,0,0.1);
  border-radius: 3px;
}

.kat-list-scrollable::-webkit-scrollbar-thumb:hover {
  background: rgba(0,0,0,0.2);
}

.kat-item {
  padding: 12px;
  border-radius: 6px;
  background: var(--white);
  border: 1px solid var(--border);
  cursor: pointer;
  transition: all 0.2s ease;
}

.kat-item:hover {
  background: rgba(201, 168, 76, 0.05);
  border-color: var(--gold);
  box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.kat-item-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
}

.kat-item-name {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--ink);
}

.kat-item-pct {
  font-size: 0.85rem;
  font-weight: 700;
  padding: 4px 8px;
  border-radius: 4px;
}

.kat-item-pct.pct-high {
  background: #1a6b3a;
  color: white;
}

.kat-item-pct.pct-mid {
  background: #c9a84c;
  color: white;
}

.kat-item-pct.pct-low {
  background: #c94040;
  color: white;
}

.kat-bar-track {
  width: 100%;
  height: 6px;
  background: rgba(0,0,0,0.1);
  border-radius: 3px;
  overflow: hidden;
  margin-bottom: 6px;
}

.kat-bar-fill {
  height: 100%;
  border-radius: 3px;
  transition: width 0.3s ease;
}

.kat-bar-fill.bar-high {
  background: #1a6b3a;
}

.kat-bar-fill.bar-mid {
  background: #c9a84c;
}

.kat-bar-fill.bar-low {
  background: #c94040;
}

.kat-item-meta {
  display: flex;
  justify-content: space-between;
  font-size: 0.75rem;
  color: var(--ink-secondary);
  gap: 4px;
}

.kat-item-meta span {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Kategori Şartı Paneli */
.kategori-chart-panel {
  display: flex;
  flex-direction: column;
  background: var(--white);
}

.kategori-chart-header {
  padding: 16px 20px;
  border-bottom: 1px solid var(--border);
  background: rgba(0,0,0,0.02);
}

.kategori-chart-title-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
}

.kategori-chart-header h3 {
  margin: 0;
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--ink);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  flex: 1;
}

.kategori-chart-buttons {
  display: flex;
  gap: 8px;
}

.btn-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  border-radius: 4px;
  border: 1px solid var(--border);
  background: var(--white);
  cursor: pointer;
  transition: all 0.2s ease;
  font-size: 1.1rem;
  color: var(--ink-secondary);
}

.btn-icon:hover {
  background: rgba(201, 168, 76, 0.1);
  border-color: var(--gold);
  color: var(--gold);
}

.btn-icon:active {
  transform: scale(0.95);
}

.kategori-chart-panel .chart-wrapper {
  flex: 1;
  padding: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 350px;
  background: var(--white);
}

/* ═══════════════════════════════════════════
   MODAL FULLSCREEN
   ═══════════════════════════════════════════ */

.modal-fullscreen {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10000;
  animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.modal-fullscreen-content {
  background: var(--white);
  border-radius: 12px;
  width: 90vw;
  height: 90vh;
  max-width: 1200px;
  display: flex;
  flex-direction: column;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideUp 0.3s ease;
}

@keyframes slideUp {
  from {
    transform: translateY(30px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.modal-fullscreen-header {
  padding: 20px 24px;
  border-bottom: 1px solid var(--border);
  background: rgba(0, 0, 0, 0.02);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-fullscreen-header h2 {
  margin: 0;
  font-size: 1.3rem;
  font-weight: 600;
  color: var(--ink);
  flex: 1;
}

.modal-controls {
  display: flex;
  gap: 8px;
}

.modal-fullscreen-body {
  flex: 1;
  padding: 24px;
  overflow: auto;
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-fullscreen-body canvas {
  max-width: 100%;
  height: auto !important;
}

.btn-close-modal {
  color: var(--ink-secondary);
  font-size: 1.2rem;
}

.btn-close-modal:hover {
  background: rgba(201, 0, 0, 0.1);
  border-color: #c94040;
  color: #c94040;
}

/* Tablet Responsive */
@media (max-width: 1000px) {
  .harita-map {
    min-height: 350px;
  }

  .chart-wrapper {
    min-height: 300px;
  }

  /* Kategori Combined - Tablet */
  .kategori-combined-container {
    grid-template-columns: 1fr 1fr;
    min-height: 400px;
  }

  .kategori-chart-panel .chart-wrapper {
    min-height: 300px;
  }
}

/* Mobile Responsive */
@media (max-width: 768px) {
  .harita-section {
    margin-bottom: 16px;
  }

  .harita-header {
    padding: 14px 16px;
  }

  .harita-header h2 {
    font-size: 0.95rem;
  }

  .harita-container {
    padding: 12px;
    gap: 12px;
  }

  .harita-map {
    min-height: 280px;
  }

  .chart-wrapper {
    min-height: 250px;
  }

  /* Kategori Combined - Mobile */
  .kategori-combined-container {
    grid-template-columns: 1fr;
    min-height: auto;
  }

  .kategori-list-panel {
    border-right: none;
    border-bottom: 1px solid var(--border);
    max-height: 300px;
    min-height: 200px;
  }

  .kategori-list-header {
    padding: 12px 16px;
  }

  .kat-list-scrollable {
    padding: 6px;
  }

  .kategori-chart-panel {
    min-height: 300px;
  }

  .kategori-chart-panel .chart-wrapper {
    padding: 12px;
    min-height: 250px;
  }
}
</style>

<!-- PAGE HEADER -->
<div class="r-topbar">
  <div class="r-topbar-left">
    <h1>Raporlar</h1>
    <p>{{ $donem_meta['ad'] ?? 'Dönem seçilmedi' }} &middot; {{ $toplam_sube }} şube</p>
  </div>
  <div class="r-topbar-right">
    <select class="r-donem-select" onchange="if(this.value) window.location.href='{{ route('raporlar') }}?donem='+encodeURIComponent(this.value)">
      <option value="">-- Dönem seçin --</option>
      @foreach ($donemler as $d)
        @php $slug = \Illuminate\Support\Str::slug($d['ad']); @endphp
        <option value="{{ $slug }}" {{ $d['id'] === $secilen_id ? 'selected' : '' }}>
          {{ $d['ad'] }}
        </option>
      @endforeach
    </select>
    <button class="btn btn-gold btn-sm" onclick="topluExcelIndir()" title="Tüm şubelerin karnesini Excel olarak indir">
      &#8659; Excel İndir
    </button>
  </div>
</div>

@if (!$secilen_id)

<!-- DÖNEM SEÇİLMEDİ - BOŞ EKRAN -->
<div style="padding: 60px 24px; text-align: center; color: var(--muted);">
  <div style="font-size: 3rem; margin-bottom: 16px;">📋</div>
  <div style="font-size: 1.1rem; font-weight: 600; margin-bottom: 8px;">Dönem Seçin</div>
  <div style="font-size: 0.875rem;">Başlamak için yukarıdan bir dönem seçiniz</div>
</div>

@elseif (empty($sube_sonuclari))

<!-- EMPTY STATE -->
<div class="r-panel">
  <div class="r-empty">
    <div class="r-empty-icon">&#128202;</div>
    <div class="r-empty-title">Henüz puanlama verisi yok</div>
    <div class="r-empty-sub">Bu dönem için hiç şube verisi bulunamadı.</div>
    <a href="{{ route('puanlama') }}{{ $secilen_id ? '?donem=' . urlencode($secilen_id) : '' }}" class="btn btn-gold btn-sm">
      &#9998; Puanlamaya Git
    </a>
  </div>
</div>

@else

<!-- KPI KARTLARI -->
<div class="kpi-grid">

  <div class="kpi-card kpi-navy">
    <span class="kpi-icon">&#9634;</span>
    <div class="kpi-label">Toplam Şube</div>
    <div class="kpi-value">{{ $toplam_sube }}</div>
    <div class="kpi-sub">Bu dönemde aktif</div>
  </div>

  <div class="kpi-card kpi-gold">
    <span class="kpi-icon">&#9733;</span>
    <div class="kpi-label">Ortalama Puan</div>
    <div class="kpi-value">{{ $ort_puan }}</div>
    <div class="kpi-sub">/ {{ $toplam_max_puan }} maksimum</div>
  </div>

  <div class="kpi-card kpi-green">
    <span class="kpi-icon">&#9670;</span>
    <div class="kpi-label">1. Sıra</div>
    <div class="kpi-value" style="font-size:1.4rem;margin-top:4px">{{ $birinci_sube['sube_adi'] ?? '-' }}</div>
    <div class="kpi-sub">
      @if ($birinci_sube)
        {{ $birinci_sube['toplam'] }} puan &middot; %{{ $birinci_sube['oran'] }}
      @endif
    </div>
  </div>

  <div class="kpi-card kpi-gray">
    <span class="kpi-icon">&#9673;</span>
    <div class="kpi-label">Katılım Oranı</div>
    <div class="kpi-value">%{{ $katilim_oran }}</div>
    <div class="kpi-sub">{{ $toplam_sube }} / {{ count($subeler_list) }} şube</div>
  </div>

</div>

<!-- ACTION ROW -->
<div class="r-actions">
  <button class="btn btn-outline btn-sm" onclick="selectAllAndCompare()">
    &#128269; Tüm Şubeleri Karşılaştır
  </button>
  <button class="btn btn-outline btn-sm" onclick="acKategoriKarsilastirmaModal()">
    &#128202; Kategori Karşılaştır
  </button>
</div>

<!-- MAIN GRID: Sıralama + Kategori Analiz -->
<div class="r-grid">

  <!-- SOL: Şube Sıralaması -->
  <div class="r-panel">
    <div class="r-panel-head">
      <span class="r-panel-title">Şube Sıralaması</span>
      <span class="r-panel-meta">{{ count($sube_sonuclari) }} şube &middot; {{ $donem_meta['ad'] ?? '' }}</span>
    </div>
    <div class="r-panel-body">
      <table class="sira-tablo" id="sira-tablo">
        <thead>
          <tr>
            <th class="col-check">
              <input type="checkbox" class="r-chk" id="chk-all" onchange="toggleSelectAll(this)" title="Tümünü seç">
            </th>
            <th class="col-rank">#</th>
            <th class="col-sube">Şube</th>
            <th class="col-num">Üye</th>
            <th class="col-num">Puan</th>
            <th class="col-bar">Başarı</th>
          </tr>
        </thead>
        <tbody>
          @php foreach ($sube_sonuclari as $i => $s):
            $rank_cls = $i === 0 ? 'rank-gold' : ($i === 1 ? 'rank-silver' : ($i === 2 ? 'rank-bronze' : 'rank-normal'));
            $oran = $s['oran'];
            $bar_cls = $oran >= 80 ? 'bar-high' : ($oran >= 50 ? 'bar-mid' : 'bar-low');
            $pct_cls = $oran >= 80 ? 'pct-high' : ($oran >= 50 ? 'pct-mid' : 'pct-low'); @endphp
          <tr onclick="acKarnesModal('{{ $s['sube_id'] }}')" data-sube="{{ $s['sube_id'] }}">
            <td class="col-check" onclick="event.stopPropagation()">
              <input type="checkbox" class="r-chk sube-chk"
                     value="{{ $s['sube_id'] }}"
                     onchange="updateCompareBar()">
            </td>
            <td class="col-rank">
              <span class="rank-badge {{ $rank_cls }}">{{ $i+1 }}</span>
            </td>
            <td class="col-sube">
              <span class="sube-name-link">{{ $s['sube_adi'] }}</span>
              @if ($s['ilce'] || $s['il'])
                <span class="sube-sub-info">{{ trim($s['ilce'] . ($s['ilce'] && $s['il'] ? ', ' : '') . $s['il']) }}</span>
              @endif
            </td>
            <td class="col-num" style="color:var(--muted)">{{ $s['uye_sayisi'] }}</td>
            <td class="col-num" style="font-family:'Playfair Display',serif;font-weight:700">{{ $s['toplam'] }}</td>
            <td class="col-bar">
              <div class="bar-wrap">
                <div class="bar-track">
                  <div class="bar-fill {{ $bar_cls }}" style="width:{{ min(100,$oran) }}%"></div>
                </div>
                <span class="bar-pct {{ $pct_cls }}">%{{ $oran }}</span>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Compare Bar -->
    <div class="compare-bar" id="compare-bar">
      <div class="compare-bar-label">
        Seçilen: <span id="compare-count">0</span>
      </div>
      <div class="compare-actions">
        <button class="btn btn-primary btn-sm" onclick="acSubeKarsilastirmaModal()">Karşılaştır</button>
        <button class="btn btn-outline btn-sm" onclick="acKategoriKarsilastirmaModal()">Kategori Analiz</button>
      </div>
    </div>
  </div>

  <!-- KATEGORİ ANALİZİ & BAŞARI ORANLARI (BİRLEŞTİRİLMİŞ) -->
  <div class="harita-section kategori-combined-section">
    <div class="harita-header">
      <span>📊</span>
      <h2>Kategori Analizi & Başarı Oranları</h2>
    </div>
    <div class="kategori-combined-container">
      <!-- SOL: Kategori Listesi (Scrollable) -->
      <div class="kategori-list-panel">
        <div class="kategori-list-header">
          <h3>{{ count($kategoriler) }} Kategori</h3>
        </div>
        <div class="kat-list-scrollable">
          @php foreach ($kategoriler as $kat):
            $ana = $kat_analizler[$kat['id']] ?? null;
            $kat_ort = $ana ? $ana['ort'] : 0;
            $kat_max = $kat['puan_max'];
            $kat_pct = $kat_max > 0 ? min(100, round($kat_ort / $kat_max * 100)) : 0;
            $k_bar = $kat_pct >= 80 ? 'bar-high' : ($kat_pct >= 50 ? 'bar-mid' : 'bar-low');
            $k_pct = $kat_pct >= 80 ? 'pct-high' : ($kat_pct >= 50 ? 'pct-mid' : 'pct-low'); @endphp
          <div class="kat-item" onclick="acKategoriDetayModal('{{ $kat['id'] }}')"
               title="Kategori detayını gör">
            <div class="kat-item-top">
              <span class="kat-item-name">{{ $kat['ad'] }}</span>
              <span class="kat-item-pct {{ $k_pct }}">%{{ $kat_pct }}</span>
            </div>
            <div class="kat-bar-track">
              <div class="kat-bar-fill {{ $k_bar }}" style="width:{{ $kat_pct }}%"></div>
            </div>
            @if ($ana)
            <div class="kat-item-meta">
              <span>Ort: {{ $ana['ort'] }} / {{ $kat_max }}</span>
              <span>En iyi: {{ $ana['en_iyi_sube'] }}</span>
            </div>
            @endif
          </div>
          @endforeach
        </div>
      </div>

      <!-- SAĞ: Kategori Başarı Oranları Şartı -->
      <div class="kategori-chart-panel">
        <div class="kategori-chart-header">
          <div class="kategori-chart-title-row">
            <h3>Başarı Oranları</h3>
            <div class="kategori-chart-buttons">
              <button class="btn-icon btn-expand" onclick="expandKategoriChart()" title="Büyüt">
                <span>⛶</span>
              </button>
              <button class="btn-icon btn-download" onclick="downloadKategoriChart()" title="İndir">
                <span>⬇</span>
              </button>
            </div>
          </div>
        </div>
        <div class="chart-wrapper">
          <canvas id="categoryChart"></canvas>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- HARİTA SEKSİYONU -->
<div class="harita-section">
  <div class="harita-header">
    <span>🗺️</span>
    <h2>Coğrafi Analiz & Başarı Haritası</h2>
  </div>
  <div class="harita-container">
    <div class="harita-map" id="map"></div>
  </div>
</div>

@endif

<!-- ═══════════════════════════════════════════════════════════
     MODAL 1: KARNES
     ═══════════════════════════════════════════════════════════ -->
<div id="karnes-modal" class="r-modal-bg" onclick="modalBgKapat(event,'karnes-modal')">
  <div class="r-modal" onclick="event.stopPropagation()">
    <div class="r-modal-head">
      <h2 id="karnes-baslik">Karne</h2>
      <button class="r-modal-close" onclick="kapatModal('karnes-modal')">&#215;</button>
    </div>
    <div class="r-modal-body">
      <div id="karnes-summary" class="karne-summary"></div>
      <div class="karne-wrap">
        <table class="karne-tablo" id="karnes-tablo"></table>
      </div>
    </div>
    <div class="r-modal-foot">
      <button class="btn btn-gold btn-sm" onclick="excelKarnesIndir()">&#8659; Excel İndir</button>
      <button class="btn btn-outline btn-sm" onclick="kapatModal('karnes-modal')">Kapat</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     MODAL 2: ŞUBE KARŞILAŞTIRMA
     ═══════════════════════════════════════════════════════════ -->
<div id="ksube-modal" class="r-modal-bg" onclick="modalBgKapat(event,'ksube-modal')">
  <div class="r-modal" onclick="event.stopPropagation()">
    <div class="r-modal-head">
      <h2>Şube Karşılaştırması</h2>
      <button class="r-modal-close" onclick="kapatModal('ksube-modal')">&#215;</button>
    </div>
    <div class="r-modal-body">
      <div style="overflow-x:auto">
        <table class="k-tablo" id="ksube-tablo"></table>
      </div>
    </div>
    <div class="r-modal-foot">
      <button class="btn btn-gold btn-sm" onclick="excelKarsilastirmaIndir('sube')">&#8659; Excel İndir</button>
      <button class="btn btn-outline btn-sm" onclick="kapatModal('ksube-modal')">Kapat</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     MODAL 3: KATEGORİ KARŞILAŞTIRMA
     ═══════════════════════════════════════════════════════════ -->
<div id="kkat-modal" class="r-modal-bg" onclick="modalBgKapat(event,'kkat-modal')">
  <div class="r-modal r-modal-sm" onclick="event.stopPropagation()">
    <div class="r-modal-head">
      <h2>Kategori Karşılaştırması</h2>
      <button class="r-modal-close" onclick="kapatModal('kkat-modal')">&#215;</button>
    </div>
    <div class="r-modal-body">
      <div class="kat-select-row">
        <label>Kategori:</label>
        <select id="kat-sec" onchange="renderKatKarsilastirma(this.value)">
          <option value="">-- Seçin --</option>
          @foreach ($kategoriler as $kat)
            <option value="{{ $kat['id'] }}">{{ $kat['ad'] }}</option>
          @endforeach
        </select>
      </div>
      <div id="kkat-tablo-wrap"></div>
    </div>
    <div class="r-modal-foot">
      <button class="btn btn-gold btn-sm" onclick="excelKarsilastirmaIndir('kategori')">&#8659; Excel İndir</button>
      <button class="btn btn-outline btn-sm" onclick="kapatModal('kkat-modal')">Kapat</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     MODAL 4: KATEGORİ DETAY (sıralaması)
     ═══════════════════════════════════════════════════════════ -->
<div id="katdet-modal" class="r-modal-bg" onclick="modalBgKapat(event,'katdet-modal')">
  <div class="r-modal r-modal-sm" onclick="event.stopPropagation()">
    <div class="r-modal-head">
      <h2 id="katdet-baslik">Kategori Detayı</h2>
      <button class="r-modal-close" onclick="kapatModal('katdet-modal')">&#215;</button>
    </div>
    <div class="r-modal-body">
      <div id="katdet-icerik"></div>
    </div>
    <div class="r-modal-foot">
      <button class="btn btn-outline btn-sm" onclick="kapatModal('katdet-modal')">Kapat</button>
    </div>
  </div>
</div>

<script>
/* ── DATA ── */
const SUBELER    = {{ $subeleri_json }};
const KATEGORILER = {{ $kategorileri_json }};
const AY_ADLARI  = {{ $ay_adlari_json }};
const KAT_ANALIZ = {{ $kat_analizler_json }};
const KAT_ANALIZLERI = {{ $kat_analizler_json }};  // Harita.js uyumluluğu
const SUBE_SONUCLARI = {{ $subeleri_json }};       // Heatmap için
const HARITA_VERI = {{ json_encode($harita_veri ?? []) }};  // Harita verileri
const SECILEN_DONEM = {{ json_encode($secilen_id) }};

// Make data globally accessible for harita.js
window.KATEGORILER = KATEGORILER;
window.KAT_ANALIZ = KAT_ANALIZ;
window.SUBELER = SUBELER;
window.SUBE_SONUCLARI = SUBE_SONUCLARI;
window.HARITA_VERI = HARITA_VERI;
window.AY_ADLARI = AY_ADLARI;

let secilenKarnesId = null;
let secilenSubeler  = [];

/* ══════════════════════════════════
   UTIL
   ══════════════════════════════════ */
function basariPct(yillik, hedef) {
  return hedef > 0 ? Math.min(100, Math.round((yillik / hedef) * 100)) : 0;
}
function basariCls(pct) {
  return pct >= 80 ? 'basari-high' : (pct >= 50 ? 'basari-mid' : 'basari-low');
}
function barCls(pct) {
  return pct >= 80 ? 'bar-high' : (pct >= 50 ? 'bar-mid' : 'bar-low');
}
function pctCls(pct) {
  return pct >= 80 ? 'pct-high' : (pct >= 50 ? 'pct-mid' : 'pct-low');
}
function e(str) {
  const d = document.createElement('div');
  d.textContent = str ?? '';
  return d.innerHTML;
}

/* ══════════════════════════════════
   MODAL HELPERS
   ══════════════════════════════════ */
function acModal(id) {
  const newModal = document.getElementById(id);
  const openModals = document.querySelectorAll('.r-modal-bg.open');

  // Desktop'ta (1024px+) yan yana göster
  if (window.innerWidth >= 1024 && openModals.length > 0) {
    // Açık modal(lar)ı sol tarafta göster
    openModals.forEach(m => {
      m.querySelector('.r-modal')?.classList.add('side-left');
    });
    // Yeni modal'ı sağ tarafta göster
    newModal.querySelector('.r-modal')?.classList.add('side-right');
  } else {
    // Mobilde, açık modal'ları kapat
    openModals.forEach(m => m.classList.remove('open'));
  }

  // Z-index'i arttır (yeni modal üstte olsun)
  let maxZ = 900;
  openModals.forEach(m => {
    const z = parseInt(window.getComputedStyle(m).zIndex);
    if (z > maxZ) maxZ = z;
  });
  newModal.style.zIndex = (maxZ + 1);

  newModal.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function kapatModal(id) {
  const modal = document.getElementById(id);
  modal.classList.remove('open');
  modal.style.zIndex = '';  // z-index'i sıfırla

  // Side class'larını kaldır
  modal.querySelector('.r-modal')?.classList.remove('side-left', 'side-right');

  // Diğer açık modal'ları kontrol et
  const openModals = document.querySelectorAll('.r-modal-bg.open');
  if (openModals.length === 0) {
    document.body.style.overflow = '';
  } else {
    // Son kalan modal'ı normal yap (side class'ları kaldır)
    openModals[openModals.length - 1]
      .querySelector('.r-modal')?.classList.remove('side-left', 'side-right');
  }
}
function modalBgKapat(ev, id) {
  if (ev.target === document.getElementById(id)) kapatModal(id);
}
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.r-modal-bg.open').forEach(m => {
      m.classList.remove('open');
    });
    document.body.style.overflow = '';
  }
});

/* ══════════════════════════════════
   CHECKBOX / COMPARE BAR
   ══════════════════════════════════ */
function toggleSelectAll(cb) {
  document.querySelectorAll('.sube-chk').forEach(c => c.checked = cb.checked);
  updateCompareBar();
}
function updateCompareBar() {
  secilenSubeler = Array.from(document.querySelectorAll('.sube-chk:checked')).map(c => c.value);
  const bar = document.getElementById('compare-bar');
  const cnt = document.getElementById('compare-count');
  if (secilenSubeler.length > 0) {
    bar.classList.add('show');
    cnt.textContent = secilenSubeler.length;
  } else {
    bar.classList.remove('show');
  }
  // sync select-all checkbox
  const all = document.querySelectorAll('.sube-chk');
  const chkAll = document.getElementById('chk-all');
  if (chkAll) {
    chkAll.indeterminate = secilenSubeler.length > 0 && secilenSubeler.length < all.length;
    chkAll.checked = secilenSubeler.length === all.length && all.length > 0;
  }
}
function selectAllAndCompare() {
  document.querySelectorAll('.sube-chk').forEach(c => c.checked = true);
  updateCompareBar();
  acSubeKarsilastirmaModal();
}

/* ══════════════════════════════════
   MODAL 1 — KARNES
   ══════════════════════════════════ */
function acKarnesModal(subeId) {
  const sube = SUBELER.find(s => s.sube_id === subeId);
  if (!sube) return;
  secilenKarnesId = subeId;

  document.getElementById('karnes-baslik').textContent = 'Karne: ' + sube.sube_adi;

  // Summary strip
  const pct = sube.max > 0 ? Math.min(100, Math.round(sube.toplam / sube.max * 100)) : 0;
  document.getElementById('karnes-summary').innerHTML = `
    <div class="karne-sum-item">
      <span class="karne-sum-label">Şube</span>
      <span class="karne-sum-val">${e(sube.sube_adi)}</span>
    </div>
    <div class="karne-sum-item">
      <span class="karne-sum-label">İl</span>
      <span class="karne-sum-val">${e(sube.il || '-')}</span>
    </div>
    <div class="karne-sum-item">
      <span class="karne-sum-label">Üye</span>
      <span class="karne-sum-val">${sube.uye_sayisi}</span>
    </div>
    <div class="karne-sum-item">
      <span class="karne-sum-label">Toplam Puan</span>
      <span class="karne-sum-val">${sube.toplam} / ${sube.max}</span>
    </div>
    <div class="karne-sum-item">
      <span class="karne-sum-label">Başarı</span>
      <span class="karne-sum-val"><span class="basari-chip ${basariCls(pct)}">%${pct}</span></span>
    </div>
  `;

  // Build table
  const ayKeys = Object.keys(AY_ADLARI).sort();
  let h = '<thead><tr>';
  h += '<th>Kategori</th>';
  ayKeys.forEach(k => h += `<th>${AY_ADLARI[k].substring(0,3)}</th>`);
  h += '<th>Toplam / Hedef</th><th>Başarı %</th>';
  h += '</tr></thead><tbody>';

  KATEGORILER.forEach(kat => {
    const sc = (sube.scores || {})[kat.id] || {};
    const veriler = sube.veriler || {};
    h += '<tr>';
    h += `<td>${e(kat.ad || kat.id)}</td>`;
    ayKeys.forEach(k => {
      const val = (veriler[k] && veriler[k][kat.id]) ? veriler[k][kat.id] : 0;
      h += `<td>${val ?? ''}</td>`;
    });
    const yillik = sc.yillik || 0;
    const hedef  = sc.hedef  || 0;
    const bp     = basariPct(yillik, hedef);
    h += `<td style="font-weight:600">${yillik} / ${Math.round(hedef)}</td>`;
    h += `<td><span class="basari-chip ${basariCls(bp)}">%${bp}</span></td>`;
    h += '</tr>';
  });

  h += '</tbody><tfoot><tr>';
  h += '<td>TOPLAM</td>';
  ayKeys.forEach(() => h += '<td></td>');
  const totalBp = sube.max > 0 ? Math.min(100, Math.round(sube.toplam / sube.max * 100)) : 0;
  h += `<td style="font-family:'Playfair Display',serif">${sube.toplam} / ${sube.max}</td>`;
  h += `<td><span class="basari-chip ${basariCls(totalBp)}">%${totalBp}</span></td>`;
  h += '</tr></tfoot>';

  document.getElementById('karnes-tablo').innerHTML = h;
  acModal('karnes-modal');
}

function excelKarnesIndir() {
  if (!secilenKarnesId) return;
  window.location.href = '/api/excel_karnes_indir?donem=' + encodeURIComponent(SECILEN_DONEM)
    + '&sube=' + encodeURIComponent(secilenKarnesId);
}

/* ══════════════════════════════════
   MODAL 2 — ŞUBE KARŞILAŞTIRMA
   ══════════════════════════════════ */
function acSubeKarsilastirmaModal() {
  if (secilenSubeler.length < 2) {
    alert('En az 2 şube seçin');
    return;
  }
  renderSubeKarsilastirma();
  acModal('ksube-modal');
}

function renderSubeKarsilastirma() {
  const subeler = secilenSubeler.map(id => SUBELER.find(s => s.sube_id === id)).filter(Boolean);
  let h = '<thead><tr><th>Kategori</th>';
  subeler.forEach(s => h += `<th>${e(s.sube_adi)}</th>`);
  h += '</tr></thead><tbody>';

  KATEGORILER.forEach(kat => {
    h += `<tr><td>${e(kat.ad || kat.id)}</td>`;
    subeler.forEach(s => {
      const sc  = (s.scores || {})[kat.id] || {};
      const yillik = sc.yillik || 0;
      const hedef  = sc.hedef  || 0;
      const bp     = basariPct(yillik, hedef);
      h += `<td>
        <div class="mini-bar-wrap">
          <div class="mini-bar-track" style="min-width:50px">
            <div class="mini-bar-fill ${barCls(bp)}" style="width:${bp}%;height:5px;border-radius:3px"></div>
          </div>
          <span class="${pctCls(bp)}" style="font-size:0.76rem;font-weight:700;white-space:nowrap">%${bp}</span>
        </div>
        <small style="color:var(--muted)">${yillik}/${Math.round(hedef)}</small>
      </td>`;
    });
    h += '</tr>';
  });

  h += '</tbody><tfoot><tr><td>GENEL BAŞARI</td>';
  subeler.forEach(s => {
    const bp = s.max > 0 ? Math.min(100, Math.round(s.toplam / s.max * 100)) : 0;
    h += `<td><strong>${s.toplam}</strong> <span class="basari-chip ${basariCls(bp)}">%${bp}</span></td>`;
  });
  h += '</tr></tfoot>';

  document.getElementById('ksube-tablo').innerHTML = h;
}

/* ══════════════════════════════════
   MODAL 3 — KATEGORİ KARŞILAŞTIRMA
   ══════════════════════════════════ */
function acKategoriKarsilastirmaModal() {
  if (secilenSubeler.length < 1) {
    // Tüm şubeleri al
    secilenSubeler = SUBELER.map(s => s.sube_id);
  }
  document.getElementById('kat-sec').value = '';
  document.getElementById('kkat-tablo-wrap').innerHTML = '';
  acModal('kkat-modal');
}

function renderKatKarsilastirma(katId) {
  const wrap = document.getElementById('kkat-tablo-wrap');
  if (!katId) { wrap.innerHTML = ''; return; }

  const kat = KATEGORILER.find(k => k.id === katId);
  const subeler = secilenSubeler.length > 0
    ? secilenSubeler.map(id => SUBELER.find(s => s.sube_id === id)).filter(Boolean)
    : SUBELER;

  const rows = subeler.map(s => {
    const sc    = (s.scores || {})[katId] || {};
    const yillik = sc.yillik || 0;
    const hedef  = sc.hedef  || 0;
    const bp     = basariPct(yillik, hedef);
    return { sube: s, yillik, hedef, bp };
  }).sort((a,b) => b.bp - a.bp);

  let h = `<table class="k-tablo">
    <thead><tr>
      <th>#</th><th>Şube</th><th>Yıllık / Hedef</th><th>Başarı %</th>
    </tr></thead><tbody>`;

  rows.forEach((r, i) => {
    h += `<tr>
      <td style="color:var(--muted)">${i+1}</td>
      <td style="cursor:pointer; color:var(--gold); font-weight:500;" onclick="acKarnesModal('${r.sube.sube_id}')" title="Karneyi aç">${e(r.sube.sube_adi)}</td>
      <td>${r.yillik} / ${Math.round(r.hedef)}</td>
      <td>
        <div class="bar-wrap">
          <div class="bar-track" style="min-width:80px">
            <div class="bar-fill ${barCls(r.bp)}" style="width:${r.bp}%"></div>
          </div>
          <span class="bar-pct ${pctCls(r.bp)}">%${r.bp}</span>
        </div>
      </td>
    </tr>`;
  });

  h += '</tbody></table>';
  wrap.innerHTML = h;
}

/* ══════════════════════════════════
   MODAL 4 — KATEGORİ DETAY
   ══════════════════════════════════ */
function acKategoriDetayModal(katId) {
  const kat  = KATEGORILER.find(k => k.id === katId);
  const ana  = KAT_ANALIZ[katId];
  if (!kat) return;

  document.getElementById('katdet-baslik').textContent = kat.ad || kat.id;

  const rows = SUBELER.map(s => {
    const sc     = (s.scores || {})[katId] || {};
    const yillik = sc.yillik || 0;
    const hedef  = sc.hedef  || 0;
    const bp     = basariPct(yillik, hedef);
    return { sube: s, yillik, hedef, bp };
  }).sort((a,b) => b.bp - a.bp);

  let h = '';
  if (ana) {
    const anaBp = kat.puan_max > 0 ? Math.min(100, Math.round(ana.ort / kat.puan_max * 100)) : 0;
    h += `<div class="karne-summary" style="margin-bottom:16px">
      <div class="karne-sum-item">
        <span class="karne-sum-label">Ort. Puan</span>
        <span class="karne-sum-val">${ana.ort}</span>
      </div>
      <div class="karne-sum-item">
        <span class="karne-sum-label">Ort. Başarı</span>
        <span class="karne-sum-val"><span class="basari-chip ${basariCls(anaBp)}">%${anaBp}</span></span>
      </div>
      <div class="karne-sum-item">
        <span class="karne-sum-label">En İyi</span>
        <span class="karne-sum-val" style="font-size:1rem">${e(ana.en_iyi_sube)}</span>
      </div>
      <div class="karne-sum-item">
        <span class="karne-sum-label">En Düşük</span>
        <span class="karne-sum-val" style="font-size:1rem">${e(ana.en_kotu_sube)}</span>
      </div>
    </div>`;
  }

  h += `<table class="k-tablo">
    <thead><tr><th>#</th><th>Şube</th><th>Yıllık / Hedef</th><th>Başarı</th></tr></thead>
    <tbody>`;
  rows.forEach((r, i) => {
    h += `<tr>
      <td style="color:var(--muted);font-size:0.8rem">${i+1}</td>
      <td>${e(r.sube.sube_adi)}</td>
      <td>${r.yillik} / ${Math.round(r.hedef)}</td>
      <td>
        <div class="bar-wrap">
          <div class="bar-track" style="min-width:70px">
            <div class="bar-fill ${barCls(r.bp)}" style="width:${r.bp}%"></div>
          </div>
          <span class="bar-pct ${pctCls(r.bp)}">%${r.bp}</span>
        </div>
      </td>
    </tr>`;
  });
  h += '</tbody></table>';

  document.getElementById('katdet-icerik').innerHTML = h;
  acModal('katdet-modal');
}

/* ══════════════════════════════════
   EXCEL İNDİRME
   ══════════════════════════════════ */
function topluExcelIndir() {
  if (!SUBELER.length) { alert('Henüz veri yok'); return; }
  window.location.href = '/api/excel_toplu_indir?donem=' + encodeURIComponent(SECILEN_DONEM);
}
function excelKarsilastirmaIndir(tip) {
  const subeParam = secilenSubeler.join(',');
  const katParam  = tip === 'kategori' ? (document.getElementById('kat-sec').value || '') : '';
  let url = '/api/excel_karsilastirma_indir?donem=' + encodeURIComponent(SECILEN_DONEM)
          + '&subeler=' + encodeURIComponent(subeParam)
          + '&tip=' + encodeURIComponent(tip);
  if (katParam) url += '&kategori=' + encodeURIComponent(katParam);
  window.location.href = url;
}
</script>

<!-- HARİTA & GRAFİKLER Script'i -->
<script src="{{ asset('js/harita.js') }}?v=13"></script>

<!-- TÜRKİYE HARİTASI Script'i -->
<script src="{{ asset('js/map-init.js') }}?v=2"></script>

@endsection
