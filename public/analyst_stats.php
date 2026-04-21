<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas - SRARO</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f9fafb; }
        .header-topbar { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; position: sticky; top: 0; z-index: 50; }
        .header-topbar h1 { font-size: 14px; font-weight: 700; margin: 0; }
        .nav-dropdown { display: none; position: absolute; top: 32px; right: 0; background: white; border: 1px solid #e5e7eb; border-radius: 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; min-width: 180px; }
        .nav-dropdown.show { display: block; }
        .nav-dropdown a { display: block; padding: 8px 12px; color: #333; text-decoration: none; font-size: 12px; border-bottom: 1px solid #f0f0f0; }
        .nav-dropdown a:hover { background: #f9fafb; }
        .nav-dropdown a:last-child { border-bottom: none; }
        .container-main { max-width: 480px; margin: 0 auto; padding: 12px; background: #fff; min-height: calc(100vh - 60px); }
        .metric-card { background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 10px; margin-bottom: 8px; }
        .metric-row { display: flex; gap: 8px; margin-bottom: 8px; }
        .metric-item { flex: 1; background: #f3f4f6; border-radius: 6px; padding: 8px; text-align: center; }
        .metric-item p { margin: 0; font-size: 11px; color: #6b7280; }
        .metric-item .value { font-size: 16px; font-weight: 700; color: #10b981; }
        .filter-section { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 8px;margin-bottom: 8px; }
        .filter-row { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 6px; }
        .filter-row input { width: 100%; padding: 6px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 11px; }
        .filter-row button { padding: 6px 10px; background: #10b981; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: 600; }
        .filter-row button:hover { background: #059669; }
        .chart-card { border: 1px solid #e5e7eb; border-radius: 8px; background: white; margin-bottom: 8px; }
        .chart-header { display: flex; justify-content: space-between; align-items: center; padding: 8px 10px; cursor: pointer; font-size: 12px; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
        .chart-header span { font-weight: 700; color: #1f2937; }
        .chart-body { padding: 10px; }
        .chart-toggle-icon { display: inline-block; transition: transform 0.2s ease; }
        .chart-toggle-icon.open { transform: rotate(180deg); }
        canvas { max-height: 200px !important; }
        .nav-bottom { position: fixed; bottom: 0; left: 0; right: 0; background: white; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-around; padding: 8px 0; max-width: 480px; margin: 0 auto; width: 100%; }
        .nav-btn { background: none; border: none; padding: 8px; cursor: pointer; font-size: 20px; }
        .nav-btn.active { color: #10b981; }
    </style>
</head>
<body>
<div class="max-w-sm mx-auto">
    <div class="header-topbar">
        <h1><i class="fas fa-chart-bar"></i> Estadísticas</h1>
        <button onclick="toggleNav(event)" style="background:none; border:none; color:white; cursor:pointer;">
            <i class="fas fa-bars"></i>
        </button>
        <div class="nav-dropdown" id="navDropdown">
            <a href="analyst_stats.php">📊 Estadísticas</a>
            <a href="#" onclick="handleLogout(event)">🚪 Salir</a>
        </div>
    </div>

    <div class="container-main">
        <!-- Metrics -->
        <div class="metric-row">
            <div class="metric-item">
                <p>Pendientes</p>
                <div class="value" id="pending-reports">0</div>
            </div>
            <div class="metric-item">
                <p>Validados</p>
                <div class="value" id="validated-reports">0</div>
            </div>
            <div class="metric-item">
                <p>Total</p>
                <div class="value" id="total-reports">0</div>
            </div>
        </div>

        <div class="metric-item">
            <p>Alta Prioridad</p>
            <div class="value" id="high-priority">0</div>
        </div>

        <!-- Filters -->
        <div class="filter-section">
            <div class="filter-row">
                <label style="font-size:11px; font-weight:600;">Desde:</label>
                <input type="date" id="dateFrom">
            </div>
            <div class="filter-row">
                <label style="font-size:11px; font-weight:600;">Hasta:</label>
                <input type="date" id="dateTo">
            </div>
            <div class="filter-row">
                <button onclick="refreshData()">🔄 Actualizar</button>
                <button onclick="exportData()" style="background:#3b82f6;">⬇️ Exportar</button>
            </div>
            <button onclick="applyFilters()" style="width:100%; padding:6px; background:#10b981; color:white; border:none; border-radius:4px; cursor:pointer; font-size:11px; font-weight:600;">Aplicar Filtros</button>
        </div>

        <!-- Charts Toggle -->
        <button id="toggleCharts" style="width:100%; padding:6px; background:#f3f4f6; border:1px solid #d1d5db; border-radius:4px; cursor:pointer; font-size:11px; font-weight:600; margin-bottom:8px;">
            <i class="fas fa-chevron-down chart-toggle-icon open"></i> Gráficos
        </button>

        <div id="chartsContainer">
            <!-- Trends Chart -->
            <div class="chart-card">
                <div class="chart-header" data-target="chartBodyRpm">
                    <span>Reportes por Mes</span>
                    <i class="fas fa-chevron-down chart-toggle-icon open"></i>
                </div>
                <div id="chartBodyRpm" class="chart-body">
                    <canvas id="reportsByMonthChart" width="400" height="220"></canvas>
                </div>
            </div>

            <!-- Status Chart -->
            <div class="chart-card">
                <div class="chart-header" data-target="chartBodyEst">
                    <span>Estado de Reportes</span>
                    <i class="fas fa-chevron-down chart-toggle-icon open"></i>
                </div>
                <div id="chartBodyEst" class="chart-body">
                    <canvas id="reportsByStatusChart" width="400" height="220"></canvas>
                </div>
            </div>

            <!-- Priority Chart -->
            <div class="chart-card">
                <div class="chart-header" data-target="chartBodyPri">
                    <span>Prioridad de Reportes</span>
                    <i class="fas fa-chevron-down chart-toggle-icon open"></i>
                </div>
                <div id="chartBodyPri" class="chart-body">
                    <canvas id="responseTimeChart" width="400" height="220"></canvas>
                </div>
            </div>

            <!-- Risk Types Chart -->
            <div class="chart-card">
                <div class="chart-header" data-target="chartBodyRis">
                    <span>Tipos de Riesgo</span>
                    <i class="fas fa-chevron-down chart-toggle-icon open"></i>
                </div>
                <div id="chartBodyRis" class="chart-body">
                    <canvas id="reportsByCompanyChart" width="400" height="220"></canvas>
                </div>
            </div>
        </div>

        <!-- Validated Reports Table -->
        <div class="metric-card" style="margin-top: 16px;">
            <h3 style="font-size:12px; font-weight:700; margin:0 0 8px 0; color:#1f2937;">Reportes Validados</h3>
            <div style="overflow-x: auto;">
                <table style="width:100%; font-size:11px;">
                    <thead>
                        <tr style="background:#f3f4f6; border-bottom:1px solid #d1d5db;">
                            <th style="text-align:left; padding:6px;">Organización</th>
                            <th style="text-align:left; padding:6px;">ID</th>
                            <th style="text-align:left; padding:6px;">Fecha</th>
                            <th style="text-align:left; padding:6px;">Riesgo</th>
                            <th style="text-align:left; padding:6px;">Prio</th>
                        </tr>
                    </thead>
                    <tbody id="stats-table">
                        <tr><td colspan="5" style="text-align:center; padding:20px; color:#9ca3af;">Cargando...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="nav-bottom">
        <button class="nav-btn active" onclick="window.location='analyst_stats.php'">📊</button>
    </div>
</div>

<script>
    // Global variables
    let reportsByMonthChart, reportsByStatusChart, reportsByCompanyChart, responseTimeChart;
    let allValidatedReports = [];

    // Navigation
    function toggleNav(e) {
        e.preventDefault();
        document.getElementById('navDropdown').classList.toggle('show');
    }

    function handleLogout(e) {
        e.preventDefault();
        // Limpiar datos de sesión del localStorage
        localStorage.removeItem('user');
        localStorage.removeItem('token');
        // Redirigir a logout
        window.location.href = 'logout.php';
    }

    // Initialize everything on page load
    document.addEventListener('DOMContentLoaded', () => {
        console.log('Page loaded, initializing...');
        
        // Setup UI
        setupCollapsibles();
        
        // Load data
        loadDashboard();
    });

    function setupCollapsibles() {
        // Main charts toggle
        const chartsToggle = document.getElementById('toggleCharts');
        const chartsContainer = document.getElementById('chartsContainer');
        
        if (chartsToggle) {
            chartsToggle.addEventListener('click', () => {
                const isVisible = chartsContainer.style.display !== 'none';
                chartsContainer.style.display = isVisible ? 'none' : 'block';
                const icon = chartsToggle.querySelector('.chart-toggle-icon');
                if (icon) {
                    icon.classList.toggle('open');
                }
            });
        }

        // Individual chart toggles
        document.querySelectorAll('.chart-header').forEach(header => {
            header.addEventListener('click', () => {
                const targetId = header.getAttribute('data-target');
                const body = document.getElementById(targetId);
                const icon = header.querySelector('.chart-toggle-icon');
                
                if (body && icon) {
                    const isCollapsed = body.style.display === 'none';
                    body.style.display = isCollapsed ? 'block' : 'none';
                    icon.classList.toggle('open');
                }
            });
        });
    }

    async function loadDashboard() {
        console.log('Loading dashboard');
        try {
            await Promise.all([
                loadStats(),
                loadCharts(),
                loadValidatedReports()
            ]);
        } catch (err) {
            console.error('Dashboard error:', err);
        }
    }

    async function loadStats() {
        try {
            const res = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_stats' })
            });
            
            if (!res.ok) {
                console.error('HTTP Error:', res.status);
                return;
            }
            
            const data = await res.json();
            console.log('Stats:', data);
            
            if (data.success && data.stats) {
                const s = data.stats;
                document.getElementById('pending-reports').textContent = s.pendientes || 0;
                document.getElementById('validated-reports').textContent = s.validados || 0;
                document.getElementById('total-reports').textContent = ((s.pendientes || 0) + (s.validados || 0) + (s.prioridad_alta || 0));
                document.getElementById('high-priority').textContent = s.prioridad_alta || 0;
            } else if (!data.success) {
                console.error('API Error:', data.message || 'Error desconocido');
            }
        } catch (err) {
            console.error('Stats error:', err);
        }
    }

    async function loadCharts() {
        try {
            console.log('Loading chart data');
            
            const fetchChart = async (action) => {
                const res = await fetch('api/reports.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: action })
                });
                
                if (!res.ok) {
                    console.error(`HTTP Error for ${action}:`, res.status);
                    return { success: false };
                }
                
                return await res.json();
            };

            const [t, s, p, r] = await Promise.all([
                fetchChart('get_trends'),
                fetchChart('get_reports_by_status'),
                fetchChart('get_reports_by_priority'),
                fetchChart('get_reports_by_risk_type')
            ]);

            console.log('Chart responses:', { t, s, p, r });
            
            if (t.success) drawTrendsChart(t.trends || []);
            if (s.success) drawStatusChart(s.by_status || []);
            if (p.success) drawPriorityChart(p.by_priority || []);
            if (r.success) drawRiskChart(r.by_risk_type || []);
        } catch (err) {
            console.error('Charts error:', err);
        }
    }

    function drawTrendsChart(trends) {
        const ctx = document.getElementById('reportsByMonthChart');
        if (!ctx) return;
        
        const labels = trends.map(t => t.mes.substring(5) + '/' + t.mes.substring(0, 4));
        const data = trends.map(t => parseInt(t.total));

        if (reportsByMonthChart) reportsByMonthChart.destroy();
        reportsByMonthChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['Sin datos'],
                datasets: [{
                    label: 'Reportes',
                    data: data.length ? data : [0],
                    borderColor: 'rgb(16, 185, 129)',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top' } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    function drawStatusChart(statuses) {
        const ctx = document.getElementById('reportsByStatusChart');
        if (!ctx) return;
        
        const labels = statuses.map(s => {
            if (s.estado === 'valido') return 'Validados';
            if (s.estado === 'pending_validation') return 'Pendientes';
            return 'Otros';
        });
        const data = statuses.map(s => parseInt(s.total));

        if (reportsByStatusChart) reportsByStatusChart.destroy();
        reportsByStatusChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels.length ? labels : ['Sin datos'],
                datasets: [{
                    data: data.length ? data : [1],
                    backgroundColor: ['rgb(16, 185, 129)', 'rgb(251, 146, 60)', 'rgb(239, 68, 68)']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'bottom' } }
            }
        });
    }

    function drawPriorityChart(priorities) {
        const ctx = document.getElementById('responseTimeChart');
        if (!ctx) return;
        
        const labels = priorities.map(p => {
            if (p.prioridad === 'high') return 'Alta';
            if (p.prioridad === 'medium') return 'Media';
            return 'Baja';
        });
        const data = priorities.map(p => parseInt(p.total));

        if (responseTimeChart) responseTimeChart.destroy();
        responseTimeChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels.length ? labels : ['Sin datos'],
                datasets: [{
                    label: 'Reportes',
                    data: data.length ? data : [0],
                    backgroundColor: ['rgb(239, 68, 68)', 'rgb(251, 146, 60)', 'rgb(16, 185, 129)']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top' } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    function drawRiskChart(risks) {
        const ctx = document.getElementById('reportsByCompanyChart');
        if (!ctx) return;
        
        const labels = risks.map(r => r.tipo_riesgo).slice(0, 5);
        const data = risks.map(r => parseInt(r.total)).slice(0, 5);

        if (reportsByCompanyChart) reportsByCompanyChart.destroy();
        reportsByCompanyChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels.length ? labels : ['Sin datos'],
                datasets: [{
                    label: 'Reportes',
                    data: data.length ? data : [0],
                    backgroundColor: 'rgba(59, 130, 246, 0.8)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top' } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    async function loadValidatedReports() {
        try {
            const dateFrom = document.getElementById('dateFrom')?.value || '';
            const dateTo = document.getElementById('dateTo')?.value || '';

            console.log('Loading validated reports with filters:', { dateFrom, dateTo });

            const res = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'get_validated_reports',
                    date_from: dateFrom,
                    date_to: dateTo,
                    limit: 100
                })
            });
            
            if (!res.ok) {
                console.error('HTTP Error:', res.status);
                return;
            }
            
            const data = await res.json();
            console.log('Validated reports:', data);
            
            if (data.success && Array.isArray(data.reports)) {
                allValidatedReports = data.reports;
                displayValidatedReports();
            } else if (!data.success) {
                console.error('API Error:', data.message || 'Error desconocido');
                document.getElementById('stats-table').innerHTML = '<tr><td colspan="5" style="text-align:center; padding:12px; color:#ef4444;">Error al cargar: ' + (data.message || 'Error desconocido') + '</td></tr>';
            }
        } catch (err) {
            console.error('Validated reports error:', err);
            document.getElementById('stats-table').innerHTML = '<tr><td colspan="5" style="text-align:center; padding:12px; color:#ef4444;">Error: ' + err.message + '</td></tr>';
        }
    }

    function displayValidatedReports() {
        const tbody = document.getElementById('stats-table');
        if (!tbody) return;

        if (!allValidatedReports.length) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:12px; color:#9ca3af;">Sin reportes validados</td></tr>';
            return;
        }

        tbody.innerHTML = allValidatedReports.slice(0, 10).map(r => `
            <tr style="border-bottom:1px solid #e5e7eb;">
                <td style="padding:6px;">${r.organizacion || '-'}</td>
                <td style="padding:6px;">#${r.id}</td>
                <td style="padding:6px;">${new Date(r.validado_en).toLocaleDateString('es-ES')}</td>
                <td style="padding:6px; font-size:10px;">${r.tipos_riesgo || '-'}</td>
                <td style="padding:6px; font-weight:600; color: ${r.prioridad === 'high' ? '#ef4444' : '#f59e0b'}">${r.prioridad || 'normal'}</td>
            </tr>
        `).join('');
    }

    async function exportJSON() {
        try {
            const dateFrom = document.getElementById('dateFrom')?.value || '';
            const dateTo = document.getElementById('dateTo')?.value || '';

            console.log('Exporting data with filters:', { dateFrom, dateTo });

            const res = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'export_json',
                    date_from: dateFrom,
                    date_to: dateTo
                })
            });
            
            if (!res.ok) {
                console.error('HTTP Error:', res.status);
                alert('Error al exportar: ' + res.status);
                return;
            }
            
            const data = await res.json();
            console.log('Export response:', data);
            
            if (data.success) {
                const blob = new Blob([JSON.stringify(data.data || data, null, 2)], { type: 'application/json' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `reportes_${new Date().toISOString().slice(0, 10)}.json`;
                a.click();
                URL.revokeObjectURL(url);
                alert('Exportación completada');
            } else {
                alert('Error en la exportación: ' + (data.message || 'Error desconocido'));
            }
        } catch (err) {
            console.error('Export error:', err);
            alert('Error al exportar: ' + err.message);
        }
    }

    function refreshData() {
        loadDashboard();
    }

    function exportData() {
        exportJSON();
    }

    function applyFilters() {
        loadValidatedReports();
    }

    // Auth check
    window.addEventListener('load', () => {
        try {
            const user = JSON.parse(localStorage.getItem('user') || '{}');
            if (!user.rol || !['analista_estadisticas'].includes(user.rol)) {
                window.location.href = 'login.php';
            }
        } catch {
            window.location.href = 'login.php';
        }
    });
</script>
</body>
</html>
