<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios -</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-users text-blue-600 text-3xl mr-3"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900"></h1>
                        <p class="text-sm text-gray-600">Gestión de Usuarios</p>
                    </div>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="admin.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Dashboard</a>
                    <a href="export.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Exportación</a>
                    <a href="audit.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Auditoría</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Gestión de Usuarios y Roles</h2>
                <p class="text-gray-600">Administra usuarios, roles y permisos del sistema.</p>
            </div>
            <button class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center" onclick="createNewUser()">
                <i class="fas fa-plus mr-2"></i>Nuevo Usuario
            </button>
        </div>

        <!-- User Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100">
                        <i class="fas fa-user-shield text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Administradores</p>
                        <p class="text-2xl font-bold text-gray-900" id="admin-count">0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <i class="fas fa-search text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Inspectores</p>
                        <p class="text-2xl font-bold text-gray-900" id="inspector-count">0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100">
                        <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Analistas</p>
                        <p class="text-2xl font-bold text-gray-900" id="analyst-count">0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-gray-100">
                        <i class="fas fa-users text-gray-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Usuarios</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-users">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Lista de Usuarios</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="users-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organización</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Último Acceso</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-white font-medium">JA</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Juan Admin</div>
                                        <div class="text-sm text-gray-500">admin@saro.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Administrador
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">SRARO Central</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Activo
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">08/03/2024 14:30</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-edit mr-1"></i>Editar
                                </button>
                                <button class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-ban mr-1"></i>Suspender
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                                            <span class="text-white font-medium">MI</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">María Inspector</div>
                                        <div class="text-sm text-gray-500">inspector@empresa.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Inspector
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Empresa XYZ</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Activo
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">07/03/2024 11:45</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-edit mr-1"></i>Editar
                                </button>
                                <button class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-ban mr-1"></i>Suspender
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-purple-500 flex items-center justify-center">
                                            <span class="text-white font-medium">CA</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Carlos Analista</div>
                                        <div class="text-sm text-gray-500">analista@empresa.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                    Analista
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Empresa ABC</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Pendiente
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Nunca</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-edit mr-1"></i>Editar
                                </button>
                                <button class="text-green-600 hover:text-green-900">
                                    <i class="fas fa-check mr-1"></i>Activar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Roles Management -->
        <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Gestión de Roles y Permisos</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Administrator Role -->
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-user-shield text-blue-600 text-xl mr-3"></i>
                        <h4 class="text-lg font-medium text-gray-900">Administrador</h4>
                    </div>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Acceso completo al sistema</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Gestión de usuarios</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Configuración del sistema</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Exportación de datos</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Visualización de auditoría</li>
                    </ul>
                </div>

                <!-- Inspector Role -->
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-search text-green-600 text-xl mr-3"></i>
                        <h4 class="text-lg font-medium text-gray-900">Inspector</h4>
                    </div>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Visualización de reportes</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Actualización de estados</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Comentarios en reportes</li>
                        <li><i class="fas fa-times text-red-500 mr-2"></i>Gestión de usuarios</li>
                        <li><i class="fas fa-times text-red-500 mr-2"></i>Configuración del sistema</li>
                    </ul>
                </div>

                <!-- Analyst Role -->
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-chart-bar text-purple-600 text-xl mr-3"></i>
                        <h4 class="text-lg font-medium text-gray-900">Analista</h4>
                    </div>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Visualización de estadísticas</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Generación de reportes</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Exportación de datos</li>
                        <li><i class="fas fa-times text-red-500 mr-2"></i>Modificación de reportes</li>
                        <li><i class="fas fa-times text-red-500 mr-2"></i>Gestión de usuarios</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy;  - Gestión de Usuarios</p>
        </div>
    </footer>

    <script>
        // Función para cargar estadísticas de usuarios
        function loadUserStats() {
            fetch('api/users.php?action=list')
                .then(response => response.json())
                .then(data => {
                    if (!data.error && data.stats) {
                        document.getElementById('admin-count').textContent = data.stats.administradores || 0;
                        document.getElementById('inspector-count').textContent = data.stats.inspectores || 0;
                        document.getElementById('analyst-count').textContent = data.stats.analistas || 0;
                        document.getElementById('total-users').textContent = data.stats.total_usuarios || 0;

                        if (data.users) {
                            renderUsersTable(data.users);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error cargando estadísticas de usuarios:', error);
                });
        }

        // Función para renderizar tabla de usuarios
        function renderUsersTable(users) {
            const tbody = document.querySelector('#users-table tbody');
            if (!tbody) return;

            tbody.innerHTML = '';

            users.forEach(user => {
                const row = document.createElement('tr');

                const roleClass = getRoleClass(user.rol);
                const statusClass = user.estado === 'activo' ? 'bg-green-100 text-green-800' :
                                  user.estado === 'suspendido' ? 'bg-red-100 text-red-800' :
                                  'bg-yellow-100 text-yellow-800';

                const initials = getInitials(user.nombre);
                const avatarColor = getAvatarColor(user.rol);

                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-full ${avatarColor} flex items-center justify-center">
                                    <span class="text-white font-medium">${initials}</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">${user.nombre}</div>
                                <div class="text-sm text-gray-500">${user.email}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${roleClass}">
                            ${user.rol}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${user.organizacion}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${statusClass}">
                            ${user.estado}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDateTime(user.ultimo_acceso)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-blue-600 hover:text-blue-900 mr-3" onclick="editUser(${user.id})">
                            <i class="fas fa-edit mr-1"></i>Editar
                        </button>
                        <button class="text-red-600 hover:text-red-900" onclick="suspendUser(${user.id})">
                            <i class="fas fa-ban mr-1"></i>Suspender
                        </button>
                    </td>
                `;

                tbody.appendChild(row);
            });
        }

        // Funciones auxiliares
        function getInitials(name) {
            return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
        }

        function getAvatarColor(role) {
            const colors = {
                'Administrador': 'bg-blue-500',
                'Inspector': 'bg-green-500',
                'Analista': 'bg-purple-500'
            };
            return colors[role] || 'bg-gray-500';
        }

        function getRoleClass(role) {
            const classes = {
                'Administrador': 'bg-blue-100 text-blue-800',
                'Inspector': 'bg-green-100 text-green-800',
                'Analista': 'bg-purple-100 text-purple-800'
            };
            return classes[role] || 'bg-gray-100 text-gray-800';
        }

        function formatDateTime(dateString) {
            if (!dateString) return 'Nunca';
            const date = new Date(dateString);
            return date.toLocaleString('es-ES', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Funciones para acciones de usuario
        function editUser(userId) {
            alert('Funcionalidad de edición en desarrollo. Usuario ID: ' + userId);
        }

        function suspendUser(userId) {
            if (confirm('¿Está seguro de que desea suspender este usuario?')) {
                fetch(`api/users.php?id=${userId}`, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Usuario suspendido exitosamente');
                        loadUserStats(); // Recargar datos
                    } else {
                        alert('Error: ' + (data.error || 'Error desconocido'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al suspender usuario');
                });
            }
        }

        // Función para crear nuevo usuario
        function createNewUser() {
            const userData = {
                nombre: prompt('Nombre del usuario:'),
                email: prompt('Email del usuario:'),
                rol: prompt('Rol (Administrador/Inspector/Analista):'),
                organizacion: prompt('Organización:')
            };

            if (!userData.nombre || !userData.email || !userData.rol || !userData.organizacion) {
                alert('Todos los campos son requeridos');
                return;
            }

            fetch('api/users.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(userData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Usuario creado exitosamente');
                    loadUserStats(); // Recargar datos
                } else {
                    alert('Error: ' + (data.error || 'Error desconocido'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al crear usuario');
            });
        }

        // Inicializar cuando se carga la página
        document.addEventListener('DOMContentLoaded', function() {
            loadUserStats();

            // Asignar evento al botón de nuevo usuario
            const newUserButton = document.querySelector('button[onclick*="Nuevo Usuario"]');
            if (newUserButton) {
                newUserButton.onclick = createNewUser;
            }
        });
    </script>
</body>
</html>