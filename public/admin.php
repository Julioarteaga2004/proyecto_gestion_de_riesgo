<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
  <meta name="theme-color" content="#1E3A5F"/>
  <meta name="mobile-web-app-capable" content="yes"/>
  <meta name="apple-mobile-web-app-capable" content="yes"/>
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
  <meta name="apple-mobile-web-app-title" content="SRARO"/>
  <title>SRARO · Panel Administrativo</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
    :root{--surface:#FFF;--bg:#F4F7FB;--text:#111827;--muted:#6B7280;--muted2:#9CA3AF;--border:#E5E7EB;--shadow-sm:0 2px 8px rgba(0,0,0,.06);--shadow-md:0 10px 22px rgba(0,0,0,.08);--safe-top:env(safe-area-inset-top,0px);--safe-bottom:env(safe-area-inset-bottom,0px)}
    html,body{height:100%;background:var(--bg);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:var(--text);overflow:hidden}
    #app{height:100%;max-width:480px;margin:0 auto;background:var(--surface);display:flex;flex-direction:column;position:relative;overflow:hidden}
    .topbar{display:flex;align-items:center;padding:calc(var(--safe-top) + 12px) 10px 12px;background:#1E3A5F;box-shadow:var(--shadow-sm);z-index:4;flex-shrink:0}
    .topbar-center{flex:1;text-align:center;padding:0 6px}.topbar-title{font-size:17px;font-weight:800;color:#fff}.topbar-sub{font-size:12px;color:rgba(255,255,255,.8);margin-top:1px}
    .topbar-btn{width:40px;height:40px;border:none;background:none;border-radius:999px;display:flex;align-items:center;justify-content:center;color:#fff;cursor:pointer}.topbar-btn:active{background:rgba(255,255,255,.2)}
    .screen-stack{position:relative;flex:1;overflow:hidden}.screen{position:absolute;inset:0;background:var(--bg);overflow-y:auto;-webkit-overflow-scrolling:touch}
    .stat-card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:12px;margin:0 16px 10px;display:flex;gap:10px;align-items:center}
    .stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
    .stat-info{flex:1}
    .stat-label{font-size:11px;color:var(--muted);font-weight:700;text-transform:uppercase}
    .stat-value{font-size:18px;font-weight:800;color:#111827;margin-top:2px}
    .content-block{margin:16px;background:#fff;border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow-sm);padding:16px}
    .content-block h3{font-size:15px;margin-bottom:12px;font-weight:800}
    .chart-placeholder{background:#F8FAFC;border-radius:12px;padding:20px;text-align:center;color:var(--muted);font-size:12px}
    .chart-container{position:relative;height:250px;width:100%;margin:10px 0}
    .collapsible-header{display:flex;justify-content:space-between;align-items:center;cursor:pointer;user-select:none;padding:12px 0;border-bottom:1px solid var(--border);margin-bottom:0;transition:.25s}
    .collapsible-header:active{opacity:.7}
    .collapsible-header h3{margin:0;font-size:14px;font-weight:800}
    .toggle-icon{font-size:16px;transition:transform .25s}
    .toggle-icon.collapsed{transform:rotate(-90deg)}
    .collapsible-content{max-height:500px;overflow:hidden;transition:max-height .3s ease,opacity .3s ease;opacity:1}
    .collapsible-content.collapsed{max-height:0;opacity:0}
    .nav-bottom{background:#fff;border-top:1px solid var(--border);padding:10px 16px calc(var(--safe-bottom) + 10px);flex-shrink:0;display:flex;gap:8px}
    .nav-bottom-btn{flex:1;border:1.5px solid var(--border);background:none;border-radius:12px;padding:10px;font-size:11px;font-weight:800;color:#111827;cursor:pointer}
    .page-title{font-size:12px;color:var(--muted);font-weight:800;text-transform:uppercase;letter-spacing:.08em;padding:10px 16px 4px}
    .toast{position:fixed;left:50%;bottom:calc(var(--safe-bottom) + 88px);transform:translateX(-50%) translateY(18px);background:#111827;color:#fff;padding:14px 18px;border-radius:14px;max-width:calc(100% - 32px);font-size:13px;text-align:center;opacity:0;pointer-events:none;transition:.25s;z-index:8}.toast.show{opacity:1;transform:translateX(-50%) translateY(0)}.toast.error{background:#7F1D1D}
  </style>
</head>
<body>
<div id="app">
  <div class="topbar">
    <div class="topbar-center">
      <div class="topbar-title">SRARO</div>
      <div class="topbar-sub">Panel Administrativo</div>
    </div>
    <button class="topbar-btn" onclick="window.location='index.php'">🏠</button>
  </div>

  <div class="screen-stack">
    <div class="screen active" style="overflow-y:auto;padding-bottom:calc(var(--safe-bottom) + 80px)">
      
      <div class="page-title" style="padding-top:12px">📊 Estadísticas</div>
      
      <div class="stat-card">
        <div class="stat-icon" style="background:#E0F2FE">📄</div>
        <div class="stat-info">
          <div class="stat-label">Total Reportes</div>
          <div class="stat-value" id="total-reports">0</div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon" style="background:#ECFDF5">✓</div>
        <div class="stat-info">
          <div class="stat-label">Validados</div>
          <div class="stat-value" id="validated-reports">0</div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon" style="background:#FFFBEB">⏳</div>
        <div class="stat-info">
          <div class="stat-label">En Análisis</div>
          <div class="stat-value" id="analyzing-reports">0</div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon" style="background:#FEE2E2">⚠️</div>
        <div class="stat-info">
          <div class="stat-label">Prioritarios</div>
          <div class="stat-value" id="priority-reports">0</div>
        </div>
      </div>

      <div class="content-block">
        <div class="collapsible-header" onclick="toggleChart('status')">
          <h3>📊 Reportes por Estado</h3>
          <span class="toggle-icon" id="icon-status">▼</span>
        </div>
        <div class="collapsible-content" id="content-status">
          <div class="chart-container">
            <canvas id="statusChart"></canvas>
          </div>
        </div>
      </div>

      <div class="content-block">
        <div class="collapsible-header" onclick="toggleChart('risk')">
          <h3>⚠️ Tipos de Riesgo</h3>
          <span class="toggle-icon collapsed" id="icon-risk">▼</span>
        </div>
        <div class="collapsible-content collapsed" id="content-risk">
          <div class="chart-container">
            <canvas id="riskTypeChart"></canvas>
          </div>
        </div>
      </div>

      <div class="content-block">
        <div class="collapsible-header" onclick="toggleChart('recent')">
          <h3>📋 Reportes Recientes</h3>
          <span class="toggle-icon collapsed" id="icon-recent">▼</span>
        </div>
        <div class="collapsible-content collapsed" id="content-recent">
          <div id="recent-reports" style="font-size:12px;color:var(--muted)">
            <p style="text-align:center;padding:20px">Cargando...</p>
          </div>
        </div>
      </div>

    </div>
  </div>

  <div class="nav-bottom">
    <button class="nav-bottom-btn" onclick="reloadStats()">🔄 Actualizar</button>
    <button class="nav-bottom-btn" onclick="window.location='admin_users.php'">👥 Usuarios</button>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
  let statusChart = null;
  let riskTypeChart = null;
  let chartsInitialized = false;

  function showToast(message, type = '') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast show ' + type;
    setTimeout(() => toast.className = 'toast', 4200);
  }

  function toggleChart(chartName) {
    const icon = document.getElementById(`icon-${chartName}`);
    const content = document.getElementById(`content-${chartName}`);
    
    const isCollapsed = content.classList.contains('collapsed');
    
    content.classList.toggle('collapsed');
    icon.classList.toggle('collapsed');

    // Renderizar gráfico si se expande por primera vez
    if (isCollapsed && chartName === 'status' && statusChart === null) {
      setTimeout(() => statusChart?.resize?.(), 300);
    }
    if (isCollapsed && chartName === 'risk' && riskTypeChart === null) {
      setTimeout(() => riskTypeChart?.resize?.(), 300);
    }
  }

  async function loadStats() {
    try {
      const response = await fetch('api/stats.php');
      const data = await response.json();

      if (data.success) {
        updateStats(data.stats);
        createCharts(data.statusData || [], data.riskTypeData || []);
        populateRecentReports(data.recentReports || []);
      } else {
        loadMockData();
      }
    } catch (error) {
      console.error('Error:', error);
      loadMockData();
    }
  }

  function updateStats(stats) {
    document.getElementById('total-reports').textContent = stats.total || 0;
    document.getElementById('validated-reports').textContent = stats.validated || 0;
    document.getElementById('analyzing-reports').textContent = stats.analyzing || 0;
    document.getElementById('priority-reports').textContent = stats.priority || 0;
  }

  function createCharts(statusData, riskTypeData) {
    createStatusChart(statusData);
    createRiskTypeChart(riskTypeData);
  }

  function createStatusChart(data) {
    // Solo crear si está expandido
    if (document.getElementById('content-status').classList.contains('collapsed')) {
      return;
    }

    const ctx = document.getElementById('statusChart');
    if (!ctx) return;

    // Destruir gráfico anterior si existe
    if (statusChart) statusChart.destroy();

    const labels = (data && data.length > 0) ? data.map(item => item.estado || 'Sin estado') : ['Sin datos'];
    const values = (data && data.length > 0) ? data.map(item => parseInt(item.count) || 0) : [0];
    const colors = ['#10b981', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6'];

    statusChart = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: labels,
        datasets: [{
          data: values,
          backgroundColor: colors.slice(0, labels.length),
          borderWidth: 2,
          borderColor: '#fff'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              font: { size: 11 },
              padding: 10
            }
          }
        }
      }
    });
  }

  function createRiskTypeChart(data) {
    // Solo crear si está expandido
    if (document.getElementById('content-risk').classList.contains('collapsed')) {
      return;
    }

    const ctx = document.getElementById('riskTypeChart');
    if (!ctx) return;

    // Destruir gráfico anterior si existe
    if (riskTypeChart) riskTypeChart.destroy();

    const labels = (data && data.length > 0) ? data.map(item => item.nombre || 'Sin tipo') : ['Sin datos'];
    const values = (data && data.length > 0) ? data.map(item => parseInt(item.count) || 0) : [0];
    const colors = ['#ef4444', '#f97316', '#eab308', '#22c55e', '#3b82f6', '#8b5cf6', '#ec4899', '#06b6d4'];

    riskTypeChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Reportes',
          data: values,
          backgroundColor: colors.slice(0, labels.length),
          borderWidth: 0
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: {
            beginAtZero: true,
            ticks: { font: { size: 10 } }
          },
          y: {
            ticks: { font: { size: 10 } }
          }
        },
        plugins: {
          legend: { display: false }
        }
      }
    });
  }

  function populateRecentReports(reports) {
    const container = document.getElementById('recent-reports');
    
    if (!reports || reports.length === 0) {
      container.innerHTML = '<p style="text-align:center;padding:20px">Sin reportes recientes</p>';
      return;
    }

    container.innerHTML = reports.slice(0, 5).map(report => `
      <div style="border-bottom:1px solid var(--border);padding:10px 0;font-size:12px">
        <div style="font-weight:800;color:#111827">${report.codigo_seguimiento || 'N/A'}</div>
        <div style="color:var(--muted);margin-top:2px">${report.tipo_riesgo || 'Sin tipo'}</div>
        <div style="color:var(--muted);font-size:11px;margin-top:2px">${report.fecha || 'N/A'}</div>
      </div>
    `).join('');
  }

  function loadMockData() {
    updateStats({ total: 0, validated: 0, analyzing: 0, priority: 0 });
    createCharts([], []);
    populateRecentReports([]);
  }

  function reloadStats() {
    showToast('🔄 Actualizando...', '');
    loadStats();
  }

  document.addEventListener('DOMContentLoaded', function() {
    loadStats();
    
    // Re-renderizar gráficos cuando se expanden
    document.getElementById('content-status').addEventListener('transitionend', function() {
      if (!this.classList.contains('collapsed') && !statusChart) {
        createStatusChart(window.currentStatusData || []);
      }
    });

    document.getElementById('content-risk').addEventListener('transitionend', function() {
      if (!this.classList.contains('collapsed') && !riskTypeChart) {
        createRiskTypeChart(window.currentRiskData || []);
      }
    });
  });

  // Guardar datos para renderizar cuando sea necesario
  let originalCreateStatusChart = createStatusChart;
  let originalCreateRiskTypeChart = createRiskTypeChart;

  function createCharts(statusData, riskTypeData) {
    window.currentStatusData = statusData;
    window.currentRiskData = riskTypeData;
    originalCreateStatusChart(statusData);
    originalCreateRiskTypeChart(riskTypeData);
  }
</script>
<script>
  function getStoredUser() {
    try {
      return JSON.parse(localStorage.getItem('user') || 'null');
    } catch (e) {
      return null;
    }
  }

  function requireRole(allowedRoles) {
    const user = getStoredUser();
    if (!user || !allowedRoles.includes(user.rol)) {
      window.location.href = 'login.php';
    }
  }

  requireRole(['soporte_tecnico']);
</script>
</body>
</html>