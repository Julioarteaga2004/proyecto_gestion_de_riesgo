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
  <title>SRARO · Administación de Usuarios</title>
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
    :root{--surface:#FFF;--bg:#F4F7FB;--text:#111827;--muted:#6B7280;--muted2:#9CA3AF;--border:#E5E7EB;--radius-sm:10px;--radius-md:14px;--radius-lg:18px;--shadow-sm:0 2px 8px rgba(0,0,0,.06);--shadow-md:0 10px 22px rgba(0,0,0,.08);--safe-top:env(safe-area-inset-top,0px);--safe-bottom:env(safe-area-inset-bottom,0px)}
    html,body{height:100%;background:var(--bg);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:var(--text);overflow:hidden}
    #app{height:100%;max-width:480px;margin:0 auto;background:var(--surface);display:flex;flex-direction:column;position:relative;overflow:hidden}
    .topbar{display:flex;align-items:center;padding:calc(var(--safe-top) + 12px) 10px 12px;background:#1E3A5F;box-shadow:var(--shadow-sm);z-index:4;flex-shrink:0}
    .topbar-btn{width:40px;height:40px;border:none;background:none;border-radius:999px;display:flex;align-items:center;justify-content:center;color:#fff;cursor:pointer}.topbar-btn:active{background:rgba(255,255,255,.2)}
    .topbar-btn svg{width:22px;height:22px}
    .topbar-center{flex:1;text-align:center;padding:0 6px}.topbar-title{font-size:17px;font-weight:800;color:#fff}.topbar-sub{font-size:12px;color:rgba(255,255,255,.8);margin-top:1px}
    .screen-stack{position:relative;flex:1;overflow:hidden}.screen{position:absolute;inset:0;background:var(--bg);overflow-y:auto;-webkit-overflow-scrolling:touch}
    .content-block{margin:16px;background:#fff;border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow-sm);padding:16px}
    .content-block h3{font-size:15px;margin-bottom:10px;font-weight:800}
    .field-card{background:#fff;border:1px solid var(--border);border-radius:16px;padding:14px;box-shadow:var(--shadow-sm);margin:0 16px 12px}
    .field-label{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;margin-bottom:10px;color:#111827}
    .field-input{width:100%;border:1.5px solid var(--border);border-radius:14px;padding:14px;font-size:14px;outline:none}.field-input:focus{border-color:#2563EB}
    .users-list{margin:0;padding:0;list-style:none}
    .user-item{background:#fff;border:1px solid var(--border);border-radius:12px;padding:12px;margin:0 16px 8px;display:flex;justify-content:space-between;align-items:center}
    .user-info{flex:1}
    .user-name{font-size:13px;font-weight:800;color:#111827}
    .user-email{font-size:11px;color:var(--muted);margin-top:2px}
    .user-actions{display:flex;gap:6px}
    .icon-btn{width:32px;height:32px;border:none;border-radius:8px;background:#F0F2F5;color:#2563EB;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:14px}.icon-btn:active{transform:scale(.95)}
    .bottom-actions{display:flex;gap:10px;margin:16px;padding-bottom:calc(var(--safe-bottom) + 12px)}
    .btn-primary{flex:1;border:none;color:#fff;border-radius:16px;padding:14px;font-size:14px;font-weight:800;cursor:pointer;background:#2563EB}.btn-primary:disabled{opacity:.55}.btn-primary:active{transform:scale(.98)}
    .btn-secondary{flex:1;border:1.5px solid var(--border);background:#fff;color:#111827;border-radius:16px;padding:14px;font-size:14px;font-weight:800;cursor:pointer}.btn-secondary:active{transform:scale(.98)}
    .toast{position:fixed;left:50%;bottom:calc(var(--safe-bottom) + 88px);transform:translateX(-50%) translateY(18px);background:#111827;color:#fff;padding:14px 18px;border-radius:14px;max-width:calc(100% - 32px);font-size:13px;text-align:center;opacity:0;pointer-events:none;transition:.25s;z-index:8}.toast.show{opacity:1;transform:translateX(-50%) translateY(0)}.toast.success{background:#065F46}.toast.error{background:#7F1D1D}
    .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9;align-items:center;justify-content:center;flex-direction:column}.modal-overlay.show{display:flex}
    .modal-box{background:#fff;border-radius:20px;padding:20px;margin:16px;max-width:420px;box-shadow:var(--shadow-md);max-height:80vh;overflow-y:auto}
    .modal-title{font-size:16px;font-weight:800;margin-bottom:12px;text-align:center}
    .modal-input{width:100%;border:1.5px solid var(--border);border-radius:12px;padding:12px;font-size:13px;margin-bottom:10px;outline:none}.modal-input:focus{border-color:#2563EB}
    .modal-select{width:100%;border:1.5px solid var(--border);border-radius:12px;padding:12px;font-size:13px;margin-bottom:10px;outline:none}.modal-select:focus{border-color:#2563EB}
    .modal-actions{display:flex;gap:10px;margin-top:14px}
    .modal-btn{flex:1;border:none;border-radius:12px;padding:10px;font-size:13px;font-weight:800;cursor:pointer}.modal-btn.secondary{background:#E5E7EB;color:#111827}.modal-btn.primary{background:#2563EB;color:#fff}.modal-btn:active{transform:scale(.98)}
    .search-box{margin:16px 16px 12px;background:#fff;border:1.5px solid var(--border);border-radius:12px;padding:10px 12px;display:flex;align-items:center;gap:8px}
    .search-box input{flex:1;border:none;outline:none;font-size:13px}
    .page-title{font-size:12px;color:var(--muted);font-weight:800;text-transform:uppercase;letter-spacing:.08em;padding:10px 16px 4px}
    .nav-bottom{background:#fff;border-top:1px solid var(--border);padding:10px 16px calc(var(--safe-bottom) + 10px);flex-shrink:0;display:flex;gap:8px}
    .nav-bottom-btn{flex:1;border:1.5px solid var(--border);background:none;border-radius:12px;padding:10px;font-size:11px;font-weight:800;color:#111827;cursor:pointer}
  </style>
</head><body>
<div id="app">
  <div class="topbar">
    <button class="topbar-btn" onclick="goBack()" style="visibility:hidden">←</button>
    <div class="topbar-center">
      <div class="topbar-title">Usuarios</div>
      <div class="topbar-sub">Gestión Administrativa</div>
    </div>
    <button class="topbar-btn" onclick="window.location='index.php'">🚪</button>
  </div>

  <div class="screen-stack">
    <div class="screen active">
      <div class="search-box">
        <span style="color:var(--muted)">🔍</span>
        <input type="text" id="searchInput" placeholder="Buscar usuario..." onkeyup="filterUsers(this.value)">
      </div>

      <div class="page-title">👥 Lista de Usuarios</div>

      <div id="usersContainer" style="margin-bottom:80px">
        <div style="text-align:center;padding:20px;color:var(--muted)">
          <p style="font-size:13px">Cargando usuarios...</p>
        </div>
      </div>

      <div class="bottom-actions">
        <button class="btn-primary" onclick="openAddUserModal()">➕ Agregar</button>
      </div>
    </div>
  </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="modal-overlay">
  <div class="modal-box">
    <div class="modal-title">Nuevo Usuario</div>
    <form id="addUserForm">
      <input type="text" class="modal-input" placeholder="Nombre Completo" name="nombre_completo" required>
      <input type="email" class="modal-input" placeholder="Email" name="email" required>
      <select class="modal-select" name="rol" required>
        <option value="">Seleccionar rol...</option>
        <option value="admin_usuarios">Admin Usuarios</option>
        <option value="inspector_reportes">Inspector Reportes</option>
        <option value="analista_casos">Analista Casos</option>
        <option value="analista_estadisticas">Analista Estadísticas</option>
        <option value="soporte_tecnico">Soporte Técnico</option>
      </select>
      <input type="text" class="modal-input" placeholder="Empresa (opcional)" name="empresa">
      <div class="modal-actions">
        <button type="button" class="modal-btn secondary" onclick="closeAddUserModal()">Cancelar</button>
        <button type="submit" class="modal-btn primary">Crear</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal-overlay">
  <div class="modal-box">
    <div class="modal-title">Editar Usuario</div>
    <form id="editUserForm">
      <input type="hidden" name="user_id" id="edit_user_id">
      <input type="text" class="modal-input" id="edit_nombre_completo" placeholder="Nombre" name="nombre_completo" required>
      <input type="email" class="modal-input" id="edit_email" placeholder="Email" name="email" required>
      <select class="modal-select" id="edit_rol" name="rol" required>
        <option value="admin_usuarios">Admin Usuarios</option>
        <option value="inspector_reportes">Inspector Reportes</option>
        <option value="analista_casos">Analista Casos</option>
        <option value="analista_estadisticas">Analista Estadísticas</option>
        <option value="soporte_tecnico">Soporte Técnico</option>
      </select>
      <select class="modal-select" id="edit_activo" name="activo" required>
        <option value="1">Activo</option>
        <option value="0">Inactivo</option>
      </select>
      <div class="modal-actions">
        <button type="button" class="modal-btn secondary" onclick="closeEditUserModal()">Cancelar</button>
        <button type="submit" class="modal-btn primary">Guardar</button>
      </div>
    </form>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
    let allUsers = [];

    function showToast(message, type = '') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = 'toast show ' + type;
        setTimeout(() => toast.className = 'toast', 4200);
    }

    function openAddUserModal() {
        document.getElementById('addUserModal').classList.add('show');
        document.getElementById('addUserForm').reset();
    }

    function closeAddUserModal() {
        document.getElementById('addUserModal').classList.remove('show');
        document.getElementById('addUserForm').reset();
    }

    function closeEditUserModal() {
        document.getElementById('editUserModal').classList.remove('show');
    }

    function goBack() {
        window.location = 'admin.php';
    }

    async function loadUsers() {
        try {
            const response = await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_users' })
            });

            const result = await response.json();
            if (result.success) {
                allUsers = result.users;
                displayUsers(allUsers);
            } else {
                showToast('❌ Error al cargar usuarios', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    }

    function displayUsers(users) {
        const container = document.getElementById('usersContainer');
        
        if (users.length === 0) {
            container.innerHTML = '<div style="text-align:center;padding:30px;color:var(--muted)"><p style="font-size:13px">Sin usuarios</p></div>';
            return;
        }

        container.innerHTML = users.map(user => `
            <div class="user-item">
                <div class="user-info">
                    <div class="user-name">${user.nombre_completo}</div>
                    <div class="user-email">${user.correo}</div>
                </div>
                <div class="user-actions">
                    <button class="icon-btn" onclick="editUser(${user.id})" title="Editar">✎</button>
                    <button class="icon-btn" onclick="toggleUserStatus(${user.id}, ${user.activo})" title="${user.activo ? 'Desactivar' : 'Activar'}" style="color:${user.activo ? '#DC2626' : '#16A34A'}">${user.activo ? '🚫' : '✓'}</button>
                    <button class="icon-btn" onclick="deleteUser(${user.id})" title="Eliminar" style="color:#DC2626">🗑️</button>
                </div>
            </div>
        `).join('');
    }

    function filterUsers(searchTerm) {
        const filtered = allUsers.filter(u =>
            u.nombre_completo.toLowerCase().includes(searchTerm.toLowerCase()) ||
            u.correo.toLowerCase().includes(searchTerm.toLowerCase())
        );
        displayUsers(filtered);
    }

    async function editUser(userId) {
        const user = allUsers.find(u => u.id == userId);
        if (!user) return;

        document.getElementById('edit_user_id').value = user.id;
        document.getElementById('edit_nombre_completo').value = user.nombre_completo;
        document.getElementById('edit_email').value = user.correo;
        document.getElementById('edit_rol').value = user.rol;
        document.getElementById('edit_activo').value = user.activo ? '1' : '0';

        document.getElementById('editUserModal').classList.add('show');
    }

    async function toggleUserStatus(userId, currentStatus) {
        const action = currentStatus ? 'deactivate_user' : 'activate_user';

        try {
            const response = await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: action, user_id: userId })
            });

            const result = await response.json();
            if (result.success) {
                showToast(`✅ Usuario ${currentStatus ? 'desactivado' : 'activado'}`, 'success');
                loadUsers();
            } else {
                showToast('❌ Error al cambiar estado', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    }

    async function deleteUser(userId) {
        if (!confirm('¿Estás seguro de que quieres eliminar este usuario? Esta acción no se puede deshacer.')) {
            return;
        }

        try {
            const response = await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete_user', user_id: userId })
            });

            const result = await response.json();
            if (result.success) {
                showToast('✅ Usuario eliminado', 'success');
                loadUsers();
            } else {
                showToast('❌ ' + (result.message || 'Error al eliminar'), 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    }

    document.getElementById('addUserForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const userData = {
            action: 'add_user',
            nombre_completo: formData.get('nombre_completo')?.trim(),
            email: formData.get('email')?.trim(),
            rol: formData.get('rol'),
            empresa: formData.get('empresa')?.trim() || ''
        };

        if (!userData.nombre_completo || !userData.email || !userData.rol) {
            showToast('❌ Completa los campos requeridos', 'error');
            return;
        }

        try {
            const response = await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(userData)
            });

            const result = await response.json();
            if (result.success) {
                showToast('✅ Usuario agregado', 'success');
                closeAddUserModal();
                loadUsers();
            } else {
                showToast('❌ ' + (result.message || 'Error'), 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    });

    document.getElementById('editUserForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const userData = {
            action: 'update_user',
            user_id: formData.get('user_id'),
            nombre_completo: formData.get('nombre_completo'),
            email: formData.get('email'),
            rol: formData.get('rol'),
            activo: formData.get('activo')
        };

        try {
            const response = await fetch('api/users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(userData)
            });

            const result = await response.json();
            if (result.success) {
                showToast('✅ Usuario actualizado', 'success');
                closeEditUserModal();
                loadUsers();
            } else {
                showToast('❌ Error al actualizar', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        }
    });

    document.addEventListener('DOMContentLoaded', loadUsers);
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

  requireRole(['admin_usuarios']);
</script>
</body>
</html>
