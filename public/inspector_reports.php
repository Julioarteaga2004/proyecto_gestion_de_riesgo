<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Inspector de Reportes - SRARO</title>
    <style>
      :root {
        --primary:#1E3A5F;
        --accent:#7C3AED;
        --surface:#FFFFFF;
        --bg:#F4F7FB;
        --text:#111827;
        --text-light:#6B7280;
        --border:#E5E7EB;
        --shadow-sm:0 1px 2px rgba(0,0,0,0.05);
        --shadow-md:0 4px 6px rgba(0,0,0,0.1);
        --success:#10B981;
        --warning:#F59E0B;
        --danger:#EF4444;
        --safe-top:max(16px,env(safe-area-inset-top));
        --safe-bottom:max(16px,env(safe-area-inset-bottom));
      }
      * { margin: 0; padding: 0; box-sizing: border-box; }
      body { font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif; background: var(--bg); color: var(--text); font-size: 14px; line-height: 1.5; }
      .container { max-width: 480px; margin: 0 auto; background: var(--bg); min-height: 100vh; display: flex; flex-direction: column; }
      .topbar { background: var(--surface); border-bottom: 1px solid var(--border); padding: 12px 16px; padding-top: calc(var(--safe-top) + 8px); display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: var(--shadow-sm); }
      .topbar-left { display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0; }
      #backBtn { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--text); padding: 4px; }
      .topbar-title { font-weight: 700; font-size: 16px; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
      .topbar-sub { font-size: 12px; color: var(--text-light); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
      .topbar-right { display: flex; align-items: center; gap: 8px; }
      .btn-icon { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--accent); padding: 4px; }
      .screen-stack { flex: 1; position: relative; overflow: hidden; }
      .screen { position: absolute; inset: 0; transition: all 0.3s ease; overflow-y: auto; }
      .screen.active { transform: translateX(0); opacity: 1; }
      .screen.hidden-right { transform: translateX(100%); opacity: 0; }
      .screen.hidden-left { transform: translateX(-100%); opacity: 0; }
      .screen-content { padding: 16px; padding-top: 12px; padding-bottom: calc(var(--safe-bottom) + 60px); }
      .section-title { font-weight: 800; font-size: 13px; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 16px 8px; margin-top: 12px; }
      .stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 0 16px 16px; }
      .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 12px; box-shadow: var(--shadow-sm); text-align: center; }
      .stat-card h3 { font-size: 11px; color: var(--text-light); font-weight: 600; margin-bottom: 6px; text-transform: uppercase; }
      .stat-card .value { font-size: 22px; font-weight: 800; color: var(--primary); }
      .stat-card .sub { font-size: 11px; color: var(--text-light); margin-top: 4px; }
      .filter-card { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; margin: 0 16px 12px; overflow: hidden; box-shadow: var(--shadow-sm); }
      .collapsible-header { padding: 12px 14px; background: var(--surface); border-bottom: 1px solid var(--border); cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 8px; font-weight: 600; font-size: 13px; color: var(--text); user-select: none; }
      .collapsible-header:hover { background: #FAFBFC; }
      .toggle-icon { font-size: 16px; transition: transform 0.3s ease; color: var(--accent); }
      .toggle-icon.collapsed { transform: rotate(-90deg); }
      .collapsible-content { padding: 12px 14px; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; border-top: 1px solid var(--border); max-height: 1000px; overflow: hidden; opacity: 1; transition: all 0.3s ease; }
      .collapsible-content.collapsed { max-height: 0; opacity: 0; padding: 0; border-top: none; }
      .filter-field { display: flex; flex-direction: column; gap: 4px; }
      .filter-field label { font-size: 11px; font-weight: 600; color: var(--text-light); text-transform: uppercase; }
      .filter-field input, .filter-field select { padding: 8px; border: 1px solid var(--border); border-radius: 4px; font-size: 13px; font-family: inherit; }
      .filter-field input:focus, .filter-field select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 2px rgba(124,58,237,0.1); }
      .btn-search { grid-column: 1/-1; background: var(--accent); color: white; border: none; border-radius: 4px; padding: 8px; font-weight: 600; font-size: 13px; cursor: pointer; transition: background 0.2s; }
      .btn-search:hover { background: #6D28D9; }
      .reports-list { margin: 0 16px; }
      .report-card { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-bottom: 10px; box-shadow: var(--shadow-sm); }
      .report-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px; }
      .report-id { font-weight: 700; color: var(--primary); font-size: 13px; }
      .report-status { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 3px; }
      .status-pending { background: #FEF3C7; color: #92400E; }
      .status-validated { background: #DCFCE7; color: #166534; }
      .status-rejected { background: #FEE2E2; color: #991B1B; }
      .report-priority { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 3px; }
      .priority-high { background: #FEE2E2; color: #991B1B; }
      .priority-medium { background: #FEF3C7; color: #92400E; }
      .priority-low { background: #E0E7FF; color: #3730A3; }
      .report-meta { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 8px; font-size: 12px; color: var(--text-light); }
      .report-desc { font-size: 12px; color: var(--text); margin-bottom: 8px; line-height: 1.4; }
      .report-actions { display: flex; gap: 6px; flex-wrap: wrap; }
      .btn-action { padding: 8px 12px; font-size: 12px; font-weight: 700; border: none; border-radius: 6px; cursor: pointer; transition: transform 0.14s ease, opacity 0.14s ease; }
      .btn-action:hover { transform: translateY(-1px); opacity: 0.95; }
      .btn-view { background: #E0E7FF; color: #3730A3; }
      .btn-validate { background: #10B981; color: white; }
      .btn-reject { background: #EF4444; color: white; }
      .btn-priority { background: #F59E0B; color: white; }
      .btn-priority-secondary { background: #6B7280; color: white; }
      .empty-state { padding: 40px 16px; text-align: center; color: var(--text-light); }
      .empty-state svg { width: 60px; height: 60px; margin-bottom: 16px; opacity: 0.5; }
      .modal {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        z-index: 1000;
        padding: 10px;
      }
      .modal.hidden { display: none; }
      .modal-content {
        background: var(--surface);
        border-radius: 16px;
        width: 100%;
        max-width: 480px;
        max-height: 70vh;
        overflow-y: auto;
        padding: 12px;
        box-shadow: 0 14px 30px rgba(0,0,0,.25);
        animation: slideUp 0.25s ease;
      }
      @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
      .modal-body button {
        width: 100%;
        text-align: center;
      }
      .modal-body textarea {
        resize: vertical;
      }
      .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; border-bottom: 1px solid var(--border); padding-bottom: 12px; }
      .modal-header h3 { font-size: 14px; font-weight: 700; }
      .modal-close { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--text-light); }
      .modal-body { font-size: 13px; color: var(--text); }
      .modal-body h4 { font-weight: 700; margin-top: 12px; margin-bottom: 8px; }
      .modal-body p { margin-bottom: 4px; }
      .modal-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 16px; }
      .modal-actions button { padding: 8px; font-size: 13px; font-weight: 600; border: none; border-radius: 4px; cursor: pointer; transition: background 0.2s; }
      .modal-btn-green { background: var(--success); color: white; }
      .modal-btn-green:active { opacity: 0.8; }
      .modal-btn-red { background: var(--danger); color: white; }
      .modal-btn-red:active { opacity: 0.8; }
      .modal-btn-gray { background: var(--border); color: var(--text); }
      .modal-btn-gray:active { background: #D1D5DB; }
      .toast { position: fixed; bottom: 16px; left: 16px; right: 16px; padding: 12px 16px; background: var(--primary); color: white; border-radius: 6px; font-size: 13px; font-weight: 600; z-index: 2000; animation: slideUp 0.3s ease; }
      .toast.hidden { display: none; }
    </style>
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div class="topbar-left">
        <button id="backBtn" onclick="goBack()" style="visibility:hidden"></button>
        <div>
          <div class="topbar-title" id="topbarTitle">Inspector de Reportes</div>
          <div class="topbar-sub" id="topbarSub">Validar y gestionar</div>
        </div>
      </div>
      <div class="topbar-right">
        <button class="btn-icon" onclick="refreshReports()" title="Actualizar">🔄</button>
        <button class="btn-icon" onclick="exitToHome()" title="Salir a inicio">🏠</button>
      </div>
    </div>

    <div class="screen-stack">
      <section class="screen active" id="screenList">
        <div class="screen-content">
          <div class="section-title">Indicadores</div>
          <div class="stat-grid">
            <div class="stat-card">
              <h3>Pendientes</h3>
              <div class="value" id="stat-pending">47</div>
              <div class="sub">Requieren atención</div>
            </div>
            <div class="stat-card">
              <h3>Validados</h3>
              <div class="value" id="stat-validated">0</div>
              <div class="sub">Reportes confirmados</div>
            </div>
            <div class="stat-card">
              <h3>Validados Hoy</h3>
              <div class="value" id="stat-today">23</div>
              <div class="sub">+15% vs ayer</div>
            </div>
            <div class="stat-card">
              <h3>Tiempo Promedio</h3>
              <div class="value" id="stat-avg">2.3h</div>
              <div class="sub">Por validación</div>
            </div>
          </div>

          <div class="filter-card">
            <div class="collapsible-header" onclick="toggleFilters()">
              🔍 Filtros
              <span class="toggle-icon collapsed" id="icon-filters">▼</span>
            </div>
            <div class="collapsible-content collapsed" id="content-filters">
              <div class="filter-field">
                <label>Búsqueda</label>
                <input type="text" id="searchInput" placeholder="ID, descripción...">
              </div>
              <div class="filter-field">
                <label>Estado</label>
                <select id="statusFilter">
                  <option value="">Todos</option>
                  <option value="pending_validation">Pendiente</option>
                  <option value="valido">Validado</option>
                  <option value="invalido">Rechazado</option>
                </select>
              </div>
              <div class="filter-field">
                <label>Prioridad</label>
                <select id="priorityFilter">
                  <option value="">Todas</option>
                  <option value="high">Alta</option>
                  <option value="medium">Media</option>
                  <option value="low">Baja</option>
                  <option value="normal">Normal</option>
                </select>
              </div>
              <div class="filter-field">
                <label>Empresa</label>
                <select id="companyFilter">
                  <option value="">Todas</option>
                  <option value="1">Empresa ABC</option>
                  <option value="2">Empresa XYZ</option>
                </select>
              </div>
              <button class="btn-search" onclick="applyFilters()">Buscar</button>
            </div>
          </div>

          <div class="section-title" style="margin-bottom:8px">Reportes</div>
          <div class="reports-list" id="reportsList">
            <!-- Reports will be populated here -->
          </div>
        </div>
      </section>

      <section class="screen hidden-right" id="screenDetail">
        <div class="screen-content">
          <div id="detailContent"></div>
        </div>
      </section>
    </div>
  </div>

  <div class="modal hidden" id="reportModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3 id="reportModalTitle">Detalles del Reporte</h3>
        <button class="modal-close" onclick="closeReportModal()">✕</button>
      </div>
      <div class="modal-body">
        <h4>Información General</h4>
        <p><strong>ID:</strong> <span id="modal-id">#RPT-2024-001</span></p>
        <p><strong>Fecha:</strong> <span id="modal-date">08/03/2024 14:30</span></p>
        <p><strong>Empresa:</strong> <span id="modal-company">Empresa ABC</span></p>
        <p><strong>Estado:</strong> <span id="modal-status">Pendiente</span></p>
        <p><strong>Prioridad:</strong> <span id="modal-priority">Alta</span></p>

        <h4>Descripción</h4>
        <p id="modal-description">Descripción del reporte...</p>

        <h4>Evidencia</h4>
        <p id="modal-evidence" style="font-size:12px;color:#6B7280;">📎 2 archivos adjuntos</p>

        <div class="modal-actions">
          <button class="modal-btn-green" onclick="confirmValidation()">✓ Validar</button>
          <button class="modal-btn-red" onclick="rejectReport()">✕ Rechazar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal hidden" id="priorityModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Cambiar Prioridad</h3>
        <button class="modal-close" onclick="closePriorityModal()">✕</button>
      </div>
      <div class="modal-body" style="display:flex; flex-direction:column; gap:8px;">
        <button class="btn-action btn-priority" style="background:#DC2626; color:white;" onclick="setPriority(0,'high')">Alta</button>
        <button class="btn-action btn-priority" style="background:#F59E0B; color:white;" onclick="setPriority(0,'medium')">Media</button>
        <button class="btn-action btn-priority" style="background:#818CF8; color:white;" onclick="setPriority(0,'low')">Baja</button>
        <button class="btn-action btn-priority" style="background:#6B7280; color:white;" onclick="setPriority(0,'normal')">Normal</button>
        <button class="btn-action btn-view" style="background:#9CA3AF; color:white;" onclick="closePriorityModal()">Cancelar</button>
      </div>
    </div>
  </div>

  <div class="modal hidden" id="confirmModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Confirmar Validación</h3>
        <button class="modal-close" onclick="closeConfirmModal()">✕</button>
      </div>
      <div class="modal-body" style="display:flex; flex-direction:column; gap:10px;">
        <p id="confirmModalText">¿Deseas validar este reporte?</p>
        <div style="display:flex; gap:10px;">
          <button class="btn-action btn-validate" onclick="confirmValidation()">Validar</button>
          <button class="btn-action btn-priority-secondary" onclick="closeConfirmModal()">Cancelar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal hidden" id="rejectModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Rechazar Reporte</h3>
        <button class="modal-close" onclick="closeRejectModal()">✕</button>
      </div>
      <div class="modal-body" style="display:flex; flex-direction:column; gap:10px;">
        <label for="rejectReason"><strong>Razón del rechazo</strong></label>
        <textarea id="rejectReason" rows="4" style="width:100%; border:1px solid #CBD5E1; border-radius:6px; padding:8px;"></textarea>
        <div style="display:flex; gap:10px;">
          <button class="btn-action btn-reject" onclick="confirmRejection()">Rechazar</button>
          <button class="btn-action btn-priority-secondary" onclick="closeRejectModal()">Cancelar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal hidden" id="evidenceModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Vista de Evidencia</h3>
        <button class="modal-close" onclick="closeEvidenceModal()">✕</button>
      </div>
      <div class="modal-body" style="text-align:center;">
        <img id="evidencePreview" src="" alt="Evidencia" style="max-width:100%; max-height:60vh; border-radius:8px;" />
        <p id="evidenceCaption" style="font-size: 12px; color: var(--text-light); margin-top: 8px;"></p>
      </div>
    </div>
  </div>

  <div class="toast hidden" id="toast"></div>

  <script>
    let allReports = [];
    let currentUser = null;

    function showToast(message, type = 'info') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast ${type}`;
        setTimeout(() => toast.className = 'toast hidden', 4200);
    }

    function toggleFilters() {
      const content = document.getElementById('content-filters');
      const icon = document.getElementById('icon-filters');
      content.classList.toggle('collapsed');
      icon.classList.toggle('collapsed');
    }

    function showScreen(id, pushState=true){
      ['screenList','screenDetail'].forEach(screenId => {
        const el = document.getElementById(screenId);
        el.className = 'screen ' + (screenId===id ? 'active' : 'hidden-right');
      });
      const backBtn = document.getElementById('backBtn');
      if (id === 'screenDetail') {
        backBtn.style.visibility = 'visible';
      } else {
        backBtn.style.visibility = 'hidden';
      }

      if (pushState) {
        if (id === 'screenDetail') {
          window.history.pushState({screen: 'detail'}, '', '#detail');
        } else {
          window.history.pushState({screen: 'list'}, '', '#list');
        }
      }
    }

    function goBack(){
      showScreen('screenList');
    }

    window.addEventListener('popstate', function(event) {
      const state = event.state;
      if (state && state.screen === 'detail') {
        showScreen('screenDetail', false);
      } else {
        showScreen('screenList', false);
      }
    });

    function refreshReports() {
        loadReports();
        loadStats();
        showToast('✅ Reportes actualizados');
    }

    async function loadReports() {
        try {
            const response = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_reports' })
            });

            const result = await response.json();
            console.log('loadReports:', result);

            if (result.success) {
                allReports = result.reports || [];
                console.log('allReports count', allReports.length);
                displayReports(allReports);
                updateStats();
            } else {
                showToast('❌ Error al cargar reportes', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    }

    async function loadStats() {
        try {
            const response = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_stats' })
            });

            const text = await response.text();
            try {
                const result = JSON.parse(text);
                if (result.success) {
                    const stats = result.stats;
                    const statPending = document.getElementById('stat-pending');
                    const statValidated = document.getElementById('stat-validated');
                    const statHigh = document.getElementById('stat-high');
                    const statToday = document.getElementById('stat-today');
                    const statAvg = document.getElementById('stat-avg');

                    if (statPending) statPending.textContent = stats.pendientes || 0;
                    if (statValidated) statValidated.textContent = stats.validados || stats.validados_total || 0;
                    if (statHigh) statHigh.textContent = stats.prioridad_alta || 0;
                    if (statToday) statToday.textContent = stats.validados_hoy || 0;
                    if (statAvg) statAvg.textContent = (stats.tiempo_promedio_horas || 0) + 'h';
                } else {
                    console.error('Error loading stats response:', result);
                }
            } catch (parseError) {
                console.error('Error parsing stats JSON:', parseError, 'response text:', text);
            }
        } catch (error) {
            console.error('Error loading stats:', error);
        }
    }

    function updateStats() {
        const pending = allReports.filter(r => r.estado === 'pending_validation').length;
        const validated = allReports.filter(r => r.estado === 'valido').length;
        const high = allReports.filter(r => r.prioridad === 'high').length;
        const today = allReports.filter(r => {
            if (!r.validado_en) return false;
            const today = new Date().toDateString();
            return new Date(r.validado_en).toDateString() === today;
        }).length;

        const statPending = document.getElementById('stat-pending');
        const statValidated = document.getElementById('stat-validated');
        const statHigh = document.getElementById('stat-high');
        const statToday = document.getElementById('stat-today');

        if (statPending) statPending.textContent = pending;
        if (statValidated) statValidated.textContent = validated;
        if (statHigh) statHigh.textContent = high;
        if (statToday) statToday.textContent = today;
    }

    function exitToHome(){
      window.location.href = 'index.php';
    }

    function applyFilters(){
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const priorityFilter = document.getElementById('priorityFilter').value;
        const companyFilter = document.getElementById('companyFilter').value;

        const filtered = allReports.filter(report => {
            const matchesSearch = !searchTerm ||
                report.descripcion.toLowerCase().includes(searchTerm) ||
                report.id.toString().includes(searchTerm);

            const matchesStatus = !statusFilter || report.estado === statusFilter;
            const matchesPriority = !priorityFilter || report.prioridad === priorityFilter;
            const matchesCompany = !companyFilter || report.organizacion_asignada_id == companyFilter;

            return matchesSearch && matchesStatus && matchesPriority && matchesCompany;
        });

        displayReports(filtered);
        showToast('✓ Filtros aplicados');
    }

    function displayReports(reports) {
        const container = document.getElementById('reportsList');

        if (reports.length === 0) {
            container.innerHTML = '<div class="empty-state"><svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><p>No se encontraron reportes</p></div>';
            return;
        }

        container.innerHTML = reports.map(report => {
            const statusClass = getStatusClass(report.estado);
            const priorityClass = getPriorityClass(report.prioridad);
            const createdDate = new Date(report.creado_en).toLocaleString('es-ES');

            return `
                <div class="report-card">
                    <div class="report-header">
                        <div class="report-id">#${report.id.toString().padStart(3, '0')}</div>
                        <span class="report-status ${statusClass}">${getStatusText(report.estado)}</span>
                    </div>
                    <div class="report-meta">
                        <span>📅 ${createdDate}</span>
                        <span class="report-priority ${priorityClass}">${getPriorityText(report.prioridad)}</span>
                    </div>
                    <div class="report-meta">
                        <span>🏢 ${report.nombre_organizacion || 'Sin asignar'}</span>
                    </div>
                    <div class="report-desc">${report.descripcion.substring(0, 100)}${report.descripcion.length > 100 ? '...' : ''}</div>
                    <div class="report-actions">
                        <button class="btn-action btn-view" data-report-id="${report.id}">👁️ Ver</button>
                        ${report.estado === 'pending_validation' ? `
                            <button class="btn-action btn-validate" data-report-id="${report.id}">✓ Validar</button>
                            <button class="btn-action btn-reject" data-report-id="${report.id}">✕ Rechazar</button>
                        ` : ''}
                        <button class="btn-action btn-priority" data-report-id="${report.id}">⚡ Prioridad</button>
                    </div>
                </div>
            `;
        }).join('');

        container.querySelectorAll('.btn-view').forEach(button => {
            button.addEventListener('click', () => viewReport(Number(button.dataset.reportId)));
        });
        container.querySelectorAll('.btn-validate').forEach(button => {
            button.addEventListener('click', () => validateReport(Number(button.dataset.reportId)));
        });
        container.querySelectorAll('.btn-reject').forEach(button => {
            button.addEventListener('click', () => rejectReport(Number(button.dataset.reportId)));
        });
        container.querySelectorAll('.btn-priority').forEach(button => {
            button.addEventListener('click', () => openPriorityModal(Number(button.dataset.reportId)));
        });
    }

    function getStatusClass(status) {
        switch(status) {
            case 'pending_validation': return 'status-pending';
            case 'valido': return 'status-validated';
            case 'invalido': return 'status-rejected';
            default: return 'status-pending';
        }
    }

    function getStatusText(status) {
        switch(status) {
            case 'pending_validation': return 'Pendiente';
            case 'valido': return 'Validado';
            case 'invalido': return 'Rechazado';
            default: return 'Pendiente';
        }
    }

    function getPriorityClass(priority) {
        switch(priority) {
            case 'high': return 'priority-high';
            case 'medium': return 'priority-medium';
            case 'low': return 'priority-low';
            case 'normal': return 'priority-low';
            default: return 'priority-low';
        }
    }

    function getPriorityText(priority) {
        switch(priority) {
            case 'high': return 'Alta';
            case 'medium': return 'Media';
            case 'low': return 'Baja';
            case 'normal': return 'Normal';
            default: return 'Normal';
        }
    }

    async function viewReport(reportId) {
        try {
            const response = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_report', report_id: reportId })
            });

            const result = await response.json();
            if (result.success) {
                showReportDetail(result);
            } else {
                showToast('❌ Error al cargar reporte', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    }

    function showReportDetail(data) {
        const report = data.report;
        const tiposRiesgo = data.tipos_riesgo || [];
        const evidencias = data.evidencias || [];
        const metadatos = data.metadatos || {};

        const createdDate = new Date(report.creado_en).toLocaleString('es-ES');
        const validatedDate = report.validado_en ? new Date(report.validado_en).toLocaleString('es-ES') : null;

        let html = `
            <div class="screen-content">
                <div class="section-title" style="margin-bottom:16px">📋 Detalle del Reporte</div>

                <div class="content-block">
                    <h3>Información General</h3>
                    <p><strong>ID:</strong> #${report.id.toString().padStart(3, '0')}</p>
                    <p><strong>Fecha de creación:</strong> ${createdDate}</p>
                    <p><strong>Empresa:</strong> ${report.nombre_organizacion || 'Sin asignar'}</p>
                    <p><strong>Estado:</strong> ${getStatusText(report.estado)}</p>
                    <p><strong>Prioridad:</strong> ${getPriorityText(report.prioridad)}</p>
                    ${validatedDate ? `<p><strong>Validado en:</strong> ${validatedDate}</p>` : ''}
                </div>

                <div class="content-block">
                    <h3>Descripción</h3>
                    <p>${report.descripcion}</p>
                </div>

                ${tiposRiesgo.length > 0 ? `
                    <div class="content-block">
                        <h3>Tipos de Riesgo</h3>
                        <p>${tiposRiesgo.map(t => t.nombre).join(', ')}</p>
                    </div>
                ` : ''}

                ${evidencias.length > 0 ? `
                    <div class="content-block">
                        <h3>Evidencias (${evidencias.length})</h3>
                        ${evidencias.map(ev => `
                            <div style="margin-bottom:8px; padding:8px; border:1px solid var(--border); border-radius:4px;">
                                <strong>${ev.nombre_archivo}</strong><br>
                                <small>${ev.tipo_archivo} • ${formatBytes(ev.tamano_bytes)}</small><br>
                                <button onclick="viewEvidence('${ev.ruta_archivo}')" style="margin-top:4px; padding:4px 8px; font-size:12px;">Ver evidencia</button>
                            </div>
                        `).join('')}
                    </div>
                ` : ''}

                ${metadatos && Object.keys(metadatos).length > 0 ? `
                    <div class="content-block">
                        <h3>Metadatos Técnicos</h3>
                        ${metadatos.navegador ? `<p><strong>Navegador:</strong> ${metadatos.navegador}</p>` : ''}
                        ${metadatos.sistema_operativo ? `<p><strong>Sistema:</strong> ${metadatos.sistema_operativo}</p>` : ''}
                        ${metadatos.latitud ? `<p><strong>Ubicación:</strong> ${metadatos.latitud}, ${metadatos.longitud}</p>` : ''}
                        ${metadatos.fuente_ubicacion ? `<p><strong>Fuente ubicación:</strong> ${metadatos.fuente_ubicacion}</p>` : ''}
                    </div>
                ` : ''}

                ${report.notas_validacion ? `
                    <div class="content-block">
                        <h3>Notas de Validación</h3>
                        <p>${report.notas_validacion}</p>
                    </div>
                ` : ''}

                <div style="padding:16px;">
                    ${report.estado === 'pending_validation' ? `
                        <button onclick="validateReportFromDetail(${report.id})" style="background:#10B981; color:white; border:none; padding:12px 24px; border-radius:8px; margin-right:8px; cursor:pointer;">✓ Validar Reporte</button>
                        <button onclick="rejectReportFromDetail(${report.id})" style="background:#EF4444; color:white; border:none; padding:12px 24px; border-radius:8px; margin-right:8px; cursor:pointer;">✕ Rechazar Reporte</button>
                    ` : ''}
                    <button onclick="openPriorityModal(${report.id})" style="background:#F59E0B; color:white; border:none; padding:12px 24px; border-radius:8px; cursor:pointer;">⚡ Cambiar Prioridad</button>
                </div>
            </div>
        `;

        document.getElementById('detailContent').innerHTML = html;
        showScreen('screenDetail');
    }

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024*1024) return (bytes/1024).toFixed(1) + ' KB';
        return (bytes/(1024*1024)).toFixed(2) + ' MB';
    }

    function normalizeEvidencePath(path) {
        if (!path) return '';
        const basePath = window.location.pathname.replace(/\/public.*$/, '');
        let p = path.trim();

        // Already absolute URL
        if (p.startsWith('http://') || p.startsWith('https://')) {
            return p;
        }

        // localhost:8012/uploads/file.jpg or localhost/uploads/file.jpg
        const hostMatch = p.match(/^localhost(?::\d+)?\/?(.*)$/i);
        if (hostMatch) {
            p = hostMatch[1];
        }

        // If already starts with /uploads
        if (p.startsWith('/uploads')) {
            return `${window.location.origin}${basePath}${p}`;
        }

        // If starts with uploads
        if (p.startsWith('uploads/')) {
            return `${window.location.origin}${basePath}/${p}`;
        }

        // If starts with / (catch-all)
        if (p.startsWith('/')) {
            return `${window.location.origin}${p}`;
        }

        // Relative path fallback
        return `${window.location.origin}${basePath}/${p}`;
    }

    function viewEvidence(path) {
        const normalized = normalizeEvidencePath(path);
        const preview = document.getElementById('evidencePreview');
        const caption = document.getElementById('evidenceCaption');
        preview.src = normalized;
        caption.textContent = normalized;
        document.getElementById('evidenceModal').classList.remove('hidden');
    }

    function closeEvidenceModal() {
        document.getElementById('evidenceModal').classList.add('hidden');
        const preview = document.getElementById('evidencePreview');
        preview.src = '';
    }

    function closeReportModal(){
      document.getElementById('reportModal').classList.add('hidden');
    }

    let currentPriorityReportId = null;
    let pendingValidationReportId = null;

    function openPriorityModal(reportId) {
        currentPriorityReportId = reportId;
        document.getElementById('priorityModal').classList.remove('hidden');
    }

    function closePriorityModal() {
        currentPriorityReportId = null;
        document.getElementById('priorityModal').classList.add('hidden');
    }

    function openConfirmModal(reportId) {
        pendingValidationReportId = Number(reportId) || null;
        console.log('openConfirmModal reportId', reportId, 'pendingValidationReportId', pendingValidationReportId);
        document.getElementById('confirmModalText').textContent = '¿Deseas validar este reporte?';
        document.getElementById('confirmModal').classList.remove('hidden');
    }

    function closeConfirmModal() {
        pendingValidationReportId = null;
        document.getElementById('confirmModal').classList.add('hidden');
    }

    function confirmValidation() {
        if (!pendingValidationReportId) return;
        validateReportAction(pendingValidationReportId, true);
        closeConfirmModal();
    }

    function openRejectModal(reportId) {
        pendingValidationReportId = Number(reportId) || null;
        document.getElementById('rejectReason').value = '';
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
        pendingValidationReportId = null;
    }

    function confirmRejection() {
        const reason = document.getElementById('rejectReason').value.trim();
        if (!reason) {
            showToast('✍️ Ingresa una razón para el rechazo', 'error');
            return;
        }
        if (!pendingValidationReportId) return;
        validateReportAction(pendingValidationReportId, false, reason);
        closeRejectModal();
    }

    async function setPriority(reportId, priority) {
        const targetId = reportId || currentPriorityReportId;
        if (!targetId || !['high', 'medium', 'low', 'normal'].includes(priority)) {
            showToast('⚠️ Seleccione prioridad válida', 'error');
            return;
        }
        closePriorityModal();
        await setPriorityAction(targetId, priority);
    }

    function validateReport(reportId) {
        console.log('validateReport', reportId);
        openConfirmModal(reportId);
    }

    function rejectReport(reportId) {
        console.log('rejectReport', reportId);
        openRejectModal(reportId);
    }

    function validateReportFromDetail(reportId) {
        console.log('validateReportFromDetail', reportId);
        openConfirmModal(reportId);
    }

    function rejectReportFromDetail(reportId) {
        console.log('rejectReportFromDetail', reportId);
        openRejectModal(reportId);
    }

    async function validateReportAction(reportId, valido, notas = '') {
        try {
            const payload = {
                action: 'validate_report',
                report_id: reportId,
                valido: valido ? 1 : 0,
                notas: notas,
                user_id: currentUser && currentUser.id ? currentUser.id : 1
            };
            console.log('validateReportAction request', payload);

            const response = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            console.log('validateReportAction result', result);
            if (result.success) {
                showToast(`✅ Reporte ${valido ? 'validado' : 'rechazado'}`, 'success');
                loadReports();
                showScreen('screenList');
            } else {
                showToast(`❌ ${result.message || 'Error al procesar reporte'}`, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    }

    async function setPriorityAction(reportId, priority) {
        try {
            const response = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'set_priority',
                    report_id: reportId,
                    prioridad: priority
                })
            });

            const result = await response.json();
            if (result.success) {
                showToast('✅ Prioridad cambiada', 'success');
                loadReports();
            } else {
                showToast('❌ Error al cambiar prioridad', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    }

    function reopenReport(reportId){
      if(confirm('¿Reabrir este reporte?')){
        showToast('✓ Reporte reabierto exitosamente');
      }
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        currentUser = getStoredUser();
        loadReports();
        loadStats();

        // Add event listeners for filters
        document.getElementById('searchInput').addEventListener('input', applyFilters);
        document.getElementById('statusFilter').addEventListener('change', applyFilters);
        document.getElementById('priorityFilter').addEventListener('change', applyFilters);
        document.getElementById('companyFilter').addEventListener('change', applyFilters);
    });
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

  requireRole(['inspector_reportes']);
</script>
</body>
</html>