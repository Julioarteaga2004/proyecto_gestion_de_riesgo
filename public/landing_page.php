<!DOCTYPE html>
<html lang= es>
<head>
  <meta charset=UTF-8 />
  <meta name=viewport content=width=device-width initial-scale=1 viewport-fit=cover />
  <meta name=theme-color content=#4F46E5 />
  <title>SRARO · Landing</title>
  <style>
    *,*::before,*::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #F8FAFC;
      --surface: #FFFFFF;
      --text: #0F172A;
      --muted: #64748B;
      --accent: #F97316;
      --accent-2: #FB923C;
      --border: #E5E7EB;
      --radius: 16px;
      --shadow: 0 12px 26px rgba(15, 23, 42, .12);
      --safe-top: env(safe-area-inset-top, 0);
      --safe-bottom: env(safe-area-inset-bottom, 0);
    }
    html, body {
      height: 100%;
      font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
    }
    .container {
      max-width: 480px;
      margin: 0 auto;
      min-height: 100%;
      display: flex;
      flex-direction: column;
      padding-top: calc(var(--safe-top) + 16px);
      padding-bottom: calc(var(--safe-bottom) + 16px);
    }
    .hero {
      margin: 0 16px 16px;
      padding: 18px;
      border-radius: 20px;
      background: linear-gradient(145deg, #F97316, #FB923C);
      border: 1px solid #FBBF24;
      box-shadow: 0 8px 20px rgba(249, 115, 22, .25);
      color: #fff;
    }
    .hero-title {
      font-size: 22px;
      font-weight: 900;
      color: #fff;
      margin-bottom: 8px;
    }
    .hero-sub {
      font-size: 14px;
      color: #475569;
      margin-bottom: 14px;
      line-height: 1.5;
    }
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 10px;
      font-size: 12px;
      font-weight: 700;
      border-radius: 999px;
      background: #E0E7FF;
      color: #3730A3;
      margin-bottom: 12px;
    }
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 16px;
      margin: 0 16px 16px;
      box-shadow: var(--shadow);
    }
    .section-title {
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #64748B;
      margin-bottom: 10px;
    }
    .section-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 12px;
    }
    .section-item-icon {
      width: 32px;
      height: 32px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #EEF2FF;
      color: #1D4ED8;
      font-size: 18px;
    }
    .section-item-body { flex: 1; }
    .section-item-title {
      font-size: 15px;
      font-weight: 800;
      margin-bottom: 3px;
      color: #1E293B;
    }
    .section-item-text {
      font-size: 13px;
      color: #64748B;
      line-height: 1.5;
    }
    .btn-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: 8px;
    }
    .btn {
      border: none;
      border-radius: 12px;
      padding: 14px;
      font-size: 14px;
      font-weight: 800;
      cursor: pointer;
      min-height: 46px;
      transition: .15s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .btn-primary {
      background: linear-gradient(135deg, #F97316, #FB923C);
      color: #fff;
    }
    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 18px rgba(251, 146, 60, .45);
    }
    .btn-secondary {
      background: #FFFFFF;
      color: #334155;
      border: 1px solid #CBD5E1;
    }
    .btn-secondary:hover {
      background: #F8FAFC;
    }
    .section {
      opacity: 0;
      transform: translateY(16px);
      transition: opacity .45s ease, transform .45s ease;
    }
    .section.visible {
      opacity: 1;
      transform: translateY(0);
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
      margin-top: 8px;
    }
    .stat-box {
      background: #FEF3C7;
      border: 1px solid #FCD34D;
      border-radius: 12px;
      padding: 10px;
      text-align: center;
    }
    .stat-value {
      font-size: 20px;
      font-weight: 900;
      color: #B45309;
    }
    .stat-label {
      font-size: 12px;
      color: #92400E;
      margin-top: 4px;
    }
    .faq-item {
      margin-bottom: 10px;
      padding: 10px;
      border: 1px solid #E5E7EB;
      border-radius: 12px;
      background: #FFFFFF;
    }
    .faq-item-title {
      font-weight: 700;
      color: #334155;
      margin-bottom: 4px;
    }
    .faq-item-text { color: #64748B; font-size: 13px; line-height: 1.45; }
    .collapsible-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
      width: 100%;
      padding: 10px 0;
      font-weight: 800;
      color: #1E293B;
      font-size: 14px;
      border-bottom: 1px solid #E5E7EB;
      margin-bottom: 8px;
    }
    .chevron { transition: transform .25s ease; }
    .open .chevron { transform: rotate(180deg); }
    .collapsible-content { display: none; max-height: 0; overflow: hidden; transition: max-height .35s ease; }
    .collapsible-content.expanded { display: block; max-height: 1000px; }
    .action-bar {
      position: fixed;
      left: 0;
      right: 0;
      bottom: 0;
      width: 100%;
      max-width: 480px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      padding: max(env(safe-area-inset-bottom, 12px), 12px) 14px 14px;
      background: linear-gradient(0deg, rgba(248,250,252,0.96), rgba(248,250,252,0.9));
      border-top: 1px solid #E2E8F0;
      z-index: 20;
      box-shadow: 0 -2px 12px rgba(15, 23, 42, 0.12);
    }
    .action-bar .btn {
      width: 100%;
      margin: 0;
      min-height: 48px;
    }
    .container { padding-bottom: calc(var(--safe-bottom) + 90px); }
    .footer {
      font-size: 12px;
      color: #94A3B8;
      text-align: center;
      margin: 8px 16px 80px;
      line-height: 1.4;
    }

    @keyframes fadeUp {
      from {opacity:0;transform:translateY(20px);}
      to {opacity:1;transform:translateY(0);}
    }
  </style>
</head>
<body>
  <div class=container>
    <div class=hero>
     
      <div class=hero-title>Seguridad laboral ágil y transparente</div>
      <div class=hero-sub>En SRARO centralizamos reportes de riesgos, validaciones y acciones correctivas en un solo panel mobile-first inspirado en la experiencia de productividad más fluida.</div>
    </div>

    <div class=card>
      <div class=section-title>¿Por qué usar SRARO?</div>
      <div class=section-item>
        <div class=section-item-icon>🎯</div>
        <div class=section-item-body>
          <div class=section-item-title>Reportes rápidos</div>
          <div class=section-item-text>Registra un incidente en segundos con un flujo claro y anónimo, sin formularios extensos.</div>
        </div>
      </div>
      <div class=section-item>
        <div class=section-item-icon>📈</div>
        <div class=section-item-body>
          <div class=section-item-title>Indicadores visuales</div>
          <div class=section-item-text>Monitorea pendientes, validados y prioridad crítica con datos en tiempo real.</div>
        </div>
      </div>
      <div class=section-item>
        <div class=section-item-icon>🔐</div>
        <div class=section-item-body>
          <div class=section-item-title>Acceso seguro</div>
          <div class=section-item-text>Entradas administradas por código de verificación y roles separados para validadores y analistas.</div>
        </div>
      </div>
    </div>

    <div class="card section" id="how-it-works">
      <div class="collapsible-header" onclick="toggleSection('how-it-works')">
        <span>Cómo funciona</span>
        <span class="chevron">▾</span>
      </div>
      <div class="collapsible-content" id="content-how-it-works">
        <div class=section-item>
          <div class=section-item-icon>1️⃣</div>
          <div class=section-item-body>
            <div class=section-item-title>Reporte inmediato</div>
            <div class=section-item-text>Selecciona tipo de riesgo, ubicación, grado de severidad y adjunta evidencia en un par de taps.</div>
          </div>
        </div>
        <div class=section-item>
          <div class=section-item-icon>2️⃣</div>
          <div class=section-item-body>
            <div class=section-item-title>Validación colaborativa</div>
            <div class=section-item-text>Validadores analizan el reporte y definen acciones correctivas con mensajes rápidos.</div>
          </div>
        </div>
        <div class=section-item>
          <div class=section-item-icon>3️⃣</div>
          <div class=section-item-body>
            <div class=section-item-title>Seguimiento automático</div>
            <div class=section-item-text>Todo el historial se guarda y se visualiza en gráficos para medición de resultados.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card section" id="key-stats">
      <div class="collapsible-header" onclick="toggleSection('key-stats')">
        <span>Resultados típicos</span>
        <span class="chevron">▾</span>
      </div>
      <div class="collapsible-content" id="content-key-stats">
        <div class=stats-grid>
          <div class=stat-box>
            <div class=stat-value>+75%</div>
            <div class=stat-label>Reducción de incidentes</div>
          </div>
          <div class=stat-box>
            <div class=stat-value>4x</div>
            <div class=stat-label>Velocidad de cierre de acciones</div>
          </div>
          <div class=stat-box>
            <div class=stat-value>20K</div>
            <div class=stat-label>Reportes gestionados</div>
          </div>
          <div class=stat-box>
            <div class=stat-value>99%</div>
            <div class=stat-label>Conformidad alcanzada</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card section" id="faq">
      <div class="collapsible-header" onclick="toggleSection('faq')">
        <span>Preguntas frecuentes</span>
        <span class="chevron">▾</span>
      </div>
      <div class="collapsible-content" id="content-faq">
        <div class="faq-item">
          <div class="faq-item-title">¿Puedo usar SRARO desde cualquier dispositivo?</div>
          <div class="faq-item-text">Sí. La interfaz está optimizada para dispositivos móviles y desktop, con acceso seguro y rápido.</div>
        </div>
        <div class="faq-item">
          <div class="faq-item-title">¿Es obligatorio ingresar datos personales?</div>
          <div class="faq-item-text">No, puedes reportar incidentes anónimamente y seguir la gestión sin revelar tu identidad.</div>
        </div>
        <div class="faq-item">
          <div class="faq-item-title">¿Cómo se controla la seguridad de datos?</div>
          <div class="faq-item-text">SRARO utiliza roles separados y sección de auditoría para mantener trazabilidad y cumpliendo con estándares.</div>
        </div>
      </div>
    </div>

    <div class="action-bar">
      <button class="btn btn-secondary" onclick="window.location='index.php'">🏢 Reportes</button>
      <button class="btn btn-primary" onclick="window.location='login.php'">🔐 Login</button>
    </div>

    
  </div>
<script>
  function revealOnScroll() {
    document.querySelectorAll('.section').forEach((section) => {
      const rect = section.getBoundingClientRect();
      if (rect.top < window.innerHeight * 0.85) {
        section.classList.add('visible');
      }
    });
  }

  function toggleSection(id) {
    const content = document.getElementById('content-' + id);
    const card = document.getElementById(id);
    if (!content || !card) return;
    const isOpen = content.classList.contains('expanded');
    if (isOpen) {
      content.classList.remove('expanded');
      card.classList.remove('open');
    } else {
      content.classList.add('expanded');
      card.classList.add('open');
    }
  }

  function openInitialSections() {
    ['how-it-works', 'key-stats', 'faq'].forEach((id) => {
      const content = document.getElementById('content-' + id);
      if (content) {
        content.classList.add('expanded');
        document.getElementById(id)?.classList.add('open');
      }
    });
  }

  window.addEventListener('DOMContentLoaded', () => {
    revealOnScroll();
    openInitialSections();
  });
  window.addEventListener('scroll', revealOnScroll, { passive: true });
</script>
</body>
</html>
