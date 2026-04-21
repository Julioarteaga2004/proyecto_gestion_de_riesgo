<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportar Riesgo - </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .file-upload {
            border: 2px dashed #cbd5e0;
            border-radius: 0.5rem;
            transition: border-color 0.3s;
        }
        .file-upload:hover {
            border-color: #4299e1;
        }
        .file-upload.dragover {
            border-color: #3182ce;
            background-color: #ebf8ff;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-blue-600 text-3xl mr-3"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900"></h1>
                        <p class="text-sm text-gray-600">Sistema de Reportes Anónimos</p>
                    </div>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="index.php" class="text-gray-700 hover:text-blue-600 transition duration-300">Inicio</a>
                    <a href="index.php#acerca" class="text-gray-700 hover:text-blue-600 transition duration-300">Acerca de</a>
                    <a href="index.php#caracteristicas" class="text-gray-700 hover:text-blue-600 transition duration-300">Características</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="index.php" class="hover:text-blue-600">Inicio</a></li>
                <li><i class="fas fa-chevron-right mx-2"></i></li>
                <li class="text-gray-900 font-medium">Reportar Riesgo</li>
            </ol>
        </nav>

        <!-- Report Form -->
        <div class="bg-white rounded-lg shadow-xl p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                    Reportar Riesgo Ocupacional
                </h2>
                <p class="text-gray-600">Completa el formulario a continuación. Tu reporte será completamente anónimo.</p>
            </div>

            <form id="reportForm" class="space-y-6">
                <div>
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-comment-alt mr-2"></i>Descripción del Riesgo
                    </label>
                    <textarea id="descripcion" name="descripcion" rows="5" required
                              placeholder="Describe detalladamente el riesgo observado, incluyendo cuándo y dónde ocurre, y cualquier información adicional que consideres relevante..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Proporciona tantos detalles como sea posible para ayudar a las autoridades a entender y abordar el problema.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-paperclip mr-2"></i>Evidencias (Opcional)
                    </label>
                    <div id="file-upload" class="file-upload p-8 text-center cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600">Arrastra y suelta archivos aquí o <span class="text-blue-600 underline">haz clic para seleccionar</span></p>
                        <p class="text-sm text-gray-500 mt-2">Máximo 5 archivos • Tamaño máximo: 50MB por archivo<br>Formatos permitidos: imágenes, videos, audio, PDF, documentos</p>
                    </div>
                    <input type="file" id="evidencias" name="evidencias[]" multiple accept="image/*,video/*,audio/*,application/pdf,.doc,.docx,.docm,.dot,.dotm,.dotx,.pot,.potm,.potx,.ppam,.pps,.ppsm,.ppsx,.ppt,.pptm,.pptx,.xlam,.xls,.xlsb,.xlsm,.xlsx,.xlt,.xltm,.xltx,.xps" class="hidden">
                    <div id="file-list" class="mt-4 space-y-2"></div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                    <div class="flex items-start">
                        <input type="checkbox" id="anonimo" name="anonimo" checked disabled class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded mt-0.5">
                        <label for="anonimo" class="ml-2 block text-sm text-blue-800">
                            <strong>Reporte anónimo (obligatorio)</strong><br>
                            <span class="text-blue-600">Tu identidad estará completamente protegida. No se recopilará información personal identificable.</span>
                        </label>
                    </div>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex items-start">
                        <i class="fas fa-lightbulb text-yellow-600 mt-0.5 mr-2"></i>
                        <div>
                            <h4 class="text-sm font-medium text-yellow-800">¿Sabías que?</h4>
                            <p class="text-sm text-yellow-700 mt-1">
                                Recibirás un código de seguimiento único que podrás usar para consultar el estado de tu reporte sin revelar tu identidad.
                            </p>
                        </div>
                    </div>
                </div>

                <button type="submit" id="submit-btn" class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-300 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-paper-plane mr-2"></i>
                    <span id="submit-text">Enviar Reporte</span>
                    <div id="loading-spinner" class="hidden ml-2">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                </button>
            </form>

            <div id="message" class="mt-6"></div>
        </div>

        <!-- Help Section -->
        <div class="mt-12 bg-blue-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-4">
                <i class="fas fa-question-circle mr-2"></i>¿Necesitas ayuda?
            </h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-blue-800 mb-2">¿Qué tipos de riesgos puedo reportar?</h4>
                    <p class="text-sm text-blue-700">Cualquier condición que pueda afectar la salud o seguridad de los trabajadores, incluyendo riesgos físicos, químicos, biológicos, ergonómicos, psicológicos, etc.</p>
                </div>
                <div>
                    <h4 class="font-medium text-blue-800 mb-2">¿Es realmente anónimo?</h4>
                    <p class="text-sm text-blue-700">Sí, completamente. No pedimos nombre, email, teléfono ni ninguna información personal. La ubicación se usa solo para asignar el reporte.</p>
                </div>
                <div>
                    <h4 class="font-medium text-blue-800 mb-2">¿Qué pasa después de enviar el reporte?</h4>
                    <p class="text-sm text-blue-700">Se asigna automáticamente a la organización responsable, quienes lo revisarán y tomarán las medidas necesarias.</p>
                </div>
                <div>
                    <h4 class="font-medium text-blue-800 mb-2">¿Puedo hacer seguimiento?</h4>
                    <p class="text-sm text-blue-700">Sí, con el código de seguimiento que recibirás. Podrás consultar el estado sin revelar tu identidad.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy;  Sistema de Reportes Anónimos de Riesgos Ocupacionales. Todos los derechos reservados.</p>
            <div class="mt-4 flex justify-center space-x-6">
                <a href="index.php#privacidad" class="text-gray-400 hover:text-white">Política de Privacidad</a>
                <a href="index.php#terminos" class="text-gray-400 hover:text-white">Términos de Uso</a>
                <a href="index.php" class="text-gray-400 hover:text-white">Volver al Inicio</a>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>