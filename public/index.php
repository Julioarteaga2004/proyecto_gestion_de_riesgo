<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/bootstrap.php';
require_once CLASSES_DIR . '/Database.php';

$db = Database::getInstance();
$activeOrgs = $db->query('SELECT id, nombre FROM organizaciones WHERE activa = 1 ORDER BY nombre');

$risks = [
  ['label'=>'Químico',     'sub'=>'Líquidos, gases, vapores',      'color'=>'#EA580C','colorBg'=>'#FFF7ED','colorBorder'=>'#FED7AA',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6v6l3 9H6L9 9V3z"/><line x1="6" y1="6" x2="18" y2="6"/></svg>'],
  ['label'=>'Físico',      'sub'=>'Ruido, vibración, temperatura', 'color'=>'#D97706','colorBg'=>'#FFFBEB','colorBorder'=>'#FDE68A',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>'],
  ['label'=>'Biológico',   'sub'=>'Virus, bacterias, hongos',      'color'=>'#16A34A','colorBg'=>'#F0FDF4','colorBorder'=>'#BBF7D0',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>'],
  ['label'=>'Ergonómico',  'sub'=>'Posturas, movimientos',         'color'=>'#7C3AED','colorBg'=>'#F5F3FF','colorBorder'=>'#DDD6FE',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="2"/><path d="M12 7v8"/><path d="M8 10l4 2 4-2"/><path d="M9 21l3-6 3 6"/></svg>'],
  ['label'=>'Psicosocial', 'sub'=>'Estrés, carga mental',          'color'=>'#DB2777','colorBg'=>'#FDF2F8','colorBorder'=>'#FBCFE8',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><line x1="9" y1="10" x2="9" y2="10"/><line x1="12" y1="10" x2="12" y2="10"/><line x1="15" y1="10" x2="15" y2="10"/></svg>'],
  ['label'=>'Mecánico',    'sub'=>'Máquinas, herramientas',        'color'=>'#475569','colorBg'=>'#F8FAFC','colorBorder'=>'#CBD5E1',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2"/></svg>'],
  ['label'=>'Eléctrico',   'sub'=>'Contacto, cortocircuitos',      'color'=>'#CA8A04','colorBg'=>'#FEFCE8','colorBorder'=>'#FEF08A',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>'],
  ['label'=>'Locativo',    'sub'=>'Instalaciones, orden',          'color'=>'#0891B2','colorBg'=>'#ECFEFF','colorBorder'=>'#A5F3FC',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>'],
  ['label'=>'Natural',     'sub'=>'Sismos, inundaciones',          'color'=>'#059669','colorBg'=>'#ECFDF5','colorBorder'=>'#6EE7B7',
   'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l4-8 4 4 4-6 4 10"/><path d="M3 20h18"/></svg>'],
];
?>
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
  <meta name="description" content="Reporta riesgos ocupacionales de forma 100% anónima"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="manifest" href="manifest.json">
  <title>SRARO · Reporte Anónimo</title>
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
    :root{--surface:#FFF;--bg:#F4F7FB;--text:#111827;--muted:#6B7280;--muted2:#9CA3AF;--border:#E5E7EB;--radius-sm:10px;--radius-md:14px;--radius-lg:18px;--shadow-sm:0 2px 8px rgba(0,0,0,.06);--shadow-md:0 10px 22px rgba(0,0,0,.08);--safe-top:env(safe-area-inset-top,0px);--safe-bottom:env(safe-area-inset-bottom,0px)}
    html,body{height:100%;background:var(--bg);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:var(--text);overflow:hidden}
    #app{height:100%;max-width:480px;margin:0 auto;background:var(--surface);display:flex;flex-direction:column;position:relative;overflow:hidden}
    .topbar{display:flex;align-items:center;padding:calc(var(--safe-top) + 12px) 10px 12px;background:#fff;box-shadow:var(--shadow-sm);z-index:4;flex-shrink:0;transition:.25s}
    .topbar-btn{width:40px;height:40px;border:none;background:none;border-radius:999px;display:flex;align-items:center;justify-content:center;color:#374151;cursor:pointer}.topbar-btn:active{background:rgba(0,0,0,.08)}
    .topbar-btn svg{width:22px;height:22px}
    .topbar-center{flex:1;text-align:center;padding:0 6px}.topbar-title{font-size:17px;font-weight:800}.topbar-sub{font-size:12px;color:var(--muted);margin-top:1px}
    .screen-stack{position:relative;flex:1;overflow:hidden}.screen{position:absolute;inset:0;background:var(--bg);overflow-y:auto;-webkit-overflow-scrolling:touch;transition:transform .28s ease,opacity .28s ease}.screen.hidden-left{transform:translateX(-25%);opacity:0;pointer-events:none}.screen.hidden-right{transform:translateX(100%);opacity:0;pointer-events:none}.screen.active{transform:translateX(0);opacity:1}
    .hero-card{margin:16px;background:linear-gradient(135deg,#1E3A5F,#2563EB);color:#fff;border-radius:20px;padding:20px;display:flex;gap:14px;align-items:flex-start;box-shadow:var(--shadow-md)}
    .hero-icon{width:52px;height:52px;border-radius:16px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;flex-shrink:0}.hero-icon svg{width:28px;height:28px;stroke:#fff}
    .hero-title{font-size:17px;font-weight:800;margin-bottom:5px}.hero-sub{font-size:12px;line-height:1.45;opacity:.9}
    .section-title{padding:4px 16px 10px;font-size:12px;font-weight:800;color:var(--muted);letter-spacing:.08em;text-transform:uppercase}
    .risk-banner{padding:18px 16px;color:#fff}.risk-chip{display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(255,255,255,.42);border-radius:999px;padding:6px 12px;font-size:12px;font-weight:800;background:rgba(255,255,255,.16)}.banner-title{font-size:16px;font-weight:800;margin-top:10px}.banner-sub{font-size:12px;opacity:.86;margin-top:3px}
    .risk-grid {
      display: grid; grid-template-columns: repeat(3, 1fr);
      gap: 10px; padding: 0 16px 32px;
    }
    .risk-card {
      background: var(--surface); border-radius: var(--radius-md);
      border: 1.5px solid var(--border);
      display: flex; flex-direction: column; align-items: center; gap: 7px;
      padding: 14px 8px 12px; cursor: pointer;
      box-shadow: var(--shadow-sm);
      transition: transform .12s, box-shadow .12s;
      user-select: none; position: relative; overflow: hidden;
    }
    .risk-card:active { transform: scale(.92); box-shadow: none; }
    .risk-card-bar { position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 12px 12px 0 0; }
    .risk-icon-wrap { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
    .risk-icon-wrap svg { width: 26px; height: 26px; }
    .risk-card-label { font-size: 10.5px; font-weight: 700; color: var(--text); text-align: center; line-height: 1.3; }
    .risk-card-sub   { font-size: 9px; color: var(--text-3); text-align: center; line-height: 1.2; }

    .content-block,.help-list,.privacy-card{margin:0 16px 16px;background:#fff;border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow-sm)}
    .content-block{padding:16px}.content-block h3,.privacy-card h3{font-size:15px;margin-bottom:10px}.content-block p,.content-block li,.privacy-card p,.help-item p{font-size:13px;line-height:1.55;color:#374151}.content-block ul{padding-left:18px}
    .collapsible-header{display:flex;justify-content:space-between;align-items:center;cursor:pointer;user-select:none;padding:12px 16px;border-bottom:none;margin:0;transition:.25s}
    .collapsible-header:active{opacity:.7}
    .collapsible-header h3{margin:0;font-size:14px;font-weight:800;color:#111827}
    .toggle-icon{font-size:16px;transition:transform .25s}
    .toggle-icon.collapsed{transform:rotate(-90deg)}
    .collapsible-content{max-height:500px;overflow:hidden;transition:max-height .3s ease,opacity .3s ease;opacity:1;padding:16px}
    .collapsible-content.collapsed{max-height:0;opacity:0;padding:0}
    .help-list{padding:6px 0}.help-item{padding:14px 16px;border-bottom:1px solid #F0F2F5}.help-item:last-child{border-bottom:none}.help-item h4{font-size:13px;margin-bottom:6px}
    .fab-help{position:absolute;right:16px;bottom:calc(var(--safe-bottom) + 84px);width:54px;height:54px;border:none;border-radius:999px;background:#2563EB;color:#fff;box-shadow:0 12px 24px rgba(37,99,235,.35);display:flex;align-items:center;justify-content:center;z-index:5}.fab-help svg{width:24px;height:24px}
    .fab-help:active{transform:scale(.97)}
    .form-body{padding:16px;display:flex;flex-direction:column;gap:18px}.field-card{background:#fff;border:1px solid var(--border);border-radius:16px;padding:14px;box-shadow:var(--shadow-sm)}.field-label{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;margin-bottom:10px}.field-help{margin-left:auto;background:none;border:none;color:#2563EB;font-size:12px;font-weight:700}
    .capture-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}.capture-btn{border:1.5px solid var(--border);background:#fff;border-radius:14px;padding:14px 10px;display:flex;flex-direction:column;gap:8px;align-items:center;justify-content:center;font-size:11px;font-weight:800;cursor:pointer;min-height:88px}.capture-btn:active{transform:scale(.98)}.capture-btn svg{width:24px;height:24px}
    .hint{font-size:11px;color:var(--muted);line-height:1.45;margin-top:10px}.field-textarea{width:100%;min-height:130px;border:1.5px solid var(--border);border-radius:14px;padding:14px;font-size:14px;line-height:1.6;resize:none;outline:none}.field-textarea:focus{border-color:#2563EB}
    .file-list{display:flex;flex-direction:column;gap:8px;margin-top:12px}.file-item{display:flex;justify-content:space-between;gap:10px;align-items:flex-start;padding:10px 12px;border-radius:12px;background:#F8FAFC;border:1px solid #E2E8F0}.file-meta{font-size:12px;line-height:1.4}.file-meta small{display:block;color:var(--muted)}.file-remove{border:none;background:none;color:#DC2626;font-size:12px;font-weight:800;cursor:pointer}
    .recorder-box{display:none;margin-top:12px;padding:12px;border-radius:12px;background:#F8FAFC;border:1px solid #E2E8F0}.recorder-box.show{display:block}.rec-row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.mini-btn{border:none;border-radius:10px;padding:10px 12px;font-size:12px;font-weight:800;cursor:pointer}.mini-primary{background:#DC2626;color:#fff}.mini-secondary{background:#E5E7EB;color:#111827}.rec-status{font-size:12px;color:#374151}
    .bottom-bar{background:#fff;border-top:1px solid var(--border);padding:12px 16px calc(var(--safe-bottom) + 12px);flex-shrink:0;display:none}.btn-primary{width:100%;border:none;color:#fff;border-radius:16px;padding:16px;font-size:15px;font-weight:800;cursor:pointer}.btn-primary:disabled{opacity:.55}.anon-note{text-align:center;font-size:11px;color:var(--muted2);margin-top:8px}
    .bottom-nav{display:flex;background:#fff;border-top:1px solid var(--border);padding-bottom:var(--safe-bottom);flex-shrink:0}.nav-item{flex:1;border:none;background:none;padding:10px 4px 8px;display:flex;flex-direction:column;align-items:center;gap:4px;font-size:10px;font-weight:700;color:var(--muted2);cursor:pointer}.nav-item svg{width:22px;height:22px}.nav-item.active{color:#2563EB}
    #installBanner{display:none;align-items:center;gap:12px;background:#1F2937;color:#fff;padding:12px 16px;font-size:13px}#installBanner.show{display:flex}.install-btn{border:none;background:#2563EB;color:#fff;padding:8px 14px;border-radius:10px;font-weight:800;cursor:pointer}.install-dismiss{border:none;background:none;color:#fff;font-size:20px;opacity:.6;cursor:pointer}
    .toast{position:fixed;left:50%;bottom:calc(var(--safe-bottom) + 88px);transform:translateX(-50%) translateY(18px);background:#111827;color:#fff;padding:14px 18px;border-radius:14px;max-width:calc(100% - 32px);font-size:13px;text-align:center;opacity:0;pointer-events:none;transition:.25s;z-index:8}.toast.show{opacity:1;transform:translateX(-50%) translateY(0)}.toast.success{background:#065F46}.toast.error{background:#7F1D1D}.toast-code{display:block;font-size:22px;letter-spacing:.14em;font-weight:900;margin-top:4px}
    .spinner{width:18px;height:18px;border:2.5px solid rgba(255,255,255,.35);border-top-color:#fff;border-radius:999px;display:inline-block;vertical-align:middle;animation:spin .7s linear infinite}@keyframes spin{to{transform:rotate(360deg)}}
    .bottom-nav {display: none;}
    @media (min-width:460px){.risk-grid{grid-template-columns:repeat(3,1fr)}.capture-grid{grid-template-columns:repeat(3,1fr)}}
  </style>
</head>
<body>
<div id="app">
  <div id="installBanner">
    <span style="font-size:24px">📲</span>
    <div style="flex:1"><strong style="display:block">Instalar app</strong>Accede rápido desde tu pantalla de inicio</div>
    <button class="install-btn" id="installBtn">Instalar</button>
    <button class="install-dismiss" id="dismissBanner">✕</button>
  </div>

  <div class="topbar" id="topbar">
    <button class="topbar-btn" id="backBtn" style="visibility:hidden" onclick="goHome()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
    </button>
    <div class="topbar-center">
      <div class="topbar-title" id="topbarTitle">SRARO</div>
      <div class="topbar-sub" id="topbarSub">Reporte anónimo y ayuda pública</div>
    </div>
    <button class="topbar-btn" onclick="openHelp()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 1 1 5.8 1c0 2-3 2-3 4"/><line x1="12" y1="17" x2="12" y2="17"/></svg>
    </button>
    <div class="flex gap-2">
      <a href="login.php" class="text-decoration-none">
        <i class="bi bi-person"></i>Login
      </a>
    </div>
  </div>

  <div class="screen-stack">
    <section class="screen active" id="screenHome">
      <div class="hero-card">
        <div class="hero-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div>
          <div class="hero-title">Reporte 100% anónimo</div>
          <div class="hero-sub">Selecciona el tipo de riesgo que deseas reportar. Tu identidad está protegida.</div>
        </div>
      </div>
      <div class="section-title">Categorías de riesgo</div>
      <div class="risk-grid" id="riskGrid"></div>

      <div class="section-title">Información y prevención</div>
      <div class="content-block">
        <h3>Medidas técnicas</h3>
        <ul>
          <li>Usa equipo de protección personal cuando aplique.</li>
          <li>Reporta instalaciones dañadas, cableado expuesto o maquinaria insegura.</li>
          <li>Mantén libres las rutas de evacuación y salidas de emergencia.</li>
        </ul>
      </div>
      <div class="content-block">
        <h3>Medidas médicas y psicológicas</h3>
        <ul>
          <li>Busca atención si existe exposición a químicos, humo o ruido excesivo.</li>
          <li>Reporta señales de fatiga extrema, estrés, acoso o sobrecarga laboral.</li>
          <li>Describe síntomas, frecuencia del riesgo y área afectada.</li>
        </ul>
      </div>
      <div class="privacy-card">
        <div style="padding:16px">
          <h3>Privacidad y anonimato</h3>
          <p>No se solicita nombre, correo ni identificación personal. El sistema puede registrar metadatos técnicos mínimos del entorno para gestión interna, sin mostrarlos en el componente público.</p>
        </div>
      </div>
    </section>

    <section class="screen hidden-right" id="screenReport">
      
      <div class="form-body">
        <div class="field-card">
          <div class="field-label">Evidencias * <button type="button" class="field-help" onclick="showFieldHelp('evidencia')">Ayuda</button></div>
          <div class="capture-grid">
            <button type="button" class="capture-btn" id="btnPhoto" onclick="document.getElementById('inputPhoto').click()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
              Tomar foto
            </button>
            <button type="button" class="capture-btn" id="btnVideo" onclick="document.getElementById('inputVideo').click()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
              Grabar video
            </button>
            <button type="button" class="capture-btn" id="btnAudio" onclick="toggleRecorder()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
              Grabar audio
            </button>
            <button type="button" class="capture-btn" id="btnAttach" onclick="document.getElementById('inputFiles').click()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.2-9.19a4 4 0 0 1 5.65 5.66l-9.2 9.19a2 2 0 0 1-2.82-2.83l8.48-8.48"/></svg>
              Adjuntar archivo
            </button>
          </div>
          <input type="file" id="inputPhoto" accept="image/*" capture="environment" hidden>
          <input type="file" id="inputVideo" accept="video/*" capture="environment" hidden>
          <input type="file" id="inputFiles" accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt" multiple hidden>
          <div class="recorder-box" id="recorderBox">
            <div class="rec-row">
              <button type="button" class="mini-btn mini-primary" id="recordBtn" onclick="startRecording()">Iniciar grabación</button>
              <button type="button" class="mini-btn mini-secondary" id="stopBtn" onclick="stopRecording()" disabled>Detener</button>
              <span class="rec-status" id="recStatus">Listo para grabar audio.</span>
            </div>
          </div>
          <div class="hint">Debes incluir al menos una evidencia. Puedes tomar foto o video desde el dispositivo, grabar audio desde el navegador o adjuntar archivos existentes.</div>
          <div class="file-list" id="fileList"></div>
        </div>

        <div class="field-card">
          <div class="collapsible-header" onclick="toggleDescription()">
            <div class="field-label">Descripción del riesgo<button type="button" class="field-help" onclick="event.stopPropagation(); showFieldHelp('descripcion')">Ayuda</button></div>
            <span class="toggle-icon collapsed" id="icon-desc">▼</span>
          </div>
          <div class="collapsible-content collapsed" id="content-desc">
            <textarea class="field-textarea" id="descField" placeholder="Describe qué ocurre, dónde sucede, con qué frecuencia y a quién puede afectar."></textarea>
            <div class="hint">Incluye equipo involucrado y cualquier condición insegura observable.</div>
          </div>
        </div>
      </div>
    </section>

    <section class="screen hidden-right" id="screenHelp">
      <div class="section-title" style="padding-top:16px">Ayuda del componente público</div>
      <div class="help-list">
        <div class="help-item"><h4>Cómo navegar</h4><p>Usa la barra inferior para ir a Inicio o Ayuda. Al seleccionar una categoría de riesgo se abre el formulario del reporte.</p></div>
        <div class="help-item"><h4>Cómo completar el formulario</h4><p>Agrega al menos una evidencia y una descripción clara. Puedes tomar fotos, grabar video, grabar audio o adjuntar documentos.</p></div>
        <div class="help-item"><h4>Qué evidencias se recomiendan</h4><p>Imágenes del área afectada, videos del incidente o condición insegura, audios con explicación breve y documentos de respaldo si existen.</p></div>
        <div class="help-item"><h4>Anonimato</h4><p>El formulario no solicita datos personales.</p></div>
      </div>
      <div class="content-block">
        <h3>Guía rápida</h3>
        <p>1) Selecciona la categoría. 2) Adjunta o captura evidencias. 3) Escribe la descripción. 4) Envía y recibe mensaje de exito.</p>
      </div>
    </section>
  </div>

  <button class="fab-help" onclick="openHelp()" aria-label="Abrir ayuda">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 1 1 5.8 1c0 2-3 2-3 4"/><line x1="12" y1="17" x2="12" y2="17"/></svg>
  </button>

  <div class="bottom-bar" id="bottomBar">
    <button class="btn-primary" id="submitBtn" onclick="submitReport()"><span id="submitText">Enviar reporte</span></button>
    <div class="anon-note">🔒 No se solicitan datos personales y el reporte se envía de forma anónima.</div>
  </div>

  <nav class="bottom-nav" id="bottomNav">
    <button class="nav-item active" id="navHome" onclick="goHome()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Inicio
    </button>
    <button class="nav-item" id="navHelp" onclick="openHelp()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 1 1 5.8 1c0 2-3 2-3 4"/><line x1="12" y1="17" x2="12" y2="17"/></svg>Ayuda
    </button>
  </nav>
</div>
<div class="toast" id="toast"></div>
<script>
const RISKS = <?= json_encode($risks, JSON_UNESCAPED_UNICODE) ?>;
const ORGANIZATIONS = <?= json_encode($activeOrgs, JSON_UNESCAPED_UNICODE) ?>;
const DEFAULT_ORG_ID = ORGANIZATIONS.length > 0 ? String(ORGANIZATIONS[0].id) : null;
let selectedRisk = null;
let selectedFiles = [];
let mediaRecorder = null;
let recordedChunks = [];
let recordStream = null;
let deferredPrompt = null;
let locationMetadata = {
  latitude: null,
  longitude: null,
  precision: null,
  source: '',
  exifData: null,
};

function resolveOrgIdFromUrl() {
  const segments = window.location.pathname.split('/').filter(Boolean);
  let id = segments.find(s => /^\d+$/.test(s));
  if (!id) {
    const params = new URLSearchParams(window.location.search);
    id = params.get('empresa') || params.get('orgId') || params.get('org');
  }
  return id && /^\d+$/.test(id) ? id : null;
}

function updateGeoStatus(message) {
  const element = document.getElementById('geoStatus');
  if (element) {
    element.textContent = message;
  }
}

function setLocationMetadata(source, coords, exif = null) {
  if (coords && typeof coords.latitude === 'number' && typeof coords.longitude === 'number') {
    locationMetadata.latitude = coords.latitude;
    locationMetadata.longitude = coords.longitude;
    locationMetadata.precision = coords.precision ?? locationMetadata.precision;
    locationMetadata.source = source;
    if (exif) {
      locationMetadata.exifData = exif;
    }
    updateGeoStatus(`Ubicación capturada (${source}): ${coords.latitude.toFixed(6)}, ${coords.longitude.toFixed(6)}`);
  }
}

async function requestGeolocation() {
  if (!navigator.geolocation) {
    updateGeoStatus('Tu navegador no permite geolocalización.');
    return;
  }

  updateGeoStatus('Solicitando ubicación desde el navegador...');
  navigator.geolocation.getCurrentPosition(
    (position) => {
      setLocationMetadata('gps_navegador', {
        latitude: position.coords.latitude,
        longitude: position.coords.longitude,
        precision: position.coords.accuracy || null,
      });
    },
    (error) => {
      updateGeoStatus('No fue posible obtener la ubicación: ' + error.message);
    },
    { enableHighAccuracy: true, timeout: 12000, maximumAge: 300000 }
  );
}

function dmsToDecimal(parts, ref) {
  if (!Array.isArray(parts) || parts.length !== 3) return null;
  const [deg, min, sec] = parts.map((r) => r[0] / r[1]);
  let value = deg + min / 60 + sec / 3600;
  if (ref === 'S' || ref === 'W') value *= -1;
  return value;
}

async function parseExifGpsFromImage(file) {
  if (!file.type.includes('jpeg') && !/\.jpe?g$/i.test(file.name)) {
    return null;
  }

  const buffer = await file.arrayBuffer();
  const view = new DataView(buffer);
  if (view.getUint16(0) !== 0xFFD8) return null;

  let offset = 2;
  while (offset < view.byteLength) {
    const marker = view.getUint16(offset);
    offset += 2;
    const length = view.getUint16(offset);
    if (marker === 0xFFE1) {
      const exifHeader = String.fromCharCode(
        view.getUint8(offset + 2),
        view.getUint8(offset + 3),
        view.getUint8(offset + 4),
        view.getUint8(offset + 5),
        view.getUint8(offset + 6),
        view.getUint8(offset + 7)
      );
      if (exifHeader !== 'Exif\0\0') break;

      const tiffOffset = offset + 8;
      const littleEndian = view.getUint16(tiffOffset) === 0x4949;
      const readUint16 = (pos) => view.getUint16(pos, littleEndian);
      const readUint32 = (pos) => view.getUint32(pos, littleEndian);
      const tagCount = readUint16(tiffOffset + 8);
      let gpsOffset = null;

      for (let i = 0; i < tagCount; i++) {
        const entryOffset = tiffOffset + 10 + i * 12;
        const tag = readUint16(entryOffset);
        const type = readUint16(entryOffset + 2);
        const count = readUint32(entryOffset + 4);
        const valueOffset = readUint32(entryOffset + 8);

        if (tag === 0x8825) {
          gpsOffset = tiffOffset + valueOffset;
          break;
        }
      }

      if (!gpsOffset) return null;
      const gpsCount = readUint16(gpsOffset);
      const gpsData = {};
      for (let i = 0; i < gpsCount; i++) {
        const entryOffset = gpsOffset + 2 + i * 12;
        const tag = readUint16(entryOffset);
        const type = readUint16(entryOffset + 2);
        const count = readUint32(entryOffset + 4);
        const valueOffset = readUint32(entryOffset + 8);
        const valuePos = tiffOffset + valueOffset;

        if (type === 5 && count === 3) {
          const parts = [];
          for (let j = 0; j < 3; j++) {
            const num = readUint32(valuePos + j * 8);
            const den = readUint32(valuePos + j * 8 + 4);
            parts.push([num, den]);
          }
          gpsData[tag] = parts;
        } else if (type === 2) {
          let str = '';
          for (let j = 0; j < count - 1; j++) {
            str += String.fromCharCode(view.getUint8(valuePos + j));
          }
          gpsData[tag] = str;
        }
      }

      if (gpsData[1] && gpsData[2] && gpsData[3] && gpsData[4]) {
        const lat = dmsToDecimal(gpsData[2], gpsData[1]);
        const lng = dmsToDecimal(gpsData[4], gpsData[3]);
        if (lat !== null && lng !== null) {
          return {
            latitude: lat,
            longitude: lng,
            precision: null,
            exif: {
              gpsLatitudeRef: gpsData[1],
              gpsLatitude: gpsData[2],
              gpsLongitudeRef: gpsData[3],
              gpsLongitude: gpsData[4],
            },
          };
        }
      }
      return null;
    }
    offset += length;
  }

  return null;
}

async function extractExifLocationFromImage(file) {
  try {
    const exif = await parseExifGpsFromImage(file);
    if (exif && !locationMetadata.source) {
      setLocationMetadata('exif', exif, exif.exif);
    }
    return exif;
  } catch (err) {
    console.warn('EXIF parse failed', err);
    return null;
  }
}

function getAppBasePath(orgId) {
  const segments = window.location.pathname.split('/').filter(Boolean);
  const cleanSegments = segments.filter(seg => seg !== 'index.php');
  if (orgId) {
    const idx = cleanSegments.indexOf(orgId);
    if (idx !== -1) {
      cleanSegments.splice(idx, 1);
    }
  }
  const base = '/' + cleanSegments.join('/');
  return base === '/' ? '' : base;
}

function buildApiUrl(orgId) {
  const basePath = getAppBasePath(orgId);
  return `${basePath}/api/submit_report.php?empresa=${encodeURIComponent(orgId)}`;
}

function renderGrid() {
  const grid = document.getElementById('riskGrid');
  RISKS.forEach(r => {
    const card = document.createElement('div');
    card.className = 'risk-card';
    card.style.borderColor = r.colorBorder;

    const bar = document.createElement('div');
    bar.className = 'risk-card-bar';
    bar.style.background = r.color;

    const iconWrap = document.createElement('div');
    iconWrap.className = 'risk-icon-wrap';
    iconWrap.style.background = r.colorBg;
    iconWrap.innerHTML = r.icon.replace(/stroke="currentColor"/g, `stroke="${r.color}"`);

    const lbl = document.createElement('div');
    lbl.className = 'risk-card-label';
    lbl.textContent = r.label;

    const sub = document.createElement('div');
    sub.className = 'risk-card-sub';
    sub.textContent = r.sub;

    card.append(bar, iconWrap, lbl, sub);
    card.addEventListener('click', ()=>openReport(r));
    grid.appendChild(card);
  });
}

function setNav(active){
  document.querySelectorAll('.nav-item').forEach(el=>el.classList.remove('active'));
  if(active==='home') document.getElementById('navHome').classList.add('active');
  if(active==='help') document.getElementById('navHelp').classList.add('active');
}

function updateTopbar(title, sub, bg='#fff', light=false){
  const top = document.getElementById('topbar');
  top.style.background = bg;
  document.getElementById('topbarTitle').textContent = title;
  document.getElementById('topbarSub').textContent = sub;
  document.getElementById('backBtn').style.visibility = title === 'SRARO' ? 'hidden' : 'visible';
  ['topbarTitle','topbarSub','backBtn'].forEach(id=>document.getElementById(id).style.color = light ? '#fff' : (id==='topbarSub' ? '#6B7280' : '#111827'));
}

function showScreen(id){
  ['screenHome','screenReport','screenHelp'].forEach(screenId => {
    const el = document.getElementById(screenId);
    el.className = 'screen ' + (screenId===id ? 'active' : 'hidden-right');
  });
}

function goHome(){
  showScreen('screenHome');
  updateTopbar('SRARO','Reporte anónimo y ayuda pública');
  document.getElementById('bottomBar').style.display = 'none';
  //document.getElementById('bottomNav').style.display = 'flex';
  setNav('home');
}

function openHelp(){
  showScreen('screenHelp');
  updateTopbar('Ayuda pública','Cómo usar el sistema');
  document.getElementById('bottomBar').style.display = 'none';
  //document.getElementById('bottomNav').style.display = 'flex';
  setNav('help');
}

function openReport(risk){
  selectedRisk = risk;
  showScreen('screenReport');
  updateTopbar('Nuevo reporte', "Tipo de riesgo: "+risk.label, risk.color, true);
  document.getElementById('bottomBar').style.display = 'block';
  document.getElementById('bottomNav').style.display = 'none';
  const submitBtn = document.getElementById('submitBtn');
  submitBtn.style.background = risk.color;
  ['btnPhoto','btnVideo','btnAudio','btnAttach'].forEach(id=>{ const b=document.getElementById(id); b.style.borderColor = risk.colorBorder; });

  if (!locationMetadata.source) {
    requestGeolocation();
  }
}

function showToast(html, type=''){ 
  const t = document.getElementById('toast');
  t.innerHTML = html;
  t.className = 'toast show ' + type;
  setTimeout(()=>t.className='toast', 4200);
}

function formatBytes(bytes){
  if(bytes < 1024) return bytes + ' B';
  if(bytes < 1024*1024) return (bytes/1024).toFixed(1) + ' KB';
  return (bytes/(1024*1024)).toFixed(2) + ' MB';
}

function fileTypeLabel(file){
  if(file.type.startsWith('image/')) return 'Foto';
  if(file.type.startsWith('video/')) return 'Video';
  if(file.type.startsWith('audio/')) return 'Audio';
  return 'Archivo';
}

function validateFile(file){
  const allowed = [
    'image/jpeg','image/png','image/webp','video/mp4','video/webm','video/quicktime',
    'audio/mpeg','audio/mp3','audio/wav','audio/webm','audio/ogg','application/pdf',
    'application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'application/vnd.ms-powerpoint','application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'text/plain'
  ];
  const maxBytes = 50 * 1024 * 1024;
  if(file.size > maxBytes){ showToast('❌ El archivo ' + file.name + ' supera 50 MB.', 'error'); return false; }
  if(file.type && allowed.includes(file.type)) return true;
  const ext = file.name.toLowerCase().split('.').pop();
  if(['jpg','jpeg','png','webp','mp4','webm','mov','mp3','wav','ogg','pdf','doc','docx','xls','xlsx','ppt','pptx','txt'].includes(ext)) return true;
  showToast('❌ Tipo de archivo no permitido: ' + file.name, 'error');
  return false;
}

async function addFiles(files){
  for (const file of files) {
    if(!validateFile(file)) continue;
    if(selectedFiles.length >= 5){ showToast('❌ Solo se permiten hasta 5 evidencias por reporte.', 'error'); break; }
    const duplicate = selectedFiles.some(f => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified);
    if (duplicate) continue;
    selectedFiles.push(file);

    if (!locationMetadata.source && file.type.startsWith('image/')) {
      await extractExifLocationFromImage(file);
    }
  }
  renderFileList();
}

function renderFileList(){
  const list = document.getElementById('fileList');
  list.innerHTML = '';
  selectedFiles.forEach((file, idx) => {
    const div = document.createElement('div');
    div.className = 'file-item';
    div.innerHTML = `<div class="file-meta"><strong>${file.name}</strong><small>${fileTypeLabel(file)} · ${formatBytes(file.size)}</small></div><button type="button" class="file-remove" onclick="removeFile(${idx})">Quitar</button>`;
    list.appendChild(div);
  });
}

function removeFile(index){ selectedFiles.splice(index,1); renderFileList(); }

function showFieldHelp(field){
  if(field === 'evidencia') showToast('ℹ️ Debes adjuntar al menos una evidencia. Puedes tomar foto, grabar video, grabar audio o adjuntar archivos existentes.');
  if(field === 'descripcion') showToast('ℹ️ Explica qué ocurre, dónde sucede, qué tan frecuente es y cuál podría ser el impacto del riesgo.');
  if(field === 'ubicacion') showToast('ℹ️ Agrega una ubicación breve si conoces el área. También puedes usar la geolocalización del navegador para una referencia aproximada.');
}

document.getElementById('inputPhoto').addEventListener('change', (e)=> addFiles(e.target.files));
document.getElementById('inputVideo').addEventListener('change', (e)=> addFiles(e.target.files));
document.getElementById('inputFiles').addEventListener('change', (e)=> addFiles(e.target.files));

function toggleRecorder(){
  document.getElementById('recorderBox').classList.toggle('show');
}

async function startRecording(){
  try{
    if(!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia){
      showToast('❌ Tu navegador no permite grabación directa de audio.', 'error');
      return;
    }
    recordStream = await navigator.mediaDevices.getUserMedia({audio:true});
    recordedChunks = [];
    const mimeType = MediaRecorder.isTypeSupported('audio/webm') ? 'audio/webm' : '';
    mediaRecorder = new MediaRecorder(recordStream, mimeType ? {mimeType} : undefined);
    mediaRecorder.ondataavailable = (e)=> { if(e.data.size > 0) recordedChunks.push(e.data); };
    mediaRecorder.onstop = ()=> {
      const ext = mimeType.includes('webm') ? 'webm' : 'ogg';
      const blob = new Blob(recordedChunks, {type: mimeType || 'audio/ogg'});
      const file = new File([blob], `audio_${Date.now()}.${ext}`, {type: blob.type, lastModified: Date.now()});
      addFiles([file]);
      if(recordStream){ recordStream.getTracks().forEach(t=>t.stop()); recordStream = null; }
      document.getElementById('recStatus').textContent = 'Audio agregado correctamente.';
    };
    mediaRecorder.start();
    document.getElementById('recordBtn').disabled = true;
    document.getElementById('stopBtn').disabled = false;
    document.getElementById('recStatus').textContent = 'Grabando audio...';
  } catch(err){
    console.error(err);
    showToast('❌ No fue posible acceder al micrófono.', 'error');
  }
}

function stopRecording(){
  if(mediaRecorder && mediaRecorder.state !== 'inactive') mediaRecorder.stop();
  document.getElementById('recordBtn').disabled = false;
  document.getElementById('stopBtn').disabled = true;
  document.getElementById('recStatus').textContent = 'Procesando audio...';
}

function toggleDescription(){
  const content = document.getElementById('content-desc');
  const icon = document.getElementById('icon-desc');
  content.classList.toggle('collapsed');
  icon.classList.toggle('collapsed');
}

async function submitReport() {
  const description = document.getElementById('descField').value.trim();
  if (!selectedRisk) { showToast('❌ Selecciona una categoría de riesgo.', 'error'); return; }
  if (selectedFiles.length === 0) { showToast('❌ Debes adjuntar al menos una evidencia.', 'error'); return; }

  // ── Leer orgId desde el segmento de ruta, query param o valor por defecto ────────
  // sraro.duckdns.org/1                → pathname = '/1' → orgId = '1'
  // sraro.duckdns.org/?empresa=1       → empresa=1      → orgId = '1'
  // si solo hay una organización activa, se usa automáticamente
  let orgId = resolveOrgIdFromUrl() || DEFAULT_ORG_ID;

  if (!orgId || !/^\d+$/.test(orgId)) {
    showToast('❌ No se pudo identificar la organización. Configura ?empresa=ID en la URL o activa una organización en la base de datos.', 'error');
    return;
  }
  // ──────────────────────────────────────────────────────────────

  const btn = document.getElementById('submitBtn');
  const txt = document.getElementById('submitText');
  btn.disabled = true;
  txt.innerHTML = '<span class="spinner"></span> Enviando...';

  const fd = new FormData();
  fd.append('descripcion', description);
  fd.append('tipo_riesgo', selectedRisk.label);
  fd.append('ubicacion_descripcion', '');
  fd.append('latitud', locationMetadata.latitude ?? '');
  fd.append('longitud', locationMetadata.longitude ?? '');
  fd.append('precision_metros', locationMetadata.precision ?? '');
  fd.append('fuente_ubicacion', locationMetadata.source || 'ip');
  if (locationMetadata.exifData) {
    fd.append('datos_exif', JSON.stringify(locationMetadata.exifData));
  }
  selectedFiles.forEach(file => fd.append('evidencias[]', file, file.name));

  try {
    const apiUrl = buildApiUrl(orgId);
    const res  = await fetch(apiUrl, { method: 'POST', body: fd });
    const data = await res.json();

    if (res.ok && data.success) {
      showToast('✅ Reporte enviado<span class="toast-code"></span>', 'success');
      document.getElementById('descField').value = '';
      selectedFiles = [];
      renderFileList();
      document.getElementById('inputPhoto').value = '';
      document.getElementById('inputVideo').value = '';
      document.getElementById('inputFiles').value = '';
      setTimeout(goHome, 2200);
    } else {
      showToast('❌ ' + (data.error || 'No fue posible enviar el reporte.'), 'error');
    }

  } catch (err) {
    console.error(err);
    showToast('❌ Error de red. Verifica tu conexión e inténtalo de nuevo.', 'error');
  } finally {
    btn.disabled = false;
    txt.textContent = 'Enviar reporte';
  }
}

if('serviceWorker' in navigator){
  window.addEventListener('load', ()=> navigator.serviceWorker.register('sw.js').catch(console.warn));
}
window.addEventListener('beforeinstallprompt', (e)=>{
  e.preventDefault();
  deferredPrompt = e;
  document.getElementById('installBanner').classList.add('show');
});
document.getElementById('installBtn').addEventListener('click', async ()=>{
  if(!deferredPrompt) return;
  deferredPrompt.prompt();
  await deferredPrompt.userChoice;
  deferredPrompt = null;
  document.getElementById('installBanner').classList.remove('show');
});
document.getElementById('dismissBanner').addEventListener('click', ()=>document.getElementById('installBanner').classList.remove('show'));
window.addEventListener('appinstalled', ()=>showToast('✅ La aplicación se instaló correctamente.', 'success'));

renderGrid();
</script>
</body>
</html>
