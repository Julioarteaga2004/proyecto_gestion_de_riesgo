<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Analista de Casos - SRARO</title>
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
      .collapsible-header { padding: 12px 14px; background: var(--surface); border-bottom: 1px solid var(--border); cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 8px; font-weight: 600; font-size: 13px; color: var(--text); user-select: none; margin-bottom: 8px; border-radius: 8px; }
      .collapsible-header:hover { background: #FAFBFC; }
      .toggle-icon { font-size: 16px; transition: transform 0.3s ease; color: var(--accent); }
      .toggle-icon.collapsed { transform: rotate(-90deg); }
      .collapsible-content { padding: 12px 14px; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; max-height: 1000px; overflow: hidden; opacity: 1; transition: all 0.3s ease; margin-bottom: 12px; }
      .collapsible-content.collapsed { max-height: 0; opacity: 0; padding: 0; margin-bottom: 0; border: none; }
      .case-card { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-bottom: 10px; box-shadow: var(--shadow-sm); }
      .case-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px; }
      .case-title { font-weight: 700; color: var(--primary); font-size: 13px; }
      .case-desc { font-size: 12px; color: var(--text-light); margin-bottom: 8px; }
      .case-badges { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 8px; }
      .badge { font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 3px; }
      .badge-critica { background: #FEE2E2; color: #991B1B; }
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
      select[multiple], .multi-select { min-height: 90px; }
      .hint-text { font-size: 11px; color: var(--text-light); margin-top: 4px; }
      .toast { position: fixed; bottom: 16px; left: 16px; right: 16px; padding: 12px 16px; background: var(--primary); color: white; border-radius: 6px; font-size: 13px; font-weight: 600; z-index: 2000; animation: slideUp 0.3s ease; }
      .toast.hidden { display: none; }
      .report-list { max-height: 200px; overflow-y: auto; border: 1px solid var(--border); border-radius: 4px; padding: 8px; }
      .report-item { padding: 8px; border-bottom: 1px solid var(--border); cursor: pointer; }
      .report-item:hover { background: #F9FAFB; }
      .report-item.selected { background: #E0E7FF; }
      .note-item { background: #F9FAFB; padding: 8px; margin-bottom: 8px; border-radius: 4px; }
      .note-item .meta { font-size: 11px; color: var(--text-light); }
    </style>
</head>
<body>
<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

$db = Database::getInstance();

// Obtener organizaciones
$orgs = $db->query("SELECT id, nombre FROM organizaciones WHERE activa = 1")->fetchAll(PDO::FETCH_ASSOC);

// Obtener estadísticas
$stats = $db->query("SELECT 
    COUNT(CASE WHEN estado = 'abierto' THEN 1 END) as activos,
    COUNT(CASE WHEN estado = 'resuelto' THEN 1 END) as resueltos,
    COUNT(CASE WHEN prioridad = 'critico' THEN 1 END) as criticos
    FROM casos")->fetch(PDO::FETCH_ASSOC);
?>
  <div class="container">
    <div class="topbar">
      <div class="topbar-left">
        <button id="backBtn" onclick="goBack()" style="visibility:hidden"></button>
        <div>
          <div class="topbar-title" id="topbarTitle">Analista de Casos</div>
          <div class="topbar-sub" id="topbarSub">Gestión de casos</div>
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
              <h3>Activos</h3>
              <div class="value" id="stat-active"><?php echo $stats['activos']; ?></div>
              <div class="sub">En investigación</div>
            </div>
            <div class="stat-card">
              <h3>Resueltos</h3>
              <div class="value" id="stat-resolved"><?php echo $stats['resueltos']; ?></div>
              <div class="sub">Este mes</div>
            </div>
            <div class="stat-card">
              <h3>Pendientes</h3>
              <div class="value" id="stat-pending">0</div>
              <div class="sub">Atención requerida</div>
            </div>
            <div class="stat-card">
              <h3>Críticos</h3>
              <div class="value" id="stat-critical"><?php echo $stats['criticos']; ?></div>
              <div class="sub">Alta prioridad</div>
            </div>
          </div>

          <div class="tab-nav">
            <button class="tab-btn active" onclick="showTab('active')">Activos</button>
            <button class="tab-btn" onclick="showTab('resolved')">Resueltos</button>
            <button class="tab-btn" onclick="showTab('studies')">Estudios</button>
          </div>

          <div class="section-title" style="margin-bottom:8px" id="title-active">Casos Activos</div>
          <div id="tab-active" class="tab-content">
            <!-- Casos activos se cargarán aquí -->
          </div>

          <div class="section-title" style="margin-bottom:8px; display:none" id="title-resolved">Casos Resueltos</div>
          <div id="tab-resolved" class="tab-content" style="display:none">
            <!-- Casos resueltos se cargarán aquí -->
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

  <div class="toast hidden" id="toast"></div>

      <script>
        let currentCaseId = null;
        let selectedReports = [];
        let casesData = { active: [], resolved: [], studies: [] };

        function showTab(tabName){
          ['active','resolved','studies'].forEach(tab => {
            document.getElementById('tab-' + tab).style.display = tab === tabName ? 'block' : 'none';
            document.getElementById('title-' + tab).style.display = tab === tabName ? 'block' : 'none';
          });
          document.querySelectorAll('.tab-btn').forEach((btn,idx) => {
            btn.classList.toggle('active', ['active','resolved','studies'][idx] === tabName);
          });
          loadCases(tabName);
        }

        function loadCases(tabName) {
          const estado = tabName === 'active' ? 'abierto' : 'resuelto';
          fetch('api/cases.php?action=list&estado=' + estado)
            .then(r => r.json())
            .then(data => {
              casesData[tabName] = data;
              renderCases(tabName);
            });
        }

        function renderCases(tabName) {
          const container = document.getElementById('tab-' + tabName);
          container.innerHTML = casesData[tabName].map(c => `
            <div class="case-card">
              <div class="case-header">
                <div class="case-title">Caso #${c.id}</div>
                <span class="badge badge-${c.prioridad}">${c.prioridad}</span>
              </div>
              <div class="case-desc">${c.descripcion}</div>
              <div class="case-badges">
                <span class="badge badge-status">${c.estado}</span>
              </div>
              <div class="case-meta">
                <span>🏢 ${c.organizacion}</span>
                <span>📊 ${c.num_reportes} reportes</span>
                <span>📅 ${new Date(c.creado_en).toLocaleDateString()}</span>
              </div>
              <div class="case-actions">
                <button class="btn-action btn-view" onclick="viewCase(${c.id})">👁️ Ver</button>
                <button class="btn-action btn-update" onclick="editCase(${c.id})">✏️ Editar</button>
                <button class="btn-action btn-resolve" onclick="resolveCase(${c.id})">✓ Resolver</button>
              </div>
            </div>
          `).join('') || '<div class="empty-state">No hay casos</div>';
        }

        function createCase(){
          loadValidatedReports();
          showScreen('screenCreateCase');
          document.getElementById('caseForm').reset();
          selectedReports = [];
        }

        function loadValidatedReports() {
          fetch('api/cases.php?action=reports')
            .then(r => r.json())
            .then(data => {
              const container = document.getElementById('reportsList');
              container.innerHTML = data.map(r => `
                <div class="report-item" onclick="toggleReport(${r.id}, this)">
                  <strong>#${r.id}</strong> ${r.descripcion}
                </div>
              `).join('');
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
          const formData = new FormData(e.target);
          const data = {
            titulo: formData.get('titulo'),
            descripcion: formData.get('descripcion'),
            organizacion_id: formData.get('organizacion_id'),
            prioridad: formData.get('prioridad'),
            reportes: selectedReports
          };

          fetch('api/cases.php?action=create', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
          })
          .then(r => r.json())
          .then(res => {
            if (res.success) {
              showToast('✓ Caso creado exitosamente');
              goBack();
              loadCases('active');
            } else {
              showToast('Error: ' + res.error);
            }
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
              closeModal('resolveModal');
              showToast('✓ Caso resuelto');
              loadCases('active');
              goBack();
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
            topbarTitle.textContent = 'Analista de Casos';
            topbarSub.textContent = 'Gestión de casos';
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
          const toast = document.getElementById('toast');
          toast.textContent = msg;
          toast.classList.remove('hidden');
          setTimeout(() => toast.classList.add('hidden'), 4200);
        }

        // Cargar datos iniciales
        document.addEventListener('DOMContentLoaded', () => {
          loadCases('active');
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
      .collapsible-header { padding: 12px 14px; background: var(--surface); border-bottom: 1px solid var(--border); cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 8px; font-weight: 600; font-size: 13px; color: var(--text); user-select: none; margin-bottom: 8px; border-radius: 8px; }
      .collapsible-header:hover { background: #FAFBFC; }
      .toggle-icon { font-size: 16px; transition: transform 0.3s ease; color: var(--accent); }
      .toggle-icon.collapsed { transform: rotate(-90deg); }
      .collapsible-content { padding: 12px 14px; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; max-height: 1000px; overflow: hidden; opacity: 1; transition: all 0.3s ease; margin-bottom: 12px; }
      .collapsible-content.collapsed { max-height: 0; opacity: 0; padding: 0; margin-bottom: 0; border: none; }
      .case-card { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-bottom: 10px; box-shadow: var(--shadow-sm); }
      .case-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px; }
      .case-title { font-weight: 700; color: var(--primary); font-size: 13px; }
      .case-desc { font-size: 12px; color: var(--text-light); margin-bottom: 8px; }
      .case-badges { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 8px; }
      .badge { font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 3px; }
      .badge-critica { background: #FEE2E2; color: #991B1B; }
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
      select[multiple], .multi-select { min-height: 90px; }
      .hint-text { font-size: 11px; color: var(--text-light); margin-top: 4px; }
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
          <div class="topbar-title" id="topbarTitle">Analista de Casos</div>
          <div class="topbar-sub" id="topbarSub">Gestión de casos</div>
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
              <h3>Activos</h3>
              <div class="value" id="stat-active">23</div>
              <div class="sub">En investigación</div>
            </div>
            <div class="stat-card">
              <h3>Resueltos</h3>
              <div class="value" id="stat-resolved">156</div>
              <div class="sub">Este mes</div>
            </div>
            <div class="stat-card">
              <h3>Pendientes</h3>
              <div class="value" id="stat-pending">8</div>
              <div class="sub">Atención requerida</div>
            </div>
            <div class="stat-card">
              <h3>Críticos</h3>
              <div class="value" id="stat-critical">3</div>
              <div class="sub">Alta prioridad</div>
            </div>
          </div>

          <div class="tab-nav">
            <button class="tab-btn active" onclick="showTab('active')">Activos</button>
            <button class="tab-btn" onclick="showTab('resolved')">Resueltos</button>
            <button class="tab-btn" onclick="showTab('studies')">Estudios</button>
          </div>

          <div class="section-title" style="margin-bottom:8px" id="title-active">Casos Activos</div>
          <div id="tab-active" class="tab-content">
            <div class="case-card">
              <div class="case-header">
                <div class="case-title">Caso #CS-2024-001</div>
                <span class="badge badge-critica">Crítica</span>
              </div>
              <div class="case-desc">Sistema de ventilación defectuoso - Área de producción</div>
              <div class="case-badges">
                <span class="badge badge-status">En Progreso</span>
              </div>
              <div class="case-meta">
                <span>🏢 Empresa ABC</span>
                <span>📊 3 reportes</span>
                <span>📅 05/03/2024</span>
                <span>👤 Carlos Díaz</span>
              </div>
              <div class="case-actions">
                <button class="btn-action btn-view" onclick="viewCase(1)">👁️ Ver</button>
                <button class="btn-action btn-update" onclick="updateCase(1)">✏️ Actualizar</button>
                <button class="btn-action btn-resolve" onclick="resolveCase(1)">✓ Resolver</button>
              </div>
            </div>

            <div class="case-card">
              <div class="case-header">
                <div class="case-title">Caso #CS-2024-002</div>
                <span class="badge badge-alta">Alta</span>
              </div>
              <div class="case-desc">Incidente de seguridad en estacionamiento</div>
              <div class="case-badges">
                <span class="badge badge-status">Investigación</span>
              </div>
              <div class="case-meta">
                <span>🏢 Empresa XYZ</span>
                <span>📊 1 reporte</span>
                <span>📅 07/03/2024</span>
                <span>👤 Ana López</span>
              </div>
              <div class="case-actions">
                <button class="btn-action btn-view" onclick="viewCase(2)">👁️ Ver</button>
                <button class="btn-action btn-update" onclick="updateCase(2)">✏️ Actualizar</button>
                <button class="btn-action btn-resolve" onclick="resolveCase(2)">✓ Resolver</button>
              </div>
            </div>
          </div>

          <div class="section-title" style="margin-bottom:8px; display:none" id="title-resolved">Casos Resueltos</div>
          <div id="tab-resolved" class="tab-content" style="display:none">
            <div class="case-card">
              <div class="case-header">
                <div class="case-title">Caso #CS-2024-015</div>
                <span class="badge badge-baja">Baja</span>
              </div>
              <div class="case-desc">Mantenimiento preventivo de maquinaria</div>
              <div class="case-badges">
                <span class="badge badge-status">Resuelto</span>
              </div>
              <div class="case-meta">
                <span>🏢 Empresa ABC</span>
                <span>⏱️ 5 días</span>
                <span>📅 25/02/2024</span>
                <span>👤 Carlos Díaz</span>
              </div>
              <div class="case-actions">
                <button class="btn-action btn-view" onclick="viewCase(15)">👁️ Ver</button>
                <button class="btn-action btn-primary" onclick="createStudy(15)" style="flex:1">📚 Estudio</button>
              </div>
            </div>
          </div>

          <div class="section-title" style="margin-bottom:8px; display:none" id="title-studies">Estudios de Caso</div>
          <div id="tab-studies" class="tab-content" style="display:none">
            <div class="case-card">
              <div class="case-header">
                <div class="case-title">Sistema de Ventilación</div>
                <span class="badge badge-status">En Progreso</span>
              </div>
              <div class="case-desc">Análisis de fallos recurrentes en sistemas de ventilación industrial</div>
              <div class="case-meta">
                <span>📊 5 casos</span>
                <span>📅 01/03/2024</span>
              </div>
              <div class="case-actions">
                <button class="btn-action btn-view" onclick="viewStudy(1)">👁️ Ver</button>
                <button class="btn-action btn-update" onclick="editStudy(1)">✏️ Editar</button>
              </div>
            </div>

            <div class="case-card">
              <div class="case-header">
                <div class="case-title">Incidentes de Seguridad</div>
                <span class="badge badge-baja">Completado</span>
              </div>
              <div class="case-desc">Patrones y prevención de incidentes de seguridad</div>
              <div class="case-meta">
                <span>📊 12 casos</span>
                <span>📅 15/02/2024</span>
              </div>
              <div class="case-actions">
                <button class="btn-action btn-view" onclick="viewStudy(2)">👁️ Ver</button>
                <button class="btn-action btn-update" onclick="exportStudy(2)">📥 Exportar</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="screen hidden-right" id="screenDetail">
        <div class="screen-content">
          <div id="detailContent"></div>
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
                <select name="empresa" required>
                  <option value="">Seleccionar</option>
                  <option value="1">Empresa ABC</option>
                  <option value="2">Empresa XYZ</option>
                </select>
              </div>
              <div class="form-group">
                <label>Prioridad</label>
                <select name="prioridad" required>
                  <option value="baja">Baja</option>
                  <option value="media">Media</option>
                  <option value="alta">Alta</option>
                  <option value="critica">Crítica</option>
                </select>
              </div>
              <div class="form-group">
                <label>Reportes Relacionados</label>
                <select name="reportes" multiple class="multi-select">
                  <option value="1">#RPT-2024-001 - Sistema de ventilación</option>
                  <option value="2">#RPT-2024-002 - Incidente de seguridad</option>
                  <option value="3">#RPT-2024-003 - Mantenimiento maquinaria</option>
                </select>
                <p class="hint-text">Ctrl+Click para múltiples</p>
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

  <div class="toast hidden" id="toast"></div>

      <script>
        function showTab(tabName){
      ['active','resolved','studies'].forEach(tab => {
        document.getElementById('tab-' + tab).style.display = tab === tabName ? 'block' : 'none';
        document.getElementById('title-' + tab).style.display = tab === tabName ? 'block' : 'none';
      });
      document.querySelectorAll('.tab-btn').forEach((btn,idx) => {
        btn.classList.toggle('active', ['active','resolved','studies'][idx] === tabName);
      });
    }

    function createCase(){
      showScreen('screenCreateCase');
      document.getElementById('caseForm').reset();
    }

    function viewCase(caseId){
      showToast('Abriendo caso #' + caseId);
    }

    function updateCase(caseId){
      showToast('Actualizando caso #' + caseId);
    }

    function resolveCase(caseId){
      if(confirm('¿Marcar como resuelto?')){
        showToast('✓ Caso #' + caseId + ' resuelto');
      }
    }

    function viewStudy(studyId){
      showToast('Abriendo estudio #' + studyId);
    }

    function editStudy(studyId){
      showToast('Editando estudio #' + studyId);
    }

    function createStudy(caseId){
      showToast('Crear estudio del caso #' + caseId);
    }

    function exportStudy(studyId){
      showToast('Exportando estudio #' + studyId);
    }

    function submitCase(e){
      e.preventDefault();
      showToast('✓ Caso creado exitosamente');
      goBack();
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
        topbarTitle.textContent = 'Analista de Casos';
        topbarSub.textContent = 'Gestión de casos';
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
      const toast = document.getElementById('toast');
      toast.textContent = msg;
      toast.classList.remove('hidden');
      setTimeout(() => toast.classList.add('hidden'), 4200);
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

  requireRole(['analista_casos']);
</script>
</body>
</html>