/**
 * HARİTA & GRAFİKLER - Chart Initialization
 * Separate charts with proper spacing
 */

let categoryChart = null;
let heatmapChart = null;
let chartsInitialized = false;

// Color function
function getSuccessColor(pct) {
  if (pct >= 80) return '#1a6b3a';
  if (pct >= 70) return '#2e9e55';
  if (pct >= 60) return '#c9a84c';
  if (pct >= 50) return '#e8c97a';
  if (pct >= 40) return '#c94040';
  return '#8b1a1a';
}

// Initialize Charts
function initCharts() {
  if (!window.KATEGORILER || KATEGORILER.length === 0) return;
  if (chartsInitialized) return; // Prevent re-initialization

  initCategoryChart();
  initHeatmapChart();
  chartsInitialized = true;
}

function initCategoryChart() {
  const ctx = document.getElementById('categoryChart');
  if (!ctx) return;

  const categoryLabels = [];
  const categoryData = [];
  const categoryColors = [];

  window.KATEGORILER.forEach(kat => {
    const analysis = window.KAT_ANALIZ[kat.id];
    if (analysis) {
      categoryLabels.push(kat.ad || kat.id);
      const maxPuan = kat.puan_max || 100;
      const pct = (analysis.ort / maxPuan) * 100;
      categoryData.push(Math.round(pct));
      categoryColors.push(getSuccessColor(pct));
    }
  });

  if (categoryChart) categoryChart.destroy();

  try {
    categoryChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: categoryLabels,
        datasets: [{
          label: 'Başarı Oranı (%)',
          data: categoryData,
          backgroundColor: categoryColors,
          borderColor: 'rgba(0,0,0,0.1)',
          borderWidth: 1,
          borderRadius: 4,
        }],
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
        },
        scales: {
          x: {
            beginAtZero: true,
            max: 100,
            ticks: { font: { size: 10 } },
          },
          y: {
            ticks: { font: { size: 10 } },
          },
        },
      },
    });
  } catch (err) {
    console.error('Error creating category chart:', err);
  }
}

function initHeatmapChart() {
  const ctx = document.getElementById('heatmapChart');
  if (!ctx) return;

  const categoryLabels = window.KATEGORILER.slice(0, 5).map(k => k.ad || k.id);
  const branchLabels = window.SUBELER.slice(0, 8).map(s => s.sube_adi.substring(0, 8));

  const datasets = [];

  window.KATEGORILER.slice(0, 5).forEach((kat, katIdx) => {
    const data = window.SUBELER.slice(0, 8).map(sube => {
      const result = window.SUBE_SONUCLARI.find(s => s.sube_id === sube.sube_id);
      if (result && result.scores && result.scores[kat.id]) {
        return (result.scores[kat.id].puan / (kat.puan_max || 100)) * 100;
      }
      return 0;
    });

    datasets.push({
      label: kat.ad || kat.id,
      data: data,
      backgroundColor: data.map(d => getSuccessColor(d)),
    });
  });

  if (heatmapChart) heatmapChart.destroy();

  try {
    heatmapChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: branchLabels,
        datasets: datasets,
      },
      options: {
        indexAxis: 'x',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: true,
            position: 'bottom',
            labels: { font: { size: 9 }, boxWidth: 10 },
          },
        },
        scales: {
          x: {
            ticks: { font: { size: 8 } },
            stacked: false,
          },
          y: {
            beginAtZero: true,
            max: 100,
            ticks: { font: { size: 9 } },
          },
        },
      },
    });
  } catch (err) {
    console.error('Error creating heatmap chart:', err);
  }
}

// Initialize on load
function initializeGraphs() {
  const chartContainer = document.getElementById('categoryChart');
  const hasRequiredData = window.KATEGORILER && window.KATEGORILER.length > 0 && window.KAT_ANALIZ;

  if (chartContainer && hasRequiredData && !chartsInitialized) {
    initCharts();
  } else if (!chartsInitialized) {
    setTimeout(initializeGraphs, 200);
  }
}

// Run immediately
initializeGraphs();

// Also run on DOMContentLoaded
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializeGraphs);
}

// Resize handler
window.addEventListener('resize', debounce(function() {
  if (categoryChart) categoryChart.resize();
  if (heatmapChart) heatmapChart.resize();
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

// Expand Kategori Chart
function expandKategoriChart() {
  const modal = document.createElement('div');
  modal.className = 'modal-fullscreen';
  modal.innerHTML = `
    <div class="modal-fullscreen-content">
      <div class="modal-fullscreen-header">
        <h2>Kategori Başarı Oranları</h2>
        <div class="modal-controls">
          <button class="btn-icon btn-download-modal" onclick="downloadKategoriChartImage()" title="İndir">
            <span>⬇</span>
          </button>
          <button class="btn-icon btn-close-modal" onclick="closeKategoriModal()" title="Kapat">
            <span>✕</span>
          </button>
        </div>
      </div>
      <div class="modal-fullscreen-body">
        <canvas id="categoryChartModal"></canvas>
      </div>
    </div>
  `;
  document.body.appendChild(modal);

  // Destroy any existing modal chart
  if (window.modalChartInstance) {
    window.modalChartInstance.destroy();
  }

  // Get original chart config
  const originalCanvas = document.getElementById('categoryChart');
  const modalCanvas = document.getElementById('categoryChartModal');

  if (categoryChart && originalCanvas) {
    // Set canvas size
    modalCanvas.width = modalCanvas.parentElement.clientWidth - 48;
    modalCanvas.height = modalCanvas.parentElement.clientHeight - 48;

    // Get the config from original chart
    const config = {
      type: categoryChart.config.type,
      data: {
        labels: categoryChart.data.labels,
        datasets: categoryChart.data.datasets.map(ds => ({
          label: ds.label,
          data: ds.data,
          backgroundColor: ds.backgroundColor,
          borderColor: ds.borderColor,
          borderWidth: ds.borderWidth,
          borderRadius: ds.borderRadius
        }))
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: {
          legend: { display: false }
        },
        scales: {
          x: {
            beginAtZero: true,
            max: 100,
            ticks: { font: { size: 12 } }
          },
          y: {
            ticks: { font: { size: 12 } }
          }
        }
      }
    };

    const ctx = modalCanvas.getContext('2d');
    window.modalChartInstance = new Chart(ctx, config);

    // Store reference untuk cleanup
    modal.chartInstance = window.modalChartInstance;
  }

  // Modal kapatma handler
  modal.addEventListener('click', function(e) {
    if (e.target === modal) {
      closeKategoriModal();
    }
  });

  // ESC tuşu
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeKategoriModal();
    }
  });
}

function closeKategoriModal() {
  const modal = document.querySelector('.modal-fullscreen');
  if (modal) {
    if (modal.chartInstance) {
      modal.chartInstance.destroy();
    }
    modal.remove();
  }
}

// Download Chart as Image
function downloadKategoriChart() {
  downloadChartImage('categoryChart', 'kategori-basarı-oranlari');
}

function downloadKategoriChartImage() {
  downloadChartImage('categoryChartModal', 'kategori-basarı-oranlari');
}

function downloadChartImage(canvasId, filename) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;

  const link = document.createElement('a');
  link.href = canvas.toDataURL('image/png');
  link.download = `${filename}-${new Date().toLocaleDateString('tr-TR')}.png`;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}
