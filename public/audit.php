<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auditoría del Sistema -</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-history text-blue-600 text-3xl mr-3"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900"></h1>
                        <p class="text-sm text-gray-600">Auditoría del Sistema</p>
                    </div>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="admin.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Dashboard</a>
                    <a href="export.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Exportación</a>
                    <a href="users.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Usuarios</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Auditoría del Sistema</h2>
                <p class="text-gray-600">Registro completo de actividades y cambios en el sistema.</p>
            </div>
            <div class="flex space-x-4">
                <button class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-300 flex items-center">
                    <i class="fas fa-filter mr-2"></i>Filtros
                </button>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center">
                    <i class="fas fa-download mr-2"></i>Exportar Log
                </button>
            </div>
        </div>

        <!-- Audit Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Alertas Hoy</p>
                        <p class="text-2xl font-bold text-gray-900" id="alertas-hoy">0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100">
                        <i class="fas fa-user-edit text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Cambios Usuario</p>
                        <p class="text-2xl font-bold text-gray-900" id="cambios-usuario">0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100">
                        <i class="fas fa-sign-in-alt text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Inicios de Sesión</p>
                        <p class="text-2xl font-bold text-gray-900" id="inicios-sesion">0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <i class="fas fa-file-alt text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Reportes Creados</p>
                        <p class="text-2xl font-bold text-gray-900" id="reportes-creados">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Audit Log Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Registro de Auditoría</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="audit-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha/Hora</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Módulo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08/03/2024 14:30:25</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-white text-xs font-medium">JA</span>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">Juan Admin</div>
                                        <div class="text-sm text-gray-500">admin@saro.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Inicio de sesión exitoso</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Autenticación
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">192.168.1.100</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Éxito
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08/03/2024 14:25:10</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center">
                                            <span class="text-white text-xs font-medium">MI</span>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">María Inspector</div>
                                        <div class="text-sm text-gray-500">inspector@empresa.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Actualización de estado de reporte #1234</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Reportes
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">192.168.1.101</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Éxito
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08/03/2024 14:20:45</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-red-500 flex items-center justify-center">
                                            <span class="text-white text-xs font-medium">??</span>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">Usuario Desconocido</div>
                                        <div class="text-sm text-gray-500">unknown@external.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Intento de acceso fallido</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Seguridad
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">203.0.113.45</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Fallido
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08/03/2024 14:15:30</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-purple-500 flex items-center justify-center">
                                            <span class="text-white text-xs font-medium">CA</span>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">Carlos Analista</div>
                                        <div class="text-sm text-gray-500">analista@empresa.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Generación de reporte PDF ejecutivo</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                    Exportación
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">192.168.1.102</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Éxito
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08/03/2024 14:10:15</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-white text-xs font-medium">JA</span>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">Juan Admin</div>
                                        <div class="text-sm text-gray-500">admin@saro.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Creación de nuevo usuario: analista@empresa.com</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Usuarios
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">192.168.1.100</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Éxito
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Security Alerts -->
        <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Alertas de Seguridad Recientes</h3>

            <div class="space-y-4" id="security-alerts">
                <!-- Las alertas se cargarán dinámicamente -->
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; 2024 SRARO - Auditoría del Sistema</p>
        </div>
    </footer>

    <script>
        // Función para cargar estadísticas de auditoría
        function loadAuditStats() {
            fetch('api/audit.php?action=stats')
                .then(response => response.json())
                .then(data => {
                    if (!data.error) {
                        document.getElementById('alertas-hoy').textContent = data.alertas_hoy || 0;
                        document.getElementById('cambios-usuario').textContent = data.cambios_usuario_hoy || 0;
                        document.getElementById('inicios-sesion').textContent = data.inicios_sesion_hoy || 0;
                        document.getElementById('reportes-creados').textContent = data.reportes_creados_hoy || 0;
                    }
                })
                .catch(error => {
                    console.error('Error cargando estadísticas:', error);
                });
        }

        // Función para cargar registros de auditoría
        function loadAuditLogs() {
            fetch('api/audit.php?action=logs&limit=20')
                .then(response => response.json())
                .then(data => {
                    if (!data.error && data.logs) {
                        renderAuditLogs(data.logs);
                    }
                })
                .catch(error => {
                    console.error('Error cargando logs:', error);
                });
        }

        // Función para cargar alertas de seguridad
        function loadSecurityAlerts() {
            fetch('api/audit.php?action=alerts')
                .then(response => response.json())
                .then(data => {
                    if (!data.error) {
                        renderSecurityAlerts(data);
                    }
                })
                .catch(error => {
                    console.error('Error cargando alertas:', error);
                });
        }

        // Función para renderizar logs de auditoría
        function renderAuditLogs(logs) {
            const tbody = document.querySelector('#audit-table tbody');
            if (!tbody) return;

            tbody.innerHTML = '';

            logs.forEach(log => {
                const row = document.createElement('tr');

                const statusClass = log.estado === 'exito' ? 'bg-green-100 text-green-800' :
                                  log.estado === 'fallido' ? 'bg-red-100 text-red-800' :
                                  'bg-yellow-100 text-yellow-800';

                const moduleClass = getModuleClass(log.modulo);

                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatDateTime(log.fecha_hora)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-8 w-8">
                                <div class="h-8 w-8 rounded-full bg-gray-400 flex items-center justify-center">
                                    <span class="text-white text-xs font-medium">${getInitials(log.usuario_nombre || 'Sistema')}</span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">${log.usuario_nombre || 'Sistema'}</div>
                                <div class="text-sm text-gray-500">${log.usuario_email || 'sistema@saro.com'}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${log.accion}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${moduleClass}">
                            ${log.modulo}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${log.ip_address || 'N/A'}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${statusClass}">
                            ${log.estado}
                        </span>
                    </td>
                `;

                tbody.appendChild(row);
            });
        }

        // Función para renderizar alertas de seguridad
        function renderSecurityAlerts(alerts) {
            const container = document.getElementById('security-alerts');
            if (!container) return;

            container.innerHTML = '';

            alerts.forEach(alert => {
                const alertDiv = document.createElement('div');
                alertDiv.className = `flex items-start p-4 bg-${alert.tipo === 'error' ? 'red' : 'yellow'}-50 border border-${alert.tipo === 'error' ? 'red' : 'yellow'}-200 rounded-lg`;

                alertDiv.innerHTML = `
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-${alert.tipo === 'error' ? 'red' : 'yellow'}-500 text-xl"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <h4 class="text-sm font-medium text-${alert.tipo === 'error' ? 'red' : 'yellow'}-800">${alert.titulo}</h4>
                        <p class="text-sm text-${alert.tipo === 'error' ? 'red' : 'yellow'}-700 mt-1">${alert.descripcion}</p>
                        <p class="text-xs text-${alert.tipo === 'error' ? 'red' : 'yellow'}-600 mt-2">${formatDateTime(alert.fecha)}</p>
                    </div>
                    <div class="ml-3">
                        <button class="text-${alert.tipo === 'error' ? 'red' : 'yellow'}-600 hover:text-${alert.tipo === 'error' ? 'red' : 'yellow'}-800 text-sm font-medium">
                            Ver detalles
                        </button>
                    </div>
                `;

                container.appendChild(alertDiv);
            });
        }

        // Funciones auxiliares
        function formatDateTime(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString('es-ES', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }

        function getInitials(name) {
            return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
        }

        function getModuleClass(modulo) {
            const classes = {
                'autenticacion': 'bg-blue-100 text-blue-800',
                'reportes': 'bg-green-100 text-green-800',
                'usuarios': 'bg-purple-100 text-purple-800',
                'seguridad': 'bg-red-100 text-red-800',
                'exportacion': 'bg-yellow-100 text-yellow-800'
            };
            return classes[modulo] || 'bg-gray-100 text-gray-800';
        }

        // Función para exportar logs
        function exportAuditLogs() {
            fetch('api/audit.php?action=export&format=json')
                .then(response => response.json())
                .then(data => {
                    if (!data.error) {
                        const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
                        const url = URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = `auditoria_sraro_${new Date().toISOString().split('T')[0]}.json`;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);

                        alert('Exportación de auditoría completada exitosamente');
                    } else {
                        alert('Error en la exportación: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al exportar logs de auditoría');
                });
        }

        // Inicializar cuando se carga la página
        document.addEventListener('DOMContentLoaded', function() {
            loadAuditStats();
            loadAuditLogs();
            loadSecurityAlerts();

            // Asignar evento al botón de exportar
            const exportButton = document.querySelector('button[onclick*="exportAuditLogs"]');
            if (exportButton) {
                exportButton.onclick = exportAuditLogs;
            }
        });
    </script>
</body>
</html>