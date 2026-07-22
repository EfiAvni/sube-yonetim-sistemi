/**
 * TÜRKİYE HARİTASI - Turkey Map with Leaflet
 * Interactive provinces colored by success percentage
 */

let turkeyMap = null;
let provinceMarkers = [];

// Color function (improved colors for better visibility)
function getSuccessColor(pct) {
  if (pct >= 80) return '#27ae60';      // Dark green - Excellent
  if (pct >= 70) return '#52be80';      // Light green - Good
  if (pct >= 50) return '#f39c12';      // Orange - Fair
  if (pct >= 40) return '#e74c3c';      // Light red - Poor
  if (pct > 0)   return '#c0392b';      // Dark red - Very poor
  return '#95a5a6';                     // Gray - No data
}

// Initialize Turkey Map
function initTurkeyMap() {
  const mapContainer = document.getElementById('map');
  if (!mapContainer) return;

  // Create map centered on Turkey
  if (turkeyMap) turkeyMap.remove();

  turkeyMap = L.map('map', {
    center: [38.9637, 35.2433],
    zoom: 5,
    minZoom: 4,
    maxZoom: 10,
    scrollWheelZoom: true,
    attributionControl: false
  });

  // Add base layer
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 19
  }).addTo(turkeyMap);

  // Load provinces GeoJSON
  fetch('/assets/turkey-provinces.geojson')
    .then(response => response.json())
    .then(data => {
      addProvinceMarkers(data.features);
    })
    .catch(err => console.error('Error loading provinces GeoJSON:', err));
}

// Add province markers with success data
function addProvinceMarkers(features) {
  // Build province data from SUBE_SONUCLARI
  const provinceData = buildProvinceData();

  features.forEach(feature => {
    const provinceName = feature.properties.name;
    const coords = feature.geometry.coordinates;

    // Get data for this province
    const data = provinceData[provinceName] || {
      success_pct: 0,
      branches: []
    };

    // Skip provinces with no data (no branches with scores)
    if (!data.branches || data.branches.length === 0) {
      return;
    }

    const color = getSuccessColor(data.success_pct);

    // Create circle marker
    const marker = L.circleMarker([coords[1], coords[0]], {
      radius: data.branches.length > 0 ? 12 : 8,
      fillColor: color,
      color: 'rgba(0,0,0,0.1)',
      weight: 1.5,
      opacity: 1,
      fillOpacity: 0.85,
      className: 'province-marker'
    }).addTo(turkeyMap);

    // Build tooltip content
    let tooltipContent = `<strong>${provinceName}</strong><br>`;
    tooltipContent += `Başarı Oranı: <strong>${data.success_pct.toFixed(1)}%</strong><br>`;

    if (data.branches.length > 0) {
      tooltipContent += `<hr style="margin: 6px 0; border: none; border-top: 1px solid rgba(255,255,255,0.3);">`;
      data.branches.forEach(branch => {
        tooltipContent += `${branch.sube_adi}: <strong>${branch.oran.toFixed(1)}%</strong><br>`;
      });
    }

    // Add tooltip
    marker.bindTooltip(tooltipContent, {
      permanent: false,
      className: 'province-tooltip',
      direction: 'top',
      offset: [0, -10]
    });

    // Add popup with full details
    let popupContent = `<div class="province-popup">
      <h3>${provinceName}</h3>
      <p><strong>Başarı Oranı:</strong> ${data.success_pct.toFixed(1)}%</p>`;

    if (data.branches.length > 0) {
      popupContent += `<h4>Şubeler:</h4><ul>`;
      data.branches.forEach(branch => {
        popupContent += `<li data-sube-id="${branch.sube_id}">
          ${branch.sube_adi}: <strong>${branch.oran.toFixed(1)}%</strong>
        </li>`;
      });
      popupContent += `</ul></div>`;
    }

    marker.bindPopup(popupContent);

    // Click handler for branch selection
    marker.on('click', function() {
      if (data.branches.length === 1) {
        // Open Karne modal for single branch
        openKarneModal(data.branches[0].sube_id);
      }
    });

    // Add click handlers to branch list items in popup
    marker.on('popupopen', function() {
      const popup = marker.getPopup();
      const popupElement = popup.getElement();
      if (popupElement) {
        const branchItems = popupElement.querySelectorAll('li[data-sube-id]');
        branchItems.forEach(item => {
          item.style.cursor = 'pointer';
          item.addEventListener('click', function(e) {
            e.stopPropagation();
            const subeId = this.getAttribute('data-sube-id');
            openKarneModal(subeId);
          });
        });
      }
    });

    provinceMarkers.push({marker, province: provinceName, data});
  });
}

// Build province data from SUBE_SONUCLARI
function buildProvinceData() {
  const provinceMap = {};

  if (!window.SUBE_SONUCLARI || SUBE_SONUCLARI.length === 0) {
    return provinceMap;
  }

  // Group branches by province (il)
  const groupedByProvince = {};
  SUBE_SONUCLARI.forEach(sube => {
    const province = sube.il || sube.sube_adi;
    if (!groupedByProvince[province]) {
      groupedByProvince[province] = [];
    }
    groupedByProvince[province].push(sube);
  });

  // Calculate aggregate success percentage per province
  Object.keys(groupedByProvince).forEach(province => {
    const branches = groupedByProvince[province];

    // Calculate average success percentage
    let totalPct = 0;
    branches.forEach(branch => {
      totalPct += (branch.oran || 0);
    });

    const avgPct = totalPct / branches.length;

    provinceMap[province] = {
      success_pct: avgPct,
      branches: branches.map(b => ({
        sube_id: b.sube_id,
        sube_adi: b.sube_adi,
        oran: b.oran || 0
      }))
    };
  });

  return provinceMap;
}

// Function to open Karne modal (integrate with existing modals)
function openKarneModal(subeId) {
  // If acKarnesModal function exists (in raporlar.php), use it
  if (typeof acKarnesModal === 'function') {
    acKarnesModal(subeId);
    return;
  }

  // Otherwise, find the branch in the main table and trigger its modal
  const row = document.querySelector(`tr[data-sube-id="${subeId}"]`);
  if (row) {
    const button = row.querySelector('[data-action="karne"]') || row.querySelector('button');
    if (button) {
      button.click();
    }
  }
}

// Initialize on load
function initializeMap() {
  const mapContainer = document.getElementById('map');

  if (mapContainer && window.SUBE_SONUCLARI && window.SUBE_SONUCLARI.length > 0) {
    initTurkeyMap();
  } else if (mapContainer) {
    setTimeout(initializeMap, 200);
  }
}

// Run immediately
initializeMap();

// Also run on DOMContentLoaded
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializeMap);
}

// Resize handler
window.addEventListener('resize', debounce(function() {
  if (turkeyMap) {
    turkeyMap.invalidateSize();
  }
}, 250));

function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}
