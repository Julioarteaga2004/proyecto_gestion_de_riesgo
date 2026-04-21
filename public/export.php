<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportación e Informes </title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <button id="btn-back" class="text-gray-700 hover:text-blue-600 font-semibold" onclick="history.back();">← Volver</button>
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-blue-600 text-3xl mr-3"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Exportación</h1>
                        <p class="text-sm text-gray-600">Exportación e Informes</p>
                    </div>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="admin.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Dashboard</a>
                    <a href="users.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Usuarios</a>
                    <a href="audit.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Auditoría</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Exportación e Informes</h2>
            <p class="text-gray-600">Genera reportes en diferentes formatos según tus necesidades.</p>
        </div>

        <!-- Export Options -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- JSON API Export -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="text-center mb-6">
                    <div class="p-4 rounded-full bg-blue-100 inline-block">
                        <i class="fas fa-code text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mt-4">API JSON</h3>
                    <p class="text-gray-600 mt-2">Integración con otras aplicaciones</p>
                </div>

                <form id="json-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rango de Fechas</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" id="json-start-date">
                            <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" id="json-end-date">
                        </div>
                    </div>

                    <div>
                        <button type="button" class="w-full bg-slate-500 text-white py-3 px-4 rounded-md hover:bg-slate-600 transition duration-300 flex items-center justify-center" onclick="applyFilters()">
                            <i class="fas fa-filter mr-2"></i>Aplicar filtros
                        </button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Variables</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" value="estado" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" checked>
                                <span class="ml-2 text-sm text-gray-700">Estado del reporte</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" value="tipo_riesgo" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" checked>
                                <span class="ml-2 text-sm text-gray-700">Tipo de riesgo</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" value="ubicacion_descripcion" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <span class="ml-2 text-sm text-gray-700">Ubicación</span>
                            </label>
                        </div>
                    </div>

                    <button type="button" class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 transition duration-300 flex items-center justify-center" onclick="exportJSON()">
                        <i class="fas fa-download mr-2"></i>Generar JSON
                    </button>
                </form>
            </div>

            <!-- Executive PDF -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="text-center mb-6">
                    <div class="p-4 rounded-full bg-green-100 inline-block">
                        <i class="fas fa-chart-line text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mt-4">PDF Ejecutivo</h3>
                    <p class="text-gray-600 mt-2">Visión gerencial resumida</p>
                </div>

                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rango de Fechas</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" id="exec-start-date">
                            <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" id="exec-end-date">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Métricas Incluidas</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded" checked>
                                <span class="ml-2 text-sm text-gray-700">Total de reportes</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded" checked>
                                <span class="ml-2 text-sm text-gray-700">Tiempo de respuesta</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded" checked>
                                <span class="ml-2 text-sm text-gray-700">Tendencias</span>
                            </label>
                        </div>
                    </div>

                    <button id="btn-exec-pdf" type="button" class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 transition duration-300 flex items-center justify-center">
                        <i class="fas fa-file-pdf mr-2"></i>Generar PDF Ejecutivo
                    </button>
                </form>
            </div>

            <!-- Operational PDF -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="text-center mb-6">
                    <div class="p-4 rounded-full bg-purple-100 inline-block">
                        <i class="fas fa-clipboard-list text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mt-4">PDF Operativo</h3>
                    <p class="text-gray-600 mt-2">Detalle operativo completo</p>
                </div>

                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rango de Fechas</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" id="op-start-date">
                            <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" id="op-end-date">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Detalles Incluidos</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded" checked>
                                <span class="ml-2 text-sm text-gray-700">Descripciones completas</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded" checked>
                                <span class="ml-2 text-sm text-gray-700">Evidencias</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded" checked>
                                <span class="ml-2 text-sm text-gray-700">Historial de cambios</span>
                            </label>
                        </div>
                    </div>

                    <button id="btn-op-pdf" type="button" class="w-full bg-purple-600 text-white py-3 px-4 rounded-md hover:bg-purple-700 transition duration-300 flex items-center justify-center">
                        <i class="fas fa-file-pdf mr-2"></i>Generar PDF Operativo
                    </button>
                </form>
            </div>
        </div>

        <!-- Validated Reports -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Reportes Validados</h3>
            <p id="validated-status" class="text-sm text-gray-500 mb-4">Esperando filtros...</p>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organización</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha validación</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridad</th>
                        </tr>
                    </thead>
                    <tbody id="validated-reports-body" class="bg-white divide-y divide-gray-200">
                        <tr><td class="px-4 py-3 text-sm text-gray-500" colspan="4">Sin datos. Aplica filtros.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Exports -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">Exportaciones Recientes</h3>
      
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rango de Fechas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Generado por</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                                    <span class="text-sm font-medium text-gray-900">PDF Ejecutivo</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">01/03/2024 - 08/03/2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">admin@saro.com</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">08/03/2024 14:30</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-download mr-1"></i>Descargar
                                </button>
                                <button class="text-gray-600 hover:text-gray-900">
                                    <i class="fas fa-eye mr-1"></i>Ver
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <i class="fas fa-code text-blue-500 mr-2"></i>
                                    <span class="text-sm font-medium text-gray-900">API JSON</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">01/02/2024 - 28/02/2024</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">analista@saro.com</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">01/03/2024 09:15</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-download mr-1"></i>Descargar
                                </button>
                                <button class="text-gray-600 hover:text-gray-900">
                                    <i class="fas fa-eye mr-1"></i>Ver
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; Exportación e Informes</p>
        </div>
    </footer>

    <script>
        function setStatus(message, status = 'info') {
            const el = document.getElementById('validated-status');
            if (!el) return;
            el.textContent = message;
            el.className = status === 'success' ? 'text-sm text-green-600 mb-4' : status === 'error' ? 'text-sm text-red-600 mb-4' : 'text-sm text-gray-500 mb-4';
        }

        async function loadValidatedReports() {
            const startDate = document.getElementById('json-start-date').value;
            const endDate = document.getElementById('json-end-date').value;

            setStatus('Cargando reportes validados...');

            try {
                const res = await fetch('api/reports.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'get_validated_reports',
                        date_from: startDate,
                        date_to: endDate,
                        limit: 100
                    })
                });

                const data = await res.json();

                if (!data.success) {
                    setStatus('Error al obtener reportes validados: ' + (data.message || 'sin detalle'), 'error');
                    return;
                }

                displayValidatedReports(data.reports || []);

                if (data.reports && data.reports.length) {
                    setStatus(`Mostrando ${data.reports.length} reportes validados`, 'success');
                } else {
                    setStatus('No se encontraron reportes validados para este rango.', 'info');
                }
            } catch (err) {
                console.error('Valided reports error:', err);
                setStatus('Error al cargar reportes validados', 'error');
            }
        }

        function displayValidatedReports(reports) {
            const tbody = document.getElementById('validated-reports-body');
            if (!tbody) return;

            if (!Array.isArray(reports) || reports.length === 0) {
                tbody.innerHTML = '<tr><td class="px-4 py-3 text-sm text-gray-500" colspan="4">No hay reportes validados.</td></tr>';
                return;
            }

            tbody.innerHTML = reports.slice(0, 50).map(r => `
                <tr>
                    <td class="px-4 py-2 text-sm text-gray-700">${r.id || '-'} </td>
                    <td class="px-4 py-2 text-sm text-gray-700">${r.organizacion || '-'} </td>
                    <td class="px-4 py-2 text-sm text-gray-700">${r.validado_en ? new Date(r.validado_en).toLocaleDateString('es-ES') : '-'} </td>
                    <td class="px-4 py-2 text-sm font-semibold ${r.prioridad === 'high' ? 'text-red-600' : r.prioridad === 'medium' ? 'text-yellow-500' : 'text-green-600'}">${r.prioridad || '-'}</td>
                </tr>`).join('');
        }

        async function fetchValidatedReports(dateFrom, dateTo, limit = 500) {
            const res = await fetch('api/reports.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'get_validated_reports',
                    date_from: dateFrom,
                    date_to: dateTo,
                    limit
                })
            });
            const data = await res.json();

            if (!data.success) {
                throw new Error(data.message || 'Error en get_validated_reports');
            }
            return data.reports || [];
        }

        async function exportJSON() {
            const startDate = document.getElementById('json-start-date').value;
            const endDate = document.getElementById('json-end-date').value;

            // Obtener campos seleccionados
            const checkboxes = document.querySelectorAll('#json-form input[type="checkbox"]:checked');
            const fields = Array.from(checkboxes).map(cb => cb.value);

            setStatus('Generando exportación JSON...');

            try {
                const res = await fetch('api/reports.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'export_json',
                        date_from: startDate,
                        date_to: endDate,
                        fields: fields.length ? fields : null
                    })
                });

                const data = await res.json();

                if (!data.success) {
                    setStatus('Error exportando JSON: ' + (data.message || 'sin detalle'), 'error');
                    alert('Error: ' + (data.message || 'Error desconocido'));
                    return;
                }

                const blob = new Blob([JSON.stringify(data.data || [], null, 2)], { type: 'application/json' });
                const objectUrl = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = objectUrl;
                a.download = `reportes_sraro_${new Date().toISOString().split('T')[0]}.json`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(objectUrl);

                setStatus('Exportación JSON completada.', 'success');
            } catch (error) {
                console.error('Error:', error);
                setStatus('Error al generar la exportación JSON', 'error');
                alert('Error al generar la exportación JSON');
            }
        }

        async function exportExecutivePDF() {
            const startDate = document.getElementById('exec-start-date').value;
            const endDate = document.getElementById('exec-end-date').value;

            setStatus('Generando PDF Ejecutivo...');

            try {
                const reports = await fetchValidatedReports(startDate, endDate, 200);
                if (!reports.length) {
                    setStatus('No hay reportes validados para generar PDF.', 'info');
                    alert('No hay reportes para exportar');
                    return;
                }

                const { jsPDF } = window.jspdf;
                const doc = new jsPDF({ unit: 'pt', format: 'a4' });

                doc.setFontSize(18);
                doc.text('Informe Ejecutivo', 40, 40);
                doc.setFontSize(10);
                doc.text(`Rango de fechas: ${startDate || 'Inicio'} - ${endDate || 'Fin'}`, 40, 60);
                doc.text(`Fecha de exportación: ${new Date().toLocaleString('es-ES')}`, 40, 74);
                doc.text('Resumen de casos validados', 40, 100);

                let y = 120;
                const displayedReports = reports.slice(0, 40);

                displayedReports.forEach((r) => {
                    const line = `ID: ${r.id || '-'} | Org: ${r.organizacion || '-'} | Fecha: ${r.validado_en ? new Date(r.validado_en).toLocaleDateString('es-ES') : '-'} | Prioridad: ${r.prioridad || '-'} | Estado: ${r.estado || '-'}`;
                    doc.setFontSize(9);
                    doc.text(line, 40, y);
                    y += 14;
                    if (y > 760) {
                        doc.addPage();
                        y = 40;
                    }
                });

                doc.save(`reporte_ejecutivo_sraro_${new Date().toISOString().slice(0, 10)}.pdf`);
                setStatus('PDF Ejecutivo generado satisfactoriamente.', 'success');
            } catch (err) {
                console.error(err);
                setStatus('Error generando PDF Ejecutivo.', 'error');
                alert('Error en PDF Ejecutivo. Revisa consola.');
            }
        }

        async function exportOperationalPDF() {
            const startDate = document.getElementById('op-start-date').value;
            const endDate = document.getElementById('op-end-date').value;

            setStatus('Generando PDF Operativo...');

            try {
                const reports = await fetchValidatedReports(startDate, endDate, 500);
                if (!reports.length) {
                    setStatus('No hay reportes validados para generar PDF.', 'info');
                    alert('No hay reportes para exportar');
                    return;
                }

                const { jsPDF } = window.jspdf;
                const doc = new jsPDF({ unit: 'pt', format: 'a4' });

                doc.setFontSize(18);
                doc.text('Informe Operativo', 40, 40);
                doc.setFontSize(10);
                doc.text(`Rango de fechas: ${startDate || 'Inicio'} - ${endDate || 'Fin'}`, 40, 60);
                doc.text(`Fecha de exportación: ${new Date().toLocaleString('es-ES')}`, 40, 74);
                doc.text('Listado operativo de casos validados', 40, 100);

                let y = 120;
                const displayedReports = reports.slice(0, 40);

                displayedReports.forEach((r) => {
                    const line = `ID: ${r.id || '-'} | Org: ${r.organizacion || '-'} | Ubicación: ${r.ubicacion_descripcion || '-'} | Prioridad: ${r.prioridad || '-'} | Estado: ${r.estado || '-'}`;
                    doc.setFontSize(9);
                    doc.text(line, 40, y);
                    y += 14;
                    if (y > 760) {
                        doc.addPage();
                        y = 40;
                    }
                });

                doc.save(`reporte_operativo_sraro_${new Date().toISOString().slice(0, 10)}.pdf`);
                setStatus('PDF Operativo generado satisfactoriamente.', 'success');
            } catch (err) {
                console.error(err);
                setStatus('Error generando PDF Operativo.', 'error');
                alert('Error en PDF Operativo. Revisa consola.');
            }
        }

        function applyFilters() {
            loadValidatedReports();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const execButton = document.getElementById('btn-exec-pdf');
            const opButton = document.getElementById('btn-op-pdf');

            if (execButton) {
                execButton.onclick = exportExecutivePDF;
            }
            if (opButton) {
                opButton.onclick = exportOperationalPDF;
            }

            loadValidatedReports();
        });
    </script>
</body>
</html>