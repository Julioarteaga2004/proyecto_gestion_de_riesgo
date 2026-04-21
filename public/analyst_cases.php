<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

$db = Database::getInstance();

// Obtener organizaciones
$orgs = $db->query("SELECT id, nombre FROM organizaciones WHERE activa = 1");

// Obtener estadísticas
$stats = $db->queryOne("SELECT 
    COUNT(CASE WHEN estado = 'pending_validation' THEN 1 END) as pendientes,
    COUNT(CASE WHEN estado = 'valido' THEN 1 END) as validados,
    COUNT(CASE WHEN estado = 'rechazado' THEN 1 END) as rechazados,
    COUNT(*) as total
    FROM reportes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Analista de Reportes - SRARO</title>
    <style>
      :root {
        --primary:#1E3A5F;
        --accent:#6366F1;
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
      .screen-content { padding: 16px; padding-bottom: calc(var(--safe-bottom) + 20px); }
      .section-title { font-weight: 800; font-size: 13px; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 16px 8px; margin-top: 12px; }
      .stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 0 16px 16px; }
      .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 12px; box-shadow: var(--shadow-sm); text-align: center; }
      .stat-card h3 { font-size: 11px; color: var(--text-light); font-weight: 600; margin-bottom: 6px; text-transform: uppercase; }
      .stat-card .value { font-size: 22px; font-weight: 800; color: var(--primary); }
      .stat-card .sub { font-size: 11px; color: var(--text-light); margin-top: 4px; }
      .tab-nav { display: flex; overflow-x: auto; gap: 0; margin: 0 16px; border-bottom: 1px solid var(--border); }
      .tab-btn { padding: 12px 14px; font-size: 13px; font-weight: 600; background: transparent; border: none; cursor: pointer; color: var(--text-light); white-space: nowrap; border-bottom: 2px solid transparent; margin-bottom: -1px; transition: all 0.2s; }
      .tab-btn.active { color: var(--accent); border-bottom-color: var(--accent); }
      .tab-btn:hover { color: var(--text); }
      .case-card { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-bottom: 10px; box-shadow: var(--shadow-sm); }
      .case-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px; }
      .case-title { font-weight: 700; color: var(--primary); font-size: 13px; }
      .case-desc { font-size: 12px; color: var(--text-light); margin-bottom: 8px; }
      .case-badges { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 8px; }
      .badge { font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 3px; }
      .badge-critico { background: #FEE2E2; color: #991B1B; }
      .badge-alta { background: #FEF3C7; color: #92400E; }
      .badge-media { background: #DDD6FE; color: #3730A3; }
      .badge-baja { background: #DCFCE7; color: #166534; }
      .badge-status { background: #E0E7FF; }
      .case-meta { font-size: 11px; color: var(--text-light); display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 8px; }
      .case-actions { display: flex; gap: 6px; flex-wrap: wrap; }
      .btn-action { padding: 6px 10px; font-size: 11px; font-weight: 600; border: none; border-radius: 4px; cursor: pointer; transition: all 0.2s; }
      .btn-view { background: #E0E7FF; color: #3730A3; }
      .btn-view:active { background: #C7D2FE; }
      .btn-update { background: #FEF3C7; color: #92400E; }
      .btn-update:active { background: #FCD34D; }
      .btn-resolve { background: #DCFCE7; color: #166534; }
      .btn-resolve:active { background: #BBF7D0; }
      .btn-success { background: #DCFCE7; color: #166534; }
      .btn-success:active { background: #BBF7D0; }
      .btn-danger { background: #FEE2E2; color: #991B1B; }
      .btn-danger:active { background: #FECACA; }
      .btn-primary { background: var(--accent); color: white; }
      .btn-primary:active { opacity: 0.8; }
      .empty-state { padding: 40px 16px; text-align: center; color: var(--text-light); }
      .modal { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: flex-end; z-index: 1000; }
      .modal.hidden { display: none; }
      .modal-content { background: var(--surface); border-radius: 12px 12px 0 0; width: 100%; max-height: 80vh; overflow-y: auto; padding: 16px; padding-top: 12px; animation: slideUp 0.3s ease; }
      @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
      .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; border-bottom: 1px solid var(--border); padding-bottom: 12px; }
      .modal-header h3 { font-size: 14px; font-weight: 700; }
      .modal-close { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--text-light); }
      .form-group { margin-bottom: 12px; }
      .form-group label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; color: var(--text); }
      .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; border: 1px solid var(--border); border-radius: 4px; font-size: 13px; font-family: inherit; }
      .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 2px rgba(99,102,241,0.1); }
      .form-group textarea { min-height: 80px; resize: vertical; }
      .form-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 12px; }
      .form-actions .btn-cancel, .form-actions .btn-submit { padding: 10px; font-size: 14px; font-weight: 700; border-radius: 8px; border: none; cursor: pointer; min-height: 40px; }
      .form-actions .btn-cancel { background: #E5E7EB; color: #374151; }
      .form-actions .btn-submit { background: var(--accent); color: white; }
      .report-list { max-height: 200px; overflow-y: auto; border: 1px solid var(--border); border-radius: 4px; padding: 8px; }
      .report-item { padding: 8px; border-bottom: 1px solid var(--border); cursor: pointer; }
      .report-item:hover { background: #F9FAFB; }
      .report-item.selected { background: #E0E7FF; }
      .note-item { background: #F9FAFB; padding: 8px; margin-bottom: 8px; border-radius: 4px; }
      .note-item .meta { font-size: 11px; color: var(--text-light); }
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
          <div class="topbar-title" id="topbarTitle">Analista de Reportes</div>
          <div class="topbar-sub" id="topbarSub">Revisión de reportes</div>
        </div>
      </div>
      <div class="topbar-right">
        <button class="btn-icon" onclick="createCase()" title="Nuevo caso">➕</button>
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
              <div class="value" id="stat-pending"><?php echo $stats['pendientes']; ?></div>
              <div class="sub">En investigación</div>
            </div>
            <div class="stat-card">
              <h3>Validados</h3>
              <div class="value" id="stat-validated"><?php echo $stats['validados']; ?></div>
              <div class="sub">Este mes</div>
            </div>
            <div class="stat-card">
              <h3>Pendientes</h3>
              <div class="value" id="stat-attention">0</div>
              <div class="sub">Atención requerida</div>
            </div>
            <div class="stat-card">
              <h3>Rechazados</h3>
              <div class="value" id="stat-rejected"><?php echo $stats['rechazados']; ?></div>
              <div class="sub">Alta prioridad</div>
            </div>
          </div>

          <div class="tab-nav">
            <button class="tab-btn active" onclick="showTab('pending')">Pendientes</button>
            <button class="tab-btn" onclick="showTab('validated')">Validados</button>
            <button class="tab-btn" onclick="showTab('rejected')">Rechazados</button>
            <button class="tab-btn" onclick="showTab('studies')">Casos</button>
          </div>

          <div class="section-title" style="margin-bottom:8px" id="title-pending">Reportes Pendientes</div>
          <div id="tab-pending" class="tab-content">
            <!-- Reportes pendientes se cargarán aquí -->
          </div>

          <div class="section-title" style="margin-bottom:8px; display:none" id="title-validated">Reportes Validados</div>
          <div id="tab-validated" class="tab-content" style="display:none">
            <!-- Reportes validados se cargarán aquí -->
          </div>

          <div class="section-title" style="margin-bottom:8px; display:none" id="title-rejected">Reportes Rechazados</div>
          <div id="tab-rejected" class="tab-content" style="display:none">
            <!-- Reportes rechazados se cargarán aquí -->
          </div>

          <div class="section-title" style="margin-bottom:8px; display:none" id="title-studies">Estudios de Caso</div>
          <div id="tab-studies" class="tab-content" style="display:none">
            <!-- Estudios se cargarán aquí -->
          </div>
        </div>
      </section>

      <section class="screen hidden-right" id="screenDetail">
        <div class="screen-content" id="detailContent">
          <!-- Detalle del caso se cargará aquí -->
        </div>
      </section>

      <section class="screen hidden-right" id="screenCreateCase">
        <div class="screen-content">
          <div class="section-title">Crear Nuevo Caso</div>
          <div class="case-card">
            <form id="caseForm" onsubmit="submitCase(event)">
              <div class="form-group">
                <label>Título del Caso</label>
                <input type="text" name="titulo" required>
              </div>
              <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" required></textarea>
              </div>
              <div class="form-group">
                <label>Empresa</label>
                <select name="organizacion_id" required>
                  <option value="">Seleccionar</option>
                  <?php foreach ($orgs as $org): ?>
                    <option value="<?php echo $org['id']; ?>"><?php echo htmlspecialchars($org['nombre']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>Prioridad</label>
                <select name="prioridad" required>
                  <option value="baja">Baja</option>
                  <option value="media">Media</option>
                  <option value="alta">Alta</option>
                  <option value="critico">Crítica</option>
                </select>
              </div>
              <div class="form-group">
                <label>Reportes Relacionados</label>
                <div id="reportsList" class="report-list">
                  <!-- Reportes se cargarán aquí -->
                </div>
                <p class="hint-text">Selecciona reportes validados para relacionar</p>
              </div>
              <div class="form-group">
                <label>Fotos de Cambios Realizados</label>
                <input type="file" name="fotos_cambios" multiple accept="image/*">
                <p class="hint-text">Sube fotos que demuestren los cambios realizados</p>
              </div>
              <div class="form-actions">
                <button type="button" onclick="goBack()" class="btn-cancel">Cancelar</button>
                <button type="submit" class="btn-submit">Crear</button>
              </div>
            </form>
          </div>
        </div>
      </section>
    </div>
  </div>

  <!-- Modal para agregar notas -->
  <div class="modal hidden" id="noteModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Agregar Nota</h3>
        <button class="modal-close" onclick="closeModal('noteModal')">×</button>
      </div>
      <form id="noteForm" onsubmit="submitNote(event)">
        <div class="form-group">
          <label>Nota</label>
          <textarea name="nota" required></textarea>
        </div>
        <div class="form-actions">
          <button type="button" onclick="closeModal('noteModal')" class="btn-cancel">Cancelar</button>
          <button type="submit" class="btn-submit">Agregar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal para resolver caso -->
  <div class="modal hidden" id="resolveModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Resolver Caso</h3>
        <button class="modal-close" onclick="closeModal('resolveModal')">×</button>
      </div>
      <form id="resolveForm" onsubmit="submitResolution(event)">
        <div class="form-group">
          <label>Descripción de la Intervención</label>
          <textarea name="descripcion" required></textarea>
        </div>
        <div class="form-group">
          <label>Tipo de Intervención</label>
          <select name="tipo_intervencion" required>
            <option value="tecnica">Técnica</option>
            <option value="medica">Médica</option>
            <option value="psicologica">Psicológica</option>
            <option value="administrativa">Administrativa</option>
          </select>
        </div>
        <div class="form-group">
          <label>Evidencia (opcional)</label>
          <input type="file" name="evidencia" multiple>
          <p class="hint-text">Imágenes, documentos, etc.</p>
        </div>
        <div class="form-actions">
          <button type="button" onclick="closeModal('resolveModal')" class="btn-cancel">Cancelar</button>
          <button type="submit" class="btn-submit">Resolver</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal para subir evidencia de validación -->
  <div class="modal hidden" id="evidenceModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Subir Evidencia de Validación</h3>
        <button class="modal-close" onclick="closeModal('evidenceModal')">×</button>
      </div>
      <form id="evidenceForm" onsubmit="submitEvidence(event)">
        <div class="form-group">
          <label>Archivos de Evidencia</label>
          <input type="file" name="evidencia" multiple accept="image/*,.pdf,.doc,.docx" required>
          <p class="hint-text">Selecciona fotos o documentos que demuestren que se hicieron los cambios</p>
        </div>
        <div class="form-actions">
          <button type="button" onclick="closeModal('evidenceModal')" class="btn-cancel">Cancelar</button>
          <button type="submit" class="btn-submit">Subir y Validar</button>
        </div>
      </form>
    </div>
  </div>

  <div class="toast hidden" id="toast"></div>

      <script>
        let currentCaseId = null;
        let selectedReports = [];
        let casesData = { active: [], resolved: [], studies: [] };
        let currentReportId = null;

        function showTab(tabName){
          ['pending','validated','rejected','studies'].forEach(tab => {
            document.getElementById('tab-' + tab).style.display = tab === tabName ? 'block' : 'none';
            document.getElementById('title-' + tab).style.display = tab === tabName ? 'block' : 'none';
          });
          document.querySelectorAll('.tab-btn').forEach((btn,idx) => {
            btn.classList.toggle('active', ['pending','validated','rejected','studies'][idx] === tabName);
          });
          loadCases(tabName);
        }

        function loadCases(tabName) {
          let estado = '';
          if (tabName === 'pending') estado = 'pending_validation';
          else if (tabName === 'validated') estado = 'valido';
          else if (tabName === 'rejected') estado = 'rechazado';
          
          if (estado) {
            fetch('api/cases.php?action=list&estado=' + estado)
              .then(r => r.json())
              .then(data => {
                casesData[tabName] = Array.isArray(data) ? data : [];
                renderCases(tabName);
              })
              .catch(err => {
                console.error('Error loading cases for ' + tabName + ':', err);
                casesData[tabName] = [];
                renderCases(tabName);
              });
          } else {
            // Para studies
            fetch('api/cases.php?action=reports')
              .then(r => r.json())
              .then(data => {
                casesData[tabName] = Array.isArray(data) ? data : [];
                renderCases(tabName);
              })
              .catch(err => {
                console.error('Error loading studies:', err);
                casesData[tabName] = [];
                renderCases(tabName);
              });
          }
        }

        function renderCases(tabName) {
          const container = document.getElementById('tab-' + tabName);
          const items = Array.isArray(casesData[tabName]) ? casesData[tabName] : [];

          if (tabName === 'studies') {
            container.innerHTML = items.map(r => `
              <div class="case-card">
                <div class="case-header">
                  <div class="case-title">Reporte #${r.id}</div>
                  <span class="badge badge-status">Validado</span>
                </div>
                <div class="case-desc">${r.descripcion}</div>
                <div class="case-meta">
                  <span>🏢 ${r.organizacion}</span>
                  <span>📅 ${new Date(r.creado_en).toLocaleDateString()}</span>
                </div>
                <div class="case-actions">
                  <button class="btn-action btn-view" onclick="viewReport(${r.id})">👁️ Ver</button>
                  <button class="btn-action btn-primary" onclick="createCaseFromReport(${r.id})" style="flex:1">📁 Crear Caso</button>
                </div>
              </div>
            `).join('') || '<div class="empty-state">No hay reportes validados para casos</div>';
          } else if (tabName === 'rejected') {
            container.innerHTML = items.map(r => `
              <div class="case-card">
                <div class="case-header">
                  <div class="case-title">Reporte #${r.id}</div>
                  <span class="badge badge-danger">Rechazado</span>
                </div>
                <div class="case-desc">${r.descripcion}</div>
                <div class="case-badges">
                  <span class="badge badge-status">${r.notas_validacion || 'Sin razón'}</span>
                </div>
                <div class="case-meta">
                  <span>🏢 ${r.organizacion}</span>
                  <span>📅 ${new Date(r.creado_en).toLocaleDateString()}</span>
                </div>
                <div class="case-actions">
                  <button class="btn-action btn-view" onclick="viewReport(${r.id})">👁️ Ver</button>
                </div>
              </div>
            `).join('') || '<div class="empty-state">No hay reportes rechazados</div>';
          } else if (tabName === 'validated') {
            container.innerHTML = items.map(r => `
              <div class="case-card">
                <div class="case-header">
                  <div class="case-title">Reporte #${r.id}</div>
                  <span class="badge badge-${r.prioridad || 'normal'}">${r.prioridad || 'normal'}</span>
                </div>
                <div class="case-desc">${r.descripcion}</div>
                <div class="case-badges">
                  <span class="badge badge-status">Validado</span>
                </div>
                <div class="case-meta">
                  <span>🏢 ${r.organizacion}</span>
                  <span>📅 ${new Date(r.creado_en).toLocaleDateString()}</span>
                </div>
                <div class="case-actions">
                  <button class="btn-action btn-view" onclick="viewReport(${r.id})">👁️ Ver</button>
                </div>
              </div>
            `).join('') || '<div class="empty-state">No hay reportes validados</div>';
          } else {
            container.innerHTML = items.map(r => `
              <div class="case-card">
                <div class="case-header">
                  <div class="case-title">Reporte #${r.id}</div>
                  <span class="badge badge-${r.prioridad || 'normal'}">${r.prioridad || 'normal'}</span>
                </div>
                <div class="case-desc">${r.descripcion}</div>
                <div class="case-badges">
                  <span class="badge badge-status">${r.estado}</span>
                </div>
                <div class="case-meta">
                  <span>🏢 ${r.organizacion}</span>
                  <span>📅 ${new Date(r.creado_en).toLocaleDateString()}</span>
                </div>
                <div class="case-actions">
                  <button class="btn-action btn-view" onclick="viewReport(${r.id})">👁️ Ver</button>
                  <button class="btn-action btn-success" onclick="validateReport(${r.id})">✓ Validar</button>
                  <button class="btn-action btn-danger" onclick="rejectReport(${r.id})">✗ Rechazar</button>
                </div>
              </div>
            `).join('') || '<div class="empty-state">No hay reportes</div>';
          }
        }

        function createCase(prefillReport = null){
          selectedReports = [];
          document.getElementById('caseForm').reset();

          if (prefillReport) {
            selectedReports = [prefillReport.id];
            const form = document.getElementById('caseForm');
            form.titulo.value = `Caso de reporte #${prefillReport.id}`;
            form.descripcion.value = prefillReport.descripcion || '';
            form.organizacion_id.value = prefillReport.organizacion_asignada_id || '';
            form.prioridad.value = prefillReport.prioridad || 'normal';
          }

          loadValidatedReports(prefillReport ? prefillReport.id : null);
          showScreen('screenCreateCase');
        }

        function loadValidatedReports(selectedReportId = null) {
          fetch('api/cases.php?action=reports')
            .then(r => r.json())
            .then(data => {
              const container = document.getElementById('reportsList');
              container.innerHTML = data.map(r => `
                <div class="report-item" data-report-id="${r.id}" onclick="toggleReport(${r.id}, this)">
                  <strong>#${r.id}</strong> ${r.descripcion}
                </div>
              `).join('');

              if (selectedReportId) {
                selectedReports = [selectedReportId];
                const selectedEl = container.querySelector(`[data-report-id="${selectedReportId}"]`);
                if (selectedEl) {
                  selectedEl.classList.add('selected');
                }
              }
            });
        }

        function toggleReport(id, el) {
          if (selectedReports.includes(id)) {
            selectedReports = selectedReports.filter(x => x !== id);
            el.classList.remove('selected');
          } else {
            selectedReports.push(id);
            el.classList.add('selected');
          }
        }

        function viewCase(caseId){
          currentCaseId = caseId;
          fetch('api/cases.php?action=detail&id=' + caseId)
            .then(r => r.json())
            .then(data => {
              renderCaseDetail(data);
              showScreen('screenDetail');
            });
        }

        function renderCaseDetail(data) {
          const content = document.getElementById('detailContent');
          content.innerHTML = `
            <div class="section-title">Caso #${data.case.id}</div>
            <div class="case-card">
              <div class="case-header">
                <div class="case-title">${data.case.titulo}</div>
                <span class="badge badge-${data.case.prioridad}">${data.case.prioridad}</span>
              </div>
              <div class="case-desc">${data.case.descripcion}</div>
              <div class="case-meta">
                <span>🏢 ${data.case.organizacion}</span>
                <span>📅 ${new Date(data.case.creado_en).toLocaleDateString()}</span>
              </div>
            </div>

            <div class="section-title">Reportes Relacionados</div>
            ${data.reports.map(r => `
              <div class="case-card">
                <div class="case-title">#${r.id} ${r.descripcion}</div>
                <div class="case-meta">
                  <span>📅 ${new Date(r.creado_en).toLocaleDateString()}</span>
                  <span>Estado: ${r.estado}</span>
                </div>
              </div>
            `).join('')}

            <div class="section-title">Notas Internas</div>
            <div id="notesContainer">
              ${data.notes.map(n => `
                <div class="note-item">
                  <div>${n.nota}</div>
                  <div class="meta">${n.usuario} - ${new Date(n.creado_en).toLocaleDateString()}</div>
                </div>
              `).join('')}
            </div>
            <button class="btn-primary" onclick="addNote()" style="width:100%; margin:16px 0;">➕ Agregar Nota</button>

            <div class="section-title">Historial de Soluciones</div>
            ${data.resolutions.map(res => `
              <div class="case-card">
                <div class="case-desc">${res.descripcion}</div>
                <div class="case-meta">
                  <span>👤 ${res.resuelto_por}</span>
                  <span>📅 ${new Date(res.resuelto_en).toLocaleDateString()}</span>
                  <span>Tipo: ${res.tipo_intervencion}</span>
                </div>
              </div>
            `).join('')}
          `;
        }

        function editCase(caseId){
          // Implementar edición
          showToast('Función de edición próximamente');
        }

        function resolveCase(caseId){
          currentCaseId = caseId;
          document.getElementById('resolveModal').classList.remove('hidden');
        }

        function addNote(){
          document.getElementById('noteModal').classList.remove('hidden');
        }

        function submitCase(e){
          e.preventDefault();
          
          // Validar datos
          const titulo = document.querySelector('input[name="titulo"]').value.trim();
          const descripcion = document.querySelector('textarea[name="descripcion"]').value.trim();
          const organizacion_id = document.querySelector('select[name="organizacion_id"]').value;
          const prioridad = document.querySelector('select[name="prioridad"]').value;
          
          if (!titulo) {
            showToast('⚠️ Por favor ingresa un título');
            return;
          }
          if (!descripcion) {
            showToast('⚠️ Por favor ingresa una descripción');
            return;
          }
          if (!organizacion_id) {
            showToast('⚠️ Por favor selecciona una empresa');
            return;
          }
          if (!prioridad) {
            showToast('⚠️ Por favor selecciona una prioridad');
            return;
          }

          const formData = new FormData(e.target);
          const data = {
            titulo: titulo,
            descripcion: descripcion,
            organizacion_id: organizacion_id,
            prioridad: prioridad,
            reportes: selectedReports
          };

          console.log('Enviando datos:', data);
          showToast('Creando caso...');

          // Crear el caso
          fetch('api/cases.php?action=create', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
          })
          .then(r => {
            console.log('Respuesta status:', r.status);
            return r.text(); // Leer como texto primero
          })
          .then(text => {
            console.log('Respuesta texto:', text);
            try {
              const res = JSON.parse(text);
              console.log('Respuesta JSON:', res);
              
              if (res.success) {
                const caseId = res.id;
                console.log('Caso creado con ID:', caseId);
                
                // Subir fotos si hay
                const photoInputs = document.querySelectorAll('input[name="fotos_cambios"]');
                let hasPhotos = false;
                
                for (const input of photoInputs) {
                  if (input.files && input.files.length > 0) {
                    hasPhotos = true;
                    const uploadData = new FormData();
                    uploadData.append('case_id', caseId);
                    
                    for (let i = 0; i < input.files.length; i++) {
                      uploadData.append('fotos[]', input.files[i]);
                    }

                    fetch('api/cases.php?action=upload_case_photos', {
                      method: 'POST',
                      body: uploadData
                    })
                    .then(r => r.json())
                    .then(uploadRes => {
                      console.log('Upload response:', uploadRes);
                      if (uploadRes.success && uploadRes.uploaded.length > 0) {
                        showToast('✓ Caso creado con ' + uploadRes.uploaded.length + ' foto(s)');
                      }
                    })
                    .catch(err => console.error('Upload error:', err));
                    
                    break; // Solo el primer input
                  }
                }

                if (!hasPhotos) {
                  showToast('✓ Caso creado exitosamente');
                }
                
                setTimeout(() => {
                  goBack();
                  reloadAllLists();
                }, 1000);
              } else {
                showToast('Error: ' + (res.error || 'desconocido'));
              }
            } catch (err) {
              console.error('JSON parse error:', err, 'Text was:', text);
              showToast('Error al procesar respuesta del servidor');
            }
          })
          .catch(err => {
            console.error('Fetch error:', err);
            showToast('Error al crear caso: ' + err.message);
          });
        }

        function submitNote(e){
          e.preventDefault();
          const formData = new FormData(e.target);
          const data = {
            case_id: currentCaseId,
            nota: formData.get('nota')
          };

          fetch('api/cases.php?action=add_note', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
          })
          .then(r => r.json())
          .then(res => {
            if (res.success) {
              closeModal('noteModal');
              viewCase(currentCaseId);
              showToast('✓ Nota agregada');
            }
          });
        }

        function submitResolution(e){
          e.preventDefault();
          const formData = new FormData(e.target);
          const data = {
            case_id: currentCaseId,
            descripcion: formData.get('descripcion'),
            tipo_intervencion: formData.get('tipo_intervencion')
          };

          fetch('api/cases.php?action=resolve', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
          })
          .then(r => r.json())
          .then(res => {
            if (res.success) {
              const resolucionId = res.resolucion_id;
              // Upload evidencia si hay archivos
              const fileInput = document.querySelector('input[name="evidencia"]');
              const files = fileInput?.files ?? [];
              
              if (files.length > 0) {
                const uploadData = new FormData();
                uploadData.append('resolucion_id', resolucionId);
                for (let i = 0; i < files.length; i++) {
                  uploadData.append('evidencia[]', files[i]);
                }

                fetch('api/cases.php?action=upload_evidence', {
                  method: 'POST',
                  body: uploadData
                })
                .then(r => r.json())
                .then(uploadRes => {
                  if (uploadRes.success && uploadRes.uploaded.length > 0) {
                    showToast('✓ Caso resuelto y ' + uploadRes.uploaded.length + ' archivo(s) subido(s)');
                  } else if (uploadRes.success) {
                    showToast('✓ Caso resuelto (sin archivos)');
                  } else {
                    showToast('✓ Caso resuelto (error en evidencia: ' + (uploadRes.error || 'sin archivos') + ')');
                  }
                  closeModal('resolveModal');
                  reloadAllLists();
                  goBack();
                })
                .catch(err => {
                  console.error('Upload error:', err);
                  showToast('✓ Caso resuelto (error en carga de evidencia)');
                  closeModal('resolveModal');
                  reloadAllLists();
                  goBack();
                });
              } else {
                showToast('✓ Caso resuelto sin evidencia');
                closeModal('resolveModal');
                reloadAllLists();
                goBack();
              }
            } else {
              showToast('Error: ' + res.error);
            }
          });
        }

        function closeModal(id){
          document.getElementById(id).classList.add('hidden');
        }

        function goBack(){
          showScreen('screenList');
        }

        function showScreen(id){
          const backBtn = document.getElementById('backBtn');
          const topbarTitle = document.getElementById('topbarTitle');
          const topbarSub = document.getElementById('topbarSub');

          if (id === 'screenCreateCase') {
            backBtn.style.visibility = 'visible';
            topbarTitle.textContent = 'Nuevo Caso';
            topbarSub.textContent = 'Completa los datos';
          } else if (id === 'screenDetail') {
            backBtn.style.visibility = 'visible';
            topbarTitle.textContent = 'Detalle Caso';
            topbarSub.textContent = 'Información del caso';
          } else {
            backBtn.style.visibility = 'hidden';
            topbarTitle.textContent = 'Analista de Reportes';
            topbarSub.textContent = 'Revisión de reportes';
          }

          ['screenList','screenCreateCase','screenDetail'].forEach(screenId => {
            const el = document.getElementById(screenId);
            if (!el) return;
            el.className = 'screen ' + (screenId===id ? 'active' : 'hidden-right');
          });
        }

        function exitToHome(){
          window.location.href = 'index.php';
        }

        function showToast(msg){
          let toast = document.getElementById('toast');
          if (!toast) {
            // Crear el elemento si no existe
            toast = document.createElement('div');
            toast.id = 'toast';
            toast.className = 'toast hidden';
            document.body.appendChild(toast);
          }
          toast.textContent = msg;
          toast.classList.remove('hidden');
          setTimeout(() => toast.classList.add('hidden'), 4200);
        }

        function refreshStats() {
          fetch('api/cases.php?action=stats')
            .then(r => r.json())
            .then(data => {
              if (data && typeof data === 'object') {
                const els = {
                  'stat-pending': data.pendientes ?? 0,
                  'stat-validated': data.validados ?? 0,
                  'stat-attention': data.pendientes ?? 0,
                  'stat-rejected': data.rechazados ?? 0
                };
                
                Object.keys(els).forEach(id => {
                  const el = document.getElementById(id);
                  if (el) el.textContent = els[id];
                });
              }
            })
            .catch(err => {
              console.error('Error refreshing stats:', err);
            });
        }

        function reloadAllLists() {
          loadCases('pending');
          loadCases('validated');
          loadCases('rejected');
          loadCases('studies');
          refreshStats();
        }

        function validateReport(id) {
          if (confirm('¿Validar este reporte?')) {
            fetch('api/cases.php?action=validate_report&id=' + id, { method: 'POST' })
              .then(r => r.json())
              .then(res => {
                if (res.success) {
                  showToast('✓ Reporte validado');
                  reloadAllLists();
                } else {
                  showToast('Error: ' + res.error);
                }
              });
          }
        }

        function openEvidenceModal(id) {
          currentReportId = id;
          document.getElementById('evidenceModal').classList.remove('hidden');
        }

        function submitEvidence(event) {
          event.preventDefault();
          const formData = new FormData(event.target);
          const files = formData.getAll('evidencia');
          
          if (files.length === 0) {
            showToast('Selecciona al menos un archivo');
            return;
          }

          // First upload evidence
          const uploadData = new FormData();
          uploadData.append('reporte_id', currentReportId);
          files.forEach(file => uploadData.append('evidencia[]', file));

          fetch('api/cases.php?action=upload_validation_evidence', {
            method: 'POST',
            body: uploadData
          })
          .then(r => r.json())
          .then(uploadRes => {
            if (uploadRes.success) {
              // Then validate the report
              return fetch('api/cases.php?action=validate_report&id=' + currentReportId, { method: 'POST' });
            } else {
              throw new Error('Error subiendo evidencia: ' + (uploadRes.error || 'desconocido'));
            }
          })
          .then(r => r.json())
          .then(validateRes => {
            if (validateRes.success) {
              showToast('✓ Reporte validado con evidencia');
              closeModal('evidenceModal');
              reloadAllLists();
              goBack();
            } else {
              showToast('Error validando: ' + validateRes.error);
            }
          })
          .catch(err => {
            console.error('Error:', err);
            showToast('Error: ' + err.message);
          });
        }

        function downloadPDF(id) {
          const url = 'api/cases.php?action=generate_pdf&id=' + id;
          window.open(url, '_blank');
        }

        function rejectReport(id) {
          const reason = prompt('Razón del rechazo:');
          if (reason) {
            fetch('api/cases.php?action=reject_report&id=' + id, { 
              method: 'POST', 
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ reason: reason })
            })
              .then(r => r.json())
              .then(res => {
                if (res.success) {
                  showToast('✓ Reporte rechazado');
                  reloadAllLists();
                } else {
                  showToast('Error: ' + res.error);
                }
              });
          }
        }

        function viewReport(id) {
          fetch('api/cases.php?action=report_detail&id=' + id)
            .then(r => r.json())
            .then(data => {
              if (!data || !data.id) {
                showToast('No se encontró el reporte');
                return;
              }
              renderReportDetail(data);
              showScreen('screenDetail');
            });
        }

        function renderReportDetail(report) {
          const content = document.getElementById('detailContent');
          let actions = '';
          
          if (report.estado === 'pending_validation') {
            actions = `
              <div class="case-actions" style="margin:16px 0;">
                <button class="btn-action btn-success" onclick="validateReport(${report.id})">✓ Validar</button>
                <button class="btn-action btn-danger" onclick="rejectReport(${report.id})">✗ Rechazar</button>
              </div>
            `;
          } else if (report.estado === 'valido') {
            actions = `
              <div class="case-actions" style="margin:16px 0;">
                <button class="btn-action btn-primary" onclick="downloadPDF(${report.id})">📄 Descargar PDF</button>
              </div>
            `;
          }
          
          content.innerHTML = `
            <div class="section-title">Reporte #${report.id}</div>
            <div class="case-card">
              <div class="case-header">
                <div class="case-title">${report.descripcion}</div>
                <span class="badge badge-${report.prioridad || 'normal'}">${report.prioridad || 'normal'}</span>
              </div>
              <div class="case-desc">${report.notas_validacion || ''}</div>
              <div class="case-meta">
                <span>🏢 ${report.organizacion || 'No asignada'}</span>
                <span>📅 ${new Date(report.creado_en).toLocaleDateString()}</span>
                <span>Estado: ${report.estado}</span>
              </div>
            </div>
            ${actions}
            <div class="case-actions" style="margin:16px 0;">
              <button class="btn-action btn-view" onclick="goBack()">← Volver</button>
            </div>
          `;
        }

        function createCaseFromReport(id) {
          fetch('api/cases.php?action=report_detail&id=' + id)
            .then(r => r.json())
            .then(report => {
              if (report && report.id) {
                createCase(report);
              } else {
                showToast('No se pudo cargar el reporte para crear el caso');
              }
            });
        }

        // Cargar datos iniciales
        document.addEventListener('DOMContentLoaded', () => {
          refreshStats();
          loadCases('pending');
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

  requireRole(['analista_casos']);
</script>
</body>
</html>