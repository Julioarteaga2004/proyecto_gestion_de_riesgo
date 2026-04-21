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
  <meta name="description" content="Acceso administrativo - Reporta riesgos ocupacionales de forma 100% anónima"/>
  <title>SRARO · Acceso Administrativo</title>
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
    :root{--surface:#FFF;--bg:#F4F7FB;--text:#111827;--muted:#6B7280;--muted2:#9CA3AF;--border:#E5E7EB;--radius-sm:10px;--radius-md:14px;--radius-lg:18px;--shadow-sm:0 2px 8px rgba(0,0,0,.06);--shadow-md:0 10px 22px rgba(0,0,0,.08);--safe-top:env(safe-area-inset-top,0px);--safe-bottom:env(safe-area-inset-bottom,0px)}
    html,body{height:100%;background:var(--bg);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:var(--text);overflow:hidden}
    #app{height:100%;max-width:480px;margin:0 auto;background:var(--surface);display:flex;flex-direction:column;position:relative;overflow:hidden}
    .topbar{display:flex;align-items:center;padding:calc(var(--safe-top) + 12px) 10px 12px;background:#fff;box-shadow:var(--shadow-sm);z-index:4;flex-shrink:0}
    .topbar-btn{width:40px;height:40px;border:none;background:none;border-radius:999px;display:flex;align-items:center;justify-content:center;color:#374151;cursor:pointer}.topbar-btn:active{background:rgba(0,0,0,.08)}
    .topbar-btn svg{width:22px;height:22px}
    .topbar-center{flex:1;text-align:center;padding:0 6px}.topbar-title{font-size:17px;font-weight:800}.topbar-sub{font-size:12px;color:var(--muted);margin-top:1px}
    .screen-stack{position:relative;flex:1;overflow:hidden}.screen{position:absolute;inset:0;background:var(--bg);overflow-y:auto;-webkit-overflow-scrolling:touch;transition:transform .28s ease,opacity .28s ease}
    .content-block{margin:16px;background:#fff;border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow-sm);padding:16px}
    .content-block h3{font-size:15px;margin-bottom:10px}.content-block p{font-size:13px;line-height:1.55;color:#374151;margin-bottom:12px}
    .form-body{padding:16px;display:flex;flex-direction:column;gap:18px}
    .field-card{background:#fff;border:1px solid var(--border);border-radius:16px;padding:14px;box-shadow:var(--shadow-sm)}
    .field-label{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;margin-bottom:10px;color:#111827}
    .field-input{width:100%;border:1.5px solid var(--border);border-radius:14px;padding:14px;font-size:14px;outline:none}.field-input:focus{border-color:#2563EB}
    .bottom-bar{background:#fff;border-top:1px solid var(--border);padding:12px 16px calc(var(--safe-bottom) + 12px);flex-shrink:0}
    .btn-primary{width:100%;border:none;color:#fff;border-radius:16px;padding:16px;font-size:15px;font-weight:800;cursor:pointer;background:#2563EB}.btn-primary:disabled{opacity:.55}
    .btn-primary:active{transform:scale(.98)}
    .anon-note{text-align:center;font-size:11px;color:var(--muted2);margin-top:8px}
    .toast{position:fixed;left:50%;bottom:calc(var(--safe-bottom) + 88px);transform:translateX(-50%) translateY(18px);background:#111827;color:#fff;padding:14px 18px;border-radius:14px;max-width:calc(100% - 32px);font-size:13px;text-align:center;opacity:0;pointer-events:none;transition:.25s;z-index:8}.toast.show{opacity:1;transform:translateX(-50%) translateY(0)}.toast.success{background:#065F46}.toast.error{background:#7F1D1D}
    .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9;align-items:center;justify-content:center}.modal-overlay.show{display:flex}
    .modal-box{background:#fff;border-radius:20px;padding:24px;margin:16px;max-width:420px;box-shadow:var(--shadow-md)}
    .modal-title{font-size:18px;font-weight:800;margin-bottom:12px;text-align:center}
    .modal-text{font-size:13px;line-height:1.55;color:#374151;margin-bottom:16px;text-align:center}
    .modal-actions{display:flex;gap:10px}
    .modal-btn{flex:1;border:none;border-radius:14px;padding:12px;font-size:14px;font-weight:800;cursor:pointer}.modal-btn.secondary{background:#E5E7EB;color:#111827}.modal-btn.primary{background:#2563EB;color:#fff}.modal-btn:active{transform:scale(.98)}
    .help-link{color:#2563EB;text-decoration:none;font-weight:700;font-size:12px}
  </style>
</head>
<body>
<div id="app">
  <div class="topbar">
    <button class="topbar-btn" onclick="window.location='landing_page.php'" title="Ver Información">🏠</button>
    <div class="topbar-center">
      <div class="topbar-title">SRARO</div>
      

      <div class="topbar-sub">Acceso Administrativo</div>
    </div>
  </div>

  <div class="screen-stack">
    <div class="screen active">
      <div class="form-body">
        <div class="content-block">
          <h3>Bienvenido</h3>
          <p>Ingresa tu correo electrónico para recibir un código de acceso al panel administrativo.</p>
        </div>

        <div class="field-card">
          <label class="field-label">📧 Correo Electrónico</label>
          <input type="email" id="email" class="field-input" placeholder="tu@email.com" required>
        </div>

        <div class="bottom-bar">
          <button type="button" id="login-btn" class="btn-primary" onclick="sendCode()">
            <span id="login-text">Enviar Código de Acceso</span>
          </button>
          <p class="anon-note">Te enviaremos un código de 6 dígitos a tu correo</p>
        </div>

        <div id="message" style="padding:0 16px"></div>
      </div>
    </div>
  </div>
</div>

<div id="codeModal" class="modal-overlay">
  <div class="modal-box">
    <div class="modal-title">Verifica tu Código</div>
    <p class="modal-text">Hemos enviado un código de 6 dígitos a tu correo electrónico.<br>Ingresa el código para continuar.</p>
    
    <div class="field-card" style="margin-bottom:16px">
      <input type="text" id="verificationCode" class="field-input" maxlength="6" placeholder="000000" style="text-align:center;font-size:24px;font-weight:bold;letter-spacing:8px" required>
    </div>

    <div class="modal-actions">
      <button type="button" class="modal-btn secondary" onclick="closeCodeModal()">Cancelar</button>
      <button type="button" class="modal-btn primary" onclick="verifyCode()">Verificar</button>
    </div>

    <div style="text-align:center;margin-top:12px">
      <a class="help-link" onclick="resendCode()" style="cursor:pointer">¿No recibiste el código? Reenviar</a>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>


<script>
    let currentEmail = '';

    function showToast(message, type = '') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = 'toast show ' + type;
        setTimeout(() => toast.className = 'toast', 4200);
    }

    function showMessage(message, type) {
        const messageDiv = document.getElementById('message');
        if (type === 'success') {
            messageDiv.innerHTML = `<div style="padding:12px;background:#ECFDF5;border:1px solid #6EE7B7;border-radius:12px;color:#065F46;font-size:13px;text-align:center">${message}</div>`;
        } else {
            messageDiv.innerHTML = `<div style="padding:12px;background:#FEE2E2;border:1px solid #FCA5A5;border-radius:12px;color:#991B1B;font-size:13px;text-align:center">${message}</div>`;
        }
    }

    async function sendCode() {
        const email = document.getElementById('email').value.trim();
        
        if (!email) {
            showToast('❌ Ingresa tu correo electrónico', 'error');
            return;
        }

        currentEmail = email;
        const btn = document.getElementById('login-btn');
        const txt = document.getElementById('login-text');

        btn.disabled = true;
        txt.textContent = '⏳ Enviando código...';

        try {
            const response = await fetch('api/admin_login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'send_code',
                    email: email
                })
            });

            const result = await response.json();

            if (result.success) {
                showToast('✅ Código enviado a ' + email, 'success');
                setTimeout(() => openCodeModal(), 500);
            } else {
                showMessage(result.message || 'Error al enviar el código', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showMessage('Error de conexión. Intenta de nuevo.', 'error');
        } finally {
            btn.disabled = false;
            txt.textContent = 'Enviar Código de Acceso';
        }
    }

    function openCodeModal() {
        document.getElementById('codeModal').classList.add('show');
        document.getElementById('verificationCode').focus();
    }

    function closeCodeModal() {
        document.getElementById('codeModal').classList.remove('show');
        document.getElementById('verificationCode').value = '';
    }

    async function verifyCode() {
        const code = document.getElementById('verificationCode').value.trim();

        if (code.length !== 6 || !/^\d+$/.test(code)) {
            showToast('❌ Ingresa 6 dígitos', 'error');
            return;
        }

        try {
            const response = await fetch('api/admin_login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'verify_code',
                    email: currentEmail,
                    code: code
                })
            });

            const result = await response.json();

            if (result.success) {
                localStorage.setItem('user', JSON.stringify(result.user));
                showToast('✅ Acceso concedido', 'success');

                setTimeout(() => {
                    const role = result.user.rol || '';
                    switch (role) {
                        case 'admin_usuarios':
                            window.location.href = 'admin_users.php';
                            break;
                        case 'inspector_reportes':
                            window.location.href = 'inspector_reports.php';
                            break;
                        case 'analista_casos':
                            window.location.href = 'analyst_cases.php';
                            break;
                        case 'analista_estadisticas':
                            window.location.href = 'analyst_stats.php';
                            break;
                        case 'soporte_tecnico':
                            window.location.href = 'admin.php';
                            break;
                        default:
                            window.location.href = 'admin.php';
                    }
                }, 1000);
            } else {
                showToast(result.message || '❌ Código incorrecto', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error al verificar. Intenta de nuevo.', 'error');
        }
    }

    async function resendCode() {
        try {
            const response = await fetch('api/admin_login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'send_code',
                    email: currentEmail
                })
            });

            const result = await response.json();

            if (result.success) {
                showToast('✅ Código reenviado', 'success');
            } else {
                showToast('❌ Error al reenviar', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    }

    // Enter key support
    document.getElementById('email').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendCode();
    });

    document.getElementById('verificationCode').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') verifyCode();
    });
</script>
</body>
</html>