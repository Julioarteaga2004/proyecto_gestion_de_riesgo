document.addEventListener('DOMContentLoaded', function() {
    setupFileUpload();

    document.getElementById('reportForm').addEventListener('submit', submitReport);
});

function setupFileUpload() {
    const fileUpload = document.getElementById('file-upload');
    const fileInput = document.getElementById('evidencias');
    const fileList = document.getElementById('file-list');

    
    fileUpload.addEventListener('click', () => fileInput.click());

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        fileUpload.addEventListener(eventName, preventDefaults, false);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        fileUpload.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        fileUpload.addEventListener(eventName, unhighlight, false);
    });

    fileUpload.addEventListener('drop', handleDrop, false);
    fileInput.addEventListener('change', handleFileSelect, false);

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    function highlight() {
        fileUpload.classList.add('dragover');
    }

    function unhighlight() {
        fileUpload.classList.remove('dragover');
    }

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles(files);
    }

    function handleFileSelect(e) {
        const files = e.target.files;
        handleFiles(files);
    }

    function handleFiles(files) {
        [...files].forEach(file => {
            if (validateFile(file)) {
                addFileToList(file);
            }
        });
    }

    function validateFile(file) {
        const allowedTypes = ['image/jpeg', 'image/png', 'video/mp4', 'audio/mpeg', 'audio/wav', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        const maxSize = 50 * 1024 * 1024; // 50MB

        if (!allowedTypes.includes(file.type)) {
            showMessage(`Tipo de archivo no permitido: ${file.name}`, 'error');
            return false;
        }

        if (file.size > maxSize) {
            showMessage(`Archivo demasiado grande: ${file.name} (máximo 50MB)`, 'error');
            return false;
        }

        return true;
    }

    function addFileToList(file) {
        const fileItem = document.createElement('div');
        fileItem.className = 'flex items-center justify-between bg-gray-100 p-2 rounded';
        fileItem.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-file text-gray-600 mr-2"></i>
                <span class="text-sm">${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)</span>
            </div>
            <button type="button" class="text-red-500 hover:text-red-700" onclick="removeFile(this)">
                <i class="fas fa-times"></i>
            </button>
        `;
        fileList.appendChild(fileItem);

        // Update file input
        updateFileInput();
    }

    function updateFileInput() {
        const dt = new DataTransfer();
        const fileItems = fileList.querySelectorAll('.flex.items-center');
        fileItems.forEach(item => {
            const fileName = item.querySelector('span').textContent.split(' (')[0];
            const file = [...fileInput.files].find(f => f.name === fileName);
            if (file) dt.items.add(file);
        });
        fileInput.files = dt.files;
    }
}

function removeFile(button) {
    button.closest('.flex.items-center').remove();
    updateFileInput();
}

function updateFileInput() {
    const fileInput = document.getElementById('evidencias');
    const fileList = document.getElementById('file-list');
    const dt = new DataTransfer();
    const fileItems = fileList.querySelectorAll('.flex.items-center');
    fileItems.forEach(item => {
        const fileName = item.querySelector('span').textContent.split(' (')[0];
        const file = [...fileInput.files].find(f => f.name === fileName);
        if (file) dt.items.add(file);
    });
    fileInput.files = dt.files;
}

async function submitReport(e) {
    e.preventDefault();

    const submitBtn = document.getElementById('submit-btn');
    const submitText = document.getElementById('submit-text');
    const loadingSpinner = document.getElementById('loading-spinner');

    // Show loading state
    submitBtn.disabled = true;
    submitText.textContent = 'Enviando...';
    loadingSpinner.classList.remove('hidden');

    const formData = new FormData(document.getElementById('reportForm'));

    try {
        const response = await fetch('api/submit_report.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            showMessage(`<i class="fas fa-check-circle text-green-500 mr-2"></i>Reporte enviado exitosamente.`, 'success');
            document.getElementById('reportForm').reset();
            document.getElementById('file-list').innerHTML = '';
        } else {
            showMessage(`<i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>Error: ${data.error}`, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showMessage('<i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>Error al enviar el reporte. Inténtalo de nuevo.', 'error');
    } finally {
        // Reset loading state
        submitBtn.disabled = false;
        submitText.textContent = 'Enviar Reporte';
        loadingSpinner.classList.add('hidden');
    }
}

function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.innerHTML = `<div class="p-4 rounded-md ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">${message}</div>`;
    messageDiv.scrollIntoView({ behavior: 'smooth' });
}