<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/nueva-especie.css')
    @vite('resources/js/')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Formulario de Registro de Especies</title>
</head>

<body>
    @include('includes.navbar-nueva-especie')
    <div class="formulario-registro">
        <h2>Formulario de Registro de Especies de Insectos</h2>

        {{-- Mostrar errores de validación --}}
        @if ($errors->any())
        <div style="background-color: #ffdddd; border-left: 6px solid #f44336; margin-bottom: 15px; padding: 15px;">
            <strong>¡Ups! Hubo algunos problemas con tu entrada.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Mostrar mensajes de éxito --}}
        @if (session('success'))
        <div style="background-color: #ddffdd; border-left: 6px solid #4CAF50; margin-bottom: 15px; padding: 15px;">
            <strong>¡Éxito!</strong> {{ session('success') }}
        </div>
        @endif

        <form id="registro-especie-form" action="{{ route('especies.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return validarTamanioTotal()">
            @csrf

            <!-- Datos Generales -->
            <h3>Datos Generales</h3>
            <label for="nombre_comun">Nombre Común:</label>
            <input type="text" id="nombre_comun" name="nombre_comun" value="{{ old('nombre_comun') }}" required>

            <label for="nombre_cientifico">Nombre Científico:</label>
            <input type="text" id="nombre_cientifico" name="nombre_cientifico" value="{{ old('nombre_cientifico') }}" required>

            <label for="detalle_general">Detalle General:</label>
            <textarea id="detalle_general" name="detalle_general" rows="4" required>{{ old('detalle_general') }}</textarea>

            <!-- Orden -->
            <h3>Orden</h3>
            <label for="orden">Selecciona el orden:</label>
            <select id="orden" name="orden" onchange="showTaxonomy()" required>
                <option value="" disabled selected>-- Seleccionar --</option>            
                <option value="Hymenoptera" @if(old('orden')=='Hymenoptera' ) selected @endif>Hymenoptera</option>
                <option value="Coleoptera" @if(old('orden')=='Coleoptera' ) selected @endif>Coleoptera</option>
                <option value="Lepidoptera" @if(old('orden')=='Lepidoptera' ) selected @endif>Lepidoptera</option>
                <option value="Diptera" @if(old('orden')=='Diptera' ) selected @endif>Diptera</option>
            </select>

            <!-- Taxonomía -->
            <div id="taxonomia" class="{{ old('orden') ? '' : 'hidden' }}">
                <h3>Taxonomía</h3>

                <label for="familia">Familia:</label>
                <input type="text" id="familia" name="familia" value="{{ old('familia') }}" required>

                <label for="genero">Género:</label>
                <input type="text" id="genero" name="genero" value="{{ old('genero') }}" required>

                <label for="especie">Especie:</label>
                <input type="text" id="especie" name="especie" value="{{ old('especie') }}" required>

                <input type="hidden" name="dominio" value="Eukarya">
                <input type="hidden" name="reino" value="Animalia">
                <input type="hidden" name="filo" value="Arthropoda">
                <input type="hidden" name="clase" value="Insecta">

                <div class="taxonomia-fixed">
                    <p><strong>Dominio:</strong> Eukarya</p>
                    <p><strong>Reino:</strong> Animalia</p>
                    <p><strong>Filo:</strong> Arthropoda</p>
                    <p><strong>Clase:</strong> Insecta</p>
                </div>
            </div>

            <!-- Morfología con compresión -->
            <h3>Morfología</h3>

            <!-- Imagen Completa -->
            <div class="image-section">
                <label for="imagen_completa">Imagen completa:</label>
                <input type="file" id="imagen_completa" name="imagen_completa" accept="image/*" onchange="previewAndCompressImage(this)">
                <div class="image-preview-container" id="preview_imagen_completa" style="display: none;">
                    <img id="preview_img_imagen_completa" src="" alt="Vista previa" class="image-preview">
                    <div class="image-controls">
                        <button type="button" onclick="compressImage('imagen_completa')" class="btn-compress">
                            <i class="fas fa-compress-alt"></i> Reducir Tamaño
                        </button>
                        <span class="image-size" id="size_imagen_completa"></span>
                    </div>
                </div>
                <label for="descripcion_completa_texto">Descripción Completa del Insecto:</label>
                <textarea id="descripcion_completa_texto" name="descripcion_completa" rows="3" required placeholder="Describe las características generales del insecto...">{{ old('descripcion_completa') }}</textarea>
            </div>

            <!-- Imagen Cabeza -->
            <div class="image-section">
                <label for="imagen_cabeza">Imagen cabeza:</label>
                <input type="file" id="imagen_cabeza" name="imagen_cabeza" accept="image/*" onchange="previewAndCompressImage(this)">
                <div class="image-preview-container" id="preview_imagen_cabeza" style="display: none;">
                    <img id="preview_img_imagen_cabeza" src="" alt="Vista previa" class="image-preview">
                    <div class="image-controls">
                        <button type="button" onclick="compressImage('imagen_cabeza')" class="btn-compress">
                            <i class="fas fa-compress-alt"></i> Reducir Tamaño
                        </button>
                        <span class="image-size" id="size_imagen_cabeza"></span>
                    </div>
                </div>
                <label for="descripcion_cabeza_texto">Descripción Detallada de la Cabeza:</label>
                <textarea id="descripcion_cabeza_texto" name="descripcion_cabeza" rows="3" required placeholder="Describe antenas, ojos, piezas bucales...">{{ old('descripcion_cabeza') }}</textarea>
            </div>

            <!-- Imagen Tórax -->
            <div class="image-section">
                <label for="imagen_torax">Imagen tórax:</label>
                <input type="file" id="imagen_torax" name="imagen_torax" accept="image/*" onchange="previewAndCompressImage(this)">
                <div class="image-preview-container" id="preview_imagen_torax" style="display: none;">
                    <img id="preview_img_imagen_torax" src="" alt="Vista previa" class="image-preview">
                    <div class="image-controls">
                        <button type="button" onclick="compressImage('imagen_torax')" class="btn-compress">
                            <i class="fas fa-compress-alt"></i> Reducir Tamaño
                        </button>
                        <span class="image-size" id="size_imagen_torax"></span>
                    </div>
                </div>
                <label for="descripcion_torax_texto">Descripción Detallada del Tórax:</label>
                <textarea id="descripcion_torax_texto" name="descripcion_torax" rows="3" required placeholder="Describe segmentos, patas, alas...">{{ old('descripcion_torax') }}</textarea>
            </div>

            <!-- Imagen Abdomen -->
            <div class="image-section">
                <label for="imagen_abdomen">Imagen abdomen:</label>
                <input type="file" id="imagen_abdomen" name="imagen_abdomen" accept="image/*" onchange="previewAndCompressImage(this)">
                <div class="image-preview-container" id="preview_imagen_abdomen" style="display: none;">
                    <img id="preview_img_imagen_abdomen" src="" alt="Vista previa" class="image-preview">
                    <div class="image-controls">
                        <button type="button" onclick="compressImage('imagen_abdomen')" class="btn-compress">
                            <i class="fas fa-compress-alt"></i> Reducir Tamaño
                        </button>
                        <span class="image-size" id="size_imagen_abdomen"></span>
                    </div>
                </div>
                <label for="descripcion_abdomen_texto">Descripción Detallada del Abdomen:</label>
                <textarea id="descripcion_abdomen_texto" name="descripcion_abdomen" rows="3" required placeholder="Describe segmentación, apéndices...">{{ old('descripcion_abdomen') }}</textarea>
            </div>

            <!-- Imagen Patas -->
            <div class="image-section">
                <label for="imagen_patas">Imagen patas:</label>
                <input type="file" id="imagen_patas" name="imagen_patas" accept="image/*" onchange="previewAndCompressImage(this)">
                <div class="image-preview-container" id="preview_imagen_patas" style="display: none;">
                    <img id="preview_img_imagen_patas" src="" alt="Vista previa" class="image-preview">
                    <div class="image-controls">
                        <button type="button" onclick="compressImage('imagen_patas')" class="btn-compress">
                            <i class="fas fa-compress-alt"></i> Reducir Tamaño
                        </button>
                        <span class="image-size" id="size_imagen_patas"></span>
                    </div>
                </div>
                <label for="descripcion_patas_texto">Descripción Detallada de las Patas:</label>
                <textarea id="descripcion_patas_texto" name="descripcion_patas" rows="3" required placeholder="Describe tipo de patas, adaptaciones...">{{ old('descripcion_patas') }}</textarea>
            </div>

            <!-- Sección Alas - AÑADE ESTO DESPUÉS DE LA SECCIÓN PATAS -->
<!-- Sección de Partes Adicionales Dinámicas -->
<div class="dynamic-sections-container">
    <h3>Partes Adicionales del Insecto</h3>
    
    <!-- Botón para agregar nuevas secciones -->
    <div class="add-section-control">
        <button type="button" id="btn-agregar-seccion" class="btn-add-section">
            <i class="fas fa-plus-circle"></i> Agregar Nueva Parte
        </button>
        
        <!-- Select para elegir el tipo de parte -->
        <select id="tipo-parte-select" class="tipo-parte-select">
            <option value="">-- Seleccionar tipo de parte --</option>
            <option value="alas">Alas</option>
            <option value="antenas">Antenas</option>
            <option value="piezas_bucales">Piezas Bucales</option>
            <option value="ojos">Ojos</option>
            <option value="patas_especializadas">Patas Especializadas</option>
            <option value="apendices">Apéndices</option>
            <option value="otro">Otro</option>
        </select>
        
        <!-- Input para nombre personalizado -->
        <input type="text" id="nombre-personalizado" class="nombre-personalizado" 
               placeholder="Nombre personalizado (si selecciona 'Otro')" style="display: none;">
    </div>
    
    <!-- Contenedor donde se agregarán las secciones dinámicas -->
    <div id="secciones-dinamicas" class="secciones-dinamicas">
        <!-- Las secciones se agregarán aquí dinámicamente -->
    </div>
</div>

            <!-- Metamorfosis -->
            <div id="metamorfosis" class="{{ old('orden') ? '' : 'hidden' }}">
                <h3>Metamorfosis Holometabolia</h3>
                <input type="hidden" id="tipo_metamorfosis" name="tipo_metamorfosis">

                <div id="ciclos-vida"></div>
            </div>
        </form>
    </div>

    <script>
        // Manejador para el select de tipo de parte
document.getElementById('tipo-parte-select').addEventListener('change', function() {
    const nombrePersonalizado = document.getElementById('nombre-personalizado');
    if (this.value === 'otro') {
        nombrePersonalizado.style.display = 'block';
    } else {
        nombrePersonalizado.style.display = 'none';
    }
});

// Función para agregar nueva sección
document.getElementById('btn-agregar-seccion').addEventListener('click', function() {
    const tipoSelect = document.getElementById('tipo-parte-select');
    const nombrePersonalizado = document.getElementById('nombre-personalizado');
    const tipoParte = tipoSelect.value;
    
    if (!tipoParte) {
        alert('Por favor selecciona un tipo de parte');
        return;
    }
    
    let nombreParte = '';
    
    // Determinar el nombre de la parte
    if (tipoParte === 'otro') {
        nombreParte = nombrePersonalizado.value.trim();
        if (!nombreParte) {
            alert('Por favor ingresa un nombre para la parte');
            return;
        }
    } else {
        const nombresPartes = {
            'alas': 'Alas',
            'antenas': 'Antenas',
            'piezas_bucales': 'Piezas Bucales',
            'ojos': 'Ojos',
            'patas_especializadas': 'Patas Especializadas',
            'apendices': 'Apéndices'
        };
        nombreParte = nombresPartes[tipoParte];
    }
    
    // Crear ID único para la sección
    const seccionId = 'seccion_' + Date.now();
    
    // Crear la nueva sección
    const nuevaSeccion = crearSeccionDinamica(seccionId, tipoParte, nombreParte);
    
    // Agregar al contenedor
    document.getElementById('secciones-dinamicas').appendChild(nuevaSeccion);
    
    // Limpiar formulario
    tipoSelect.value = '';
    nombrePersonalizado.value = '';
    nombrePersonalizado.style.display = 'none';
});

// Función para crear una sección dinámica
// Función para crear una sección dinámica mejorada
function crearSeccionDinamica(id, tipo, nombre) {
    const div = document.createElement('div');
    div.className = 'dynamic-section';
    div.id = id;
    
    div.innerHTML = `
        <div class="section-header">
            <h4 class="section-title">${nombre}</h4>
            <button type="button" class="btn-remove-section" onclick="removerSeccion('${id}')">
                <i class="fas fa-times"></i> Eliminar
            </button>
        </div>
        
        <!-- Campos ocultos para identificar la sección -->
        <input type="hidden" name="partes_dinamicas[${id}][tipo]" value="${tipo}">
        <input type="hidden" name="partes_dinamicas[${id}][nombre]" value="${nombre}">
        <input type="hidden" name="partes_dinamicas[${id}][id_unico]" value="${id}">
        
        <!-- Imagen -->
        <div class="image-section">
            <label for="imagen_${id}">Imagen de ${nombre}:</label>
            <input type="file" id="imagen_${id}" name="partes_dinamicas[${id}][imagen]" 
                   accept="image/*" onchange="previewAndCompressImage(this)">
            <div class="image-preview-container" id="preview_imagen_${id}" style="display: none;">
                <img id="preview_img_imagen_${id}" src="" alt="Vista previa" class="image-preview">
                <div class="image-controls">
                    <button type="button" onclick="compressImage('imagen_${id}')" class="btn-compress">
                        <i class="fas fa-compress-alt"></i> Reducir Tamaño
                    </button>
                    <span class="image-size" id="size_imagen_${id}"></span>
                </div>
            </div>
        </div>
        
        <!-- Descripción -->
        <label for="descripcion_${id}">Descripción Detallada de ${nombre}:</label>
        <textarea id="descripcion_${id}" name="partes_dinamicas[${id}][descripcion]" 
                  rows="3" required placeholder="Describe las características de ${nombre}..."></textarea>
    `;
    
    return div;
}

// Función para remover sección
function removerSeccion(id) {
    const seccion = document.getElementById(id);
    if (seccion) {
        seccion.remove();
    }
}

// Función para validar el formulario completo (incluyendo secciones dinámicas)
function validarFormularioCompleto() {
    // Tu validación existente de tamaño total
    if (!validarTamanioTotal()) {
        return false;
    }
    
    // Validar que al menos una sección de alas esté presente si el insecto tiene alas
    // Puedes agregar lógica adicional aquí según tus necesidades
    
    return true;
}

// Modifica el onsubmit del formulario
document.getElementById('registro-especie-form').onsubmit = function() {
    return validarFormularioCompleto();
};
        // Función para previsualizar y comprimir imágenes
        function previewAndCompressImage(input) {
            const file = input.files[0];
            if (!file) return;

            const previewId = `preview_${input.id}`;
            const previewImgId = `preview_img_${input.id}`;
            const sizeId = `size_${input.id}`;

            const previewContainer = document.getElementById(previewId);
            const previewImg = document.getElementById(previewImgId);
            const sizeElement = document.getElementById(sizeId);

            // Mostrar información del archivo
            const fileSizeMB = (file.size / 1024 / 1024).toFixed(2);
            sizeElement.textContent = `${fileSizeMB} MB`;

            // Mostrar preview
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewContainer.style.display = 'block';

                // Mostrar advertencia si la imagen es muy grande
                if (file.size > 2 * 1024 * 1024) { // 2MB
                    showCompressionWarning(input.id, fileSizeMB);
                }
            };
            reader.readAsDataURL(file);
        }

        // Función para mostrar advertencia de compresión
        function showCompressionWarning(inputId, fileSizeMB) {
            const previewContainer = document.getElementById(`preview_${inputId}`);
            const warningDiv = document.createElement('div');
            warningDiv.className = 'progress-message';
            warningDiv.style.background = 'linear-gradient(135deg, #fff3cd, #ffeaa7)';
            warningDiv.style.color = '#856404';
            warningDiv.style.borderLeft = '4px solid #ffc107';
            warningDiv.innerHTML = `
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 1.1rem;">⚠️</span>
                    <span>Imagen grande (${fileSizeMB} MB). Recomendamos reducir el tamaño para mejor rendimiento.</span>
                </div>
            `;

            const imageControls = previewContainer.querySelector('.image-controls');
            previewContainer.insertBefore(warningDiv, imageControls);

            // Ocultar advertencia después de 5 segundos
            setTimeout(() => {
                if (warningDiv.parentNode) {
                    warningDiv.style.animation = 'messageSlideOut 0.3s ease-out forwards';
                    setTimeout(() => warningDiv.remove(), 300);
                }
            }, 5000);
        }

        // Función principal para comprimir imagen
        async function compressImage(inputId) {
            const input = document.getElementById(inputId);
            const file = input.files[0];
            if (!file) return;

            const previewContainer = document.getElementById(`preview_${inputId}`);
            const previewImg = document.getElementById(`preview_img_${inputId}`);
            const compressBtn = document.querySelector(`#preview_${inputId} .btn-compress`);
            const sizeElement = document.getElementById(`size_${inputId}`);

            // Mostrar estado de carga
            const originalText = compressBtn.innerHTML;
            compressBtn.innerHTML = '<div class="compression-loading"></div> Comprimiendo...';
            compressBtn.disabled = true;

            try {
                // Crear canvas para compresión
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const img = new Image();

                img.onload = function() {
                    // Calcular nuevas dimensiones (máximo 1200px en el lado más largo)
                    const maxWidth = 1200;
                    const maxHeight = 1200;
                    let width = img.width;
                    let height = img.height;

                    if (width > height && width > maxWidth) {
                        height = (height * maxWidth) / width;
                        width = maxWidth;
                    } else if (height > maxHeight) {
                        width = (width * maxHeight) / height;
                        height = maxHeight;
                    }

                    canvas.width = width;
                    canvas.height = height;

                    // Dibujar imagen redimensionada
                    ctx.drawImage(img, 0, 0, width, height);

                    // Calcular calidad según tamaño original
                    let quality = 0.8;
                    const originalSizeMB = file.size / 1024 / 1024;

                    if (originalSizeMB > 3) quality = 0.6;
                    if (originalSizeMB > 5) quality = 0.5;
                    if (originalSizeMB > 8) quality = 0.4;

                    // Convertir a blob
                    canvas.toBlob(function(blob) {
                        // Crear nuevo archivo
                        const compressedFile = new File([blob], file.name, {
                            type: 'image/jpeg',
                            lastModified: new Date().getTime()
                        });

                        // Actualizar el input file
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(compressedFile);
                        input.files = dataTransfer.files;

                        // Actualizar preview
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            previewImg.src = e.target.result;

                            // Calcular estadísticas
                            const compressedSizeMB = (blob.size / 1024 / 1024).toFixed(2);
                            const originalSizeMB = (file.size / 1024 / 1024).toFixed(2);
                            const reduction = ((1 - (blob.size / file.size)) * 100).toFixed(1);

                            sizeElement.textContent = `${compressedSizeMB} MB (reducido ${reduction}%)`;
                            sizeElement.style.color = '#4CAF50';

                            // Mostrar mensaje de éxito
                            showCompressionSuccess(inputId, originalSizeMB, compressedSizeMB, reduction);
                        };
                        reader.readAsDataURL(compressedFile);

                        // Restaurar botón
                        compressBtn.innerHTML = '<i class="fas fa-check"></i> Comprimido';
                        compressBtn.disabled = false;
                        compressBtn.style.background = 'linear-gradient(135deg, #4CAF50, #45a049)';

                        // Restaurar botón después de 2 segundos
                        setTimeout(() => {
                            compressBtn.innerHTML = originalText;
                            compressBtn.style.background = 'linear-gradient(135deg, #ff9800, #e68900)';
                        }, 2000);

                    }, 'image/jpeg', quality);
                };

                img.onerror = function() {
                    showCompressionError(inputId, 'Error al cargar la imagen');
                    compressBtn.innerHTML = originalText;
                    compressBtn.disabled = false;
                };

                img.src = URL.createObjectURL(file);

            } catch (error) {
                console.error('Error al comprimir imagen:', error);
                showCompressionError(inputId, 'Error inesperado al comprimir la imagen');
                compressBtn.innerHTML = originalText;
                compressBtn.disabled = false;
            }
        }

        // Función para mostrar éxito de compresión
        function showCompressionSuccess(inputId, originalSize, compressedSize, reduction) {
            const previewContainer = document.getElementById(`preview_${inputId}`);
            const successDiv = document.createElement('div');
            successDiv.className = 'progress-message';
            successDiv.style.background = 'linear-gradient(135deg, #d4ffd4, #b8f5b8)';
            successDiv.style.color = '#2d5016';
            successDiv.style.borderLeft = '4px solid #4CAF50';
            successDiv.innerHTML = `
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 1.1rem;">✅</span>
                    <span>Compresión exitosa: ${originalSize}MB → ${compressedSize}MB (${reduction}% reducción)</span>
                </div>
            `;

            const imageControls = previewContainer.querySelector('.image-controls');
            previewContainer.insertBefore(successDiv, imageControls);

            // Ocultar mensaje después de 3 segundos
            setTimeout(() => {
                if (successDiv.parentNode) {
                    successDiv.style.animation = 'messageSlideOut 0.3s ease-out forwards';
                    setTimeout(() => successDiv.remove(), 300);
                }
            }, 3000);
        }

        // Función para mostrar error de compresión
        function showCompressionError(inputId, message) {
            const previewContainer = document.getElementById(`preview_${inputId}`);
            const errorDiv = document.createElement('div');
            errorDiv.className = 'progress-message';
            errorDiv.style.background = 'linear-gradient(135deg, #ffd4d4, #f5b8b8)';
            errorDiv.style.color = '#8b0000';
            errorDiv.style.borderLeft = '4px solid #f44336';
            errorDiv.innerHTML = `
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 1.1rem;">❌</span>
                    <span>${message}</span>
                </div>
            `;

            const imageControls = previewContainer.querySelector('.image-controls');
            previewContainer.insertBefore(errorDiv, imageControls);

            // Ocultar mensaje después de 5 segundos
            setTimeout(() => {
                if (errorDiv.parentNode) {
                    errorDiv.style.animation = 'messageSlideOut 0.3s ease-out forwards';
                    setTimeout(() => errorDiv.remove(), 300);
                }
            }, 5000);
        }

        // Resto de las funciones existentes (validarTamanioTotal, showTaxonomy, etc.)
        function validarTamanioTotal() {
            const archivos = document.querySelectorAll('input[type="file"]');
            let tamanioTotal = 0;
            const maxTamanio = 50 * 1024 * 1024; // 50MB máximo total (aumentado)

            for (let archivo of archivos) {
                if (archivo.files[0]) {
                    tamanioTotal += archivo.files[0].size;
                }
            }

            if (tamanioTotal > maxTamanio) {
                alert('El tamaño total de las imágenes (' + (tamanioTotal / 1024 / 1024).toFixed(2) + 'MB) excede el límite de 50MB. Por favor, reduce el tamaño de las imágenes.');
                return false;
            }

            return true;
        }

        // ... (mantén el resto de tus funciones JavaScript existentes)
        // showTaxonomy, generarCiclosVida, cancelarRegistro, etc.

        function showTaxonomy() {
            const order = document.getElementById("orden").value;
            document.getElementById("taxonomia").classList.remove("hidden");

            const metamorfosisSection = document.getElementById("metamorfosis");
            metamorfosisSection.classList.remove("hidden");

            const isHemimetabola = (order === "Orthoptera" || order === "Hemiptera");
            document.getElementById("tipo_metamorfosis").value = isHemimetabola ? "Hemimetabola" : "Holometabola";

            generarCiclosVida();
        }

        function generarCiclosVida() {
            const container = document.getElementById("ciclos-vida");
            const order = document.getElementById("orden").value;
            container.innerHTML = ''; // Limpiar ciclos anteriores

            let etapas = [];
            if (order === "Orthoptera" || order === "Hemiptera") {
                // Hemimetábolos: huevo, ninfa, adulto
                etapas = ["Huevo", "Ninfa", "Adulto"];
            } else {
                // Holometábolos: huevo, larva, pupa, adulto
                etapas = ["Huevo", "Larva", "Pupa", "Adulto"];
            }

            etapas.forEach((etapa, index) => {
                const cicloSection = document.createElement("div");
                cicloSection.classList.add("cycle-section");
                cicloSection.innerHTML = `
            <h4>${etapa}</h4>
            <input type="hidden" name="etapas[]" value="${etapa}">

            <!-- IMAGEN PARA LA ETAPA -->
            <div class="imagen-etapa">
                <label for="imagen_etapa_${index}">Imagen de ${etapa}:</label>
                <input type="file" id="imagen_etapa_${index}" name="imagenes_etapas[${index}]" accept="image/*" onchange="previewAndCompressImage(this)">
                <div class="image-preview-container" id="preview_imagen_etapa_${index}" style="display: none;">
                    <img id="preview_img_imagen_etapa_${index}" src="" alt="Vista previa ${etapa}" class="image-preview">
                    <div class="image-controls">
                        <button type="button" onclick="compressImage('imagen_etapa_${index}')" class="btn-compress">
                            <i class="fas fa-compress-alt"></i> Reducir Tamaño
                        </button>
                        <span class="image-size" id="size_imagen_etapa_${index}"></span>
                    </div>
                </div>
            </div>

            <!-- DESCRIPCIÓN DE LA ETAPA (NUEVO CAMPO REQUERIDO) -->
            <label for="ciclo_${index}_descripcion">Descripción de la etapa ${etapa}:</label>
            <textarea id="ciclo_${index}_descripcion" name="descripciones[]" rows="2" required placeholder="Describe las características principales de esta etapa..."></textarea>

            <label for="ciclo_${index}_alimentacion">Alimentación:</label>
            <input type="text" id="ciclo_${index}_alimentacion" name="alimentaciones[]" required placeholder="Ej: Hojas, néctar, otros insectos...">

            <label for="ciclo_${index}_habitat">Hábitat:</label>
            <input type="text" id="ciclo_${index}_habitat" name="habitats[]" required placeholder="Ej: Plantas, suelo, agua...">

            <!-- MÉTODOS DE CONTROL CON OPCIÓN N/A -->
            <label>Métodos de Control:</label>
            <div class="checkbox-group">
                <label class="na-option">
                    <input type="checkbox" name="metodos_control[${index}][]" value="N/A" onchange="toggleMetodosControl(this, ${index})"> 
                    N/A (No aplica)
                </label>
                <label><input type="checkbox" name="metodos_control[${index}][]" value="Cultural" class="control-option-${index}" onchange="toggleNAOption(this, ${index})"> Cultural</label>
                <label><input type="checkbox" name="metodos_control[${index}][]" value="Biológico" class="control-option-${index}" onchange="toggleNAOption(this, ${index})"> Biológico</label>
                <label><input type="checkbox" name="metodos_control[${index}][]" value="Químico" class="control-option-${index}" onchange="toggleNAOption(this, ${index})"> Químico</label>
                <label><input type="checkbox" name="metodos_control[${index}][]" value="MIP" class="control-option-${index}" onchange="toggleNAOption(this, ${index})"> MIP</label>
            </div>

            <div class="descripcion-control">
                <label for="ciclo_${index}_detalle_control">Descripción de Métodos de Control:</label>
                <textarea id="ciclo_${index}_detalle_control" name="detalles_control[]" rows="3" placeholder="Describe los métodos de control específicos para esta etapa..."></textarea>
            </div>
            
            <hr style="margin: 20px 0; border: 1px solid #eee;">
        `;
                container.appendChild(cicloSection);
            });
        }

        // Función para manejar la opción N/A
        function toggleMetodosControl(naCheckbox, index) {
            const controlOptions = document.querySelectorAll(`.control-option-${index}`);

            if (naCheckbox.checked) {
                // Si se selecciona N/A, deshabilitar y desmarcar las otras opciones
                controlOptions.forEach(option => {
                    option.checked = false;
                    option.disabled = true;
                });
            } else {
                // Si se deselecciona N/A, habilitar las otras opciones
                controlOptions.forEach(option => {
                    option.disabled = false;
                });
            }
        }

        // Función para desactivar N/A si se selecciona alguna otra opción
        function toggleNAOption(controlCheckbox, index) {
            const naCheckbox = document.querySelector(`input[value="N/A"][name="metodos_control[${index}][]"]`);

            if (controlCheckbox.checked && naCheckbox) {
                naCheckbox.checked = false;
                // Habilitar todas las opciones si se selecciona alguna
                const controlOptions = document.querySelectorAll(`.control-option-${index}`);
                controlOptions.forEach(option => {
                    option.disabled = false;
                });
            }
        }


        document.addEventListener('DOMContentLoaded', function() {
            const navbar = document.querySelector('.navbar');

            // Efecto de carga inicial
            setTimeout(() => {
                navbar.style.opacity = '1';
            }, 300);

            // Efecto al hacer scroll - solo cambia sombra y padding
            window.addEventListener('scroll', function() {
                if (window.scrollY > 100) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        });

        function cancelarRegistro() {
            window.location.href = '{{ route("coleccion") }}';
        }
    </script>

    @include('includes.footer-coleccion')
</body>

</html>