<?php
session_start();

// Configuración de acceso (en un entorno real, esto debería estar en un archivo separado y seguro)
$usuario_correcto = "admin";
$clave_correcta = "admin123"; // En producción usar una contraseña más segura

// Verificar inicio de sesión
$logueado = false;
if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    $logueado = true;
}

// Procesar formulario de login
if (isset($_POST['login'])) {
    $usuario = isset($_POST['usuario']) ? $_POST['usuario'] : '';
    $clave = isset($_POST['clave']) ? $_POST['clave'] : '';
    
    if ($usuario === $usuario_correcto && $clave === $clave_correcta) {
        $_SESSION['logueado'] = true;
        $logueado = true;
    } else {
        $error_login = "Usuario o contraseña incorrectos";
    }
}

// Procesar cierre de sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Catálogo de Recursos Hidráulicos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
        }
        .sidebar .nav-link:hover {
            color: rgba(255,255,255,1);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(0,0,0,.25);
        }
        .main-content {
            padding: 20px;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .table-container {
            margin-top: 20px;
            overflow-x: auto;
        }
        .btn-action {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<?php if ($logueado): ?>
    <!-- Interfaz de administración -->
    <div class="container-fluid">
        <div class="row">
            <!-- Barra lateral -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3 text-center">
                    <h4>Panel Admin</h4>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" data-section="dashboard">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-section="textos">
                            <i class="fas fa-align-left mr-2"></i> Editar Textos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-section="tablas">
                            <i class="fas fa-table mr-2"></i> Editar Tablas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-section="mapas">
                            <i class="fas fa-map mr-2"></i> Editar Mapas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-section="settings">
                            <i class="fas fa-cog mr-2"></i> Configuración
                        </a>
                    </li>
                    <li class="nav-item mt-5">
                        <a class="nav-link text-danger" href="?logout=1">
                            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Contenido principal -->
            <div class="col-md-10 main-content">
                <!-- Dashboard -->
                <div id="dashboard" class="content-section">
                    <h2>Dashboard</h2>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card text-white bg-primary mb-3">
                                <div class="card-header">Páginas</div>
                                <div class="card-body">
                                    <h5 class="card-title">15 páginas</h5>
                                    <p class="card-text">Total de páginas en el catálogo</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-white bg-success mb-3">
                                <div class="card-header">Tablas</div>
                                <div class="card-body">
                                    <h5 class="card-title">8 tablas</h5>
                                    <p class="card-text">Total de tablas de datos</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-white bg-info mb-3">
                                <div class="card-header">Mapas</div>
                                <div class="card-body">
                                    <h5 class="card-title">5 mapas</h5>
                                    <p class="card-text">Total de mapas interactivos</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            Actividad reciente
                        </div>
                        <div class="card-body">
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <i class="fas fa-edit text-primary mr-2"></i>
                                    Actualización de página "Hidrología" - 10/05/2025
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-table text-success mr-2"></i>
                                    Edición de tabla "Precipitaciones" - 05/05/2025
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-map text-info mr-2"></i>
                                    Actualización del mapa de cuencas - 01/05/2025
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Editar Textos -->
                <div id="textos" class="content-section" style="display:none;">
                    <h2>Editar Textos</h2>
                    <p class="text-muted">Seleccione la página que desea editar:</p>
                    
                    <div class="form-group">
                        <select class="form-control" id="select-pagina">
                            <option value="">-- Seleccione una página --</option>
                            <option value="index.html">Página principal</option>
                            <option value="caracteristicas-naturales/index.html">Características Naturales</option>
                            <option value="caracteristicas-naturales/caracteristicas-geograficas.html">Características Geográficas</option>
                            <option value="caracteristicas-naturales/clima.html">Clima</option>
                            <option value="recursos-hidricos/index.html">Recursos Hídricos</option>
                            <option value="recursos-hidricos/hidrologia/index.html">Hidrología</option>
                            <!-- Más páginas aquí -->
                        </select>
                    </div>
                    
                    <div id="editor-container" class="mt-4" style="display:none;">
                        <div class="card">
                            <div class="card-header">
                                <span id="pagina-actual">Editando: </span>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="titulo-pagina">Título de la página:</label>
                                    <input type="text" class="form-control" id="titulo-pagina">
                                </div>
                                
                                <div class="form-group">
                                    <label for="editor-texto">Contenido:</label>
                                    <textarea id="editor-texto" class="form-control" rows="10"></textarea>
                                </div>
                                
                                <button id="guardar-texto" class="btn btn-primary">
                                    <i class="fas fa-save mr-2"></i> Guardar cambios
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Editar Tablas -->
                <div id="tablas" class="content-section" style="display:none;">
                    <h2>Editar Tablas</h2>
                    <p class="text-muted">Seleccione la tabla que desea editar:</p>
                    
                    <div class="form-group">
                        <select class="form-control" id="select-tabla">
                            <option value="">-- Seleccione una tabla --</option>
                            <option value="precipitacion">Tabla de Precipitaciones</option>
                            <option value="evaporacion">Tabla de Evaporación</option>
                            <option value="escurrimiento">Tabla de Escurrimiento Superficial</option>
                            <option value="recursos-renovables">Tabla de Recursos Renovables</option>
                            <!-- Más tablas aquí -->
                        </select>
                    </div>
                    
                    <div id="tabla-container" class="table-container mt-4" style="display:none;">
                        <div class="card">
                            <div class="card-header">
                                <span id="tabla-actual">Editando: </span>
                                <button id="add-row" class="btn btn-sm btn-success float-right">
                                    <i class="fas fa-plus"></i> Añadir fila
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="tabla-editable" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Columna 1</th>
                                                <th>Columna 2</th>
                                                <th>Columna 3</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Aquí se cargarán dinámicamente los datos de la tabla -->
                                        </tbody>
                                    </table>
                                </div>
                                
                                <button id="guardar-tabla" class="btn btn-primary mt-3">
                                    <i class="fas fa-save mr-2"></i> Guardar cambios
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Editar Mapas -->
                <div id="mapas" class="content-section" style="display:none;">
                    <h2>Editar Mapas</h2>
                    <p class="text-muted">Seleccione el mapa que desea editar:</p>
                    
                    <div class="form-group">
                        <select class="form-control" id="select-mapa">
                            <option value="">-- Seleccione un mapa --</option>
                            <option value="mapa-general">Mapa General de Santiago de Cuba</option>
                            <option value="mapa-cuencas">Mapa de Cuencas Hidrográficas</option>
                            <option value="mapa-embalses">Mapa de Embalses</option>
                            <option value="mapa-acuiferos">Mapa de Acuíferos</option>
                            <!-- Más mapas aquí -->
                        </select>
                    </div>
                    
                    <div id="mapa-container" class="mt-4" style="display:none;">
                        <div class="card">
                            <div class="card-header">
                                <span id="mapa-actual">Editando: </span>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="titulo-mapa">Título del mapa:</label>
                                    <input type="text" class="form-control" id="titulo-mapa">
                                </div>
                                
                                <div class="form-group">
                                    <label for="descripcion-mapa">Descripción:</label>
                                    <textarea id="descripcion-mapa" class="form-control" rows="3"></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label>Imagen actual:</label>
                                    <div class="border p-2 mb-3">
                                        <img id="preview-mapa" src="" alt="Vista previa del mapa" style="max-width: 100%;">
                                    </div>
                                    
                                    <label for="nuevo-mapa">Subir nueva imagen:</label>
                                    <input type="file" class="form-control-file" id="nuevo-mapa">
                                </div>
                                
                                <button id="guardar-mapa" class="btn btn-primary">
                                    <i class="fas fa-save mr-2"></i> Guardar cambios
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Configuración -->
                <div id="settings" class="content-section" style="display:none;">
                    <h2>Configuración</h2>
                    
                    <div class="card">
                        <div class="card-header">
                            Cambiar contraseña
                        </div>
                        <div class="card-body">
                            <form id="cambiar-clave">
                                <div class="form-group">
                                    <label for="clave-actual">Contraseña actual:</label>
                                    <input type="password" class="form-control" id="clave-actual" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="clave-nueva">Nueva contraseña:</label>
                                    <input type="password" class="form-control" id="clave-nueva" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="clave-confirmar">Confirmar nueva contraseña:</label>
                                    <input type="password" class="form-control" id="clave-confirmar" required>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            Opciones generales
                        </div>
                        <div class="card-body">
                            <form id="opciones-generales">
                                <div class="form-group">
                                    <label for="titulo-sitio">Título del sitio:</label>
                                    <input type="text" class="form-control" id="titulo-sitio" value="Catálogo de los Recursos Hidráulicos - Santiago de Cuba">
                                </div>
                                
                                <div class="form-group">
                                    <label for="footer-copyright">Texto de copyright:</label>
                                    <input type="text" class="form-control" id="footer-copyright" value="© 2025 - Catálogo de los Recursos Hidráulicos de Santiago de Cuba">
                                </div>
                                
                                <div class="form-group">
                                    <label for="datos-contacto">Datos de contacto:</label>
                                    <textarea class="form-control" id="datos-contacto" rows="3">Dirección: Ave. America Micro7
Teléfono: +5359998199
Email: delegacion.stg@hidro.gob.cu</textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Formulario de login -->
    <div class="login-container">
        <h2 class="text-center mb-4">Panel de Administración</h2>
        
        <?php if (isset($error_login)): ?>
            <div class="alert alert-danger">
                <?php echo $error_login; ?>
            </div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="form-group">
                <label for="usuario">Usuario:</label>
                <input type="text" class="form-control" id="usuario" name="usuario" required>
            </div>
            
            <div class="form-group">
                <label for="clave">Contraseña:</label>
                <input type="password" class="form-control" id="clave" name="clave" required>
            </div>
            
            <button type="submit" name="login" class="btn btn-primary btn-block">Iniciar sesión</button>
        </form>
    </div>
<?php endif; ?>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js"></script>
<script>
$(document).ready(function() {
    // Navegación entre secciones
    $('.sidebar .nav-link').click(function(e) {
        e.preventDefault();
        
        // Ocultar todas las secciones
        $('.content-section').hide();
        
        // Mostrar la sección seleccionada
        var section = $(this).data('section');
        $('#' + section).show();
        
        // Actualizar menú activo
        $('.sidebar .nav-link').removeClass('active');
        $(this).addClass('active');
    });
    
    // Inicializar TinyMCE para el editor de texto
    if ($('#editor-texto').length) {
        tinymce.init({
            selector: '#editor-texto',
            height: 400,
            menubar: false,
            plugins: [
                'advlist autolink lists link image charmap print preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table paste code help wordcount'
            ],
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
        });
    }
    
    // Mostrar editor al seleccionar página
    $('#select-pagina').change(function() {
        var pagina = $(this).val();
        if (pagina) {
            $('#pagina-actual').text('Editando: ' + pagina);
            $('#editor-container').show();
            
            // Aquí iría el código para cargar el contenido real de la página
            // Por ahora usamos datos ficticios para demostración
            if (pagina === 'index.html') {
                $('#titulo-pagina').val('Catálogo de los Recursos Hidráulicos - Santiago de Cuba');
                tinymce.get('editor-texto').setContent('<p>Esta herramienta interactiva le permite explorar en detalle los recursos hídricos de la provincia Santiago de Cuba, junto con información relevante sobre sus características naturales y socio-económicas.</p><p>Navegue a través del menú superior para acceder a información detallada, mapas, gráficos y tablas sobre los diferentes aspectos relacionados con los recursos hidráulicos de la provincia.</p>');
            } else {
                $('#titulo-pagina').val('Título de ejemplo');
                tinymce.get('editor-texto').setContent('<p>Contenido de ejemplo para la página ' + pagina + '</p>');
            }
        } else {
            $('#editor-container').hide();
        }
    });
    
    // Mostrar tabla al seleccionar
    $('#select-tabla').change(function() {
        var tabla = $(this).val();
        if (tabla) {
            $('#tabla-actual').text('Editando: Tabla de ' + tabla);
            $('#tabla-container').show();
            
            // Aquí iría el código para cargar los datos reales de la tabla
            // Por ahora usamos datos ficticios para demostración
            var tablaHTML = '';
            
            if (tabla === 'precipitacion') {
                // Ejemplo de datos para tabla de precipitación
                for (var i = 1; i <= 5; i++) {
                    tablaHTML += '<tr>';
                    tablaHTML += '<td contenteditable="true">Estación ' + i + '</td>';
                    tablaHTML += '<td contenteditable="true">' + (Math.random() * 1000).toFixed(2) + ' mm</td>';
                    tablaHTML += '<td contenteditable="true">' + (2020 + i) + '</td>';
                    tablaHTML += '<td><button class="btn btn-sm btn-danger delete-row"><i class="fas fa-trash"></i></button></td>';
                    tablaHTML += '</tr>';
                }
            } else {
                // Datos de ejemplo genéricos
                for (var i = 1; i <= 3; i++) {
                    tablaHTML += '<tr>';
                    tablaHTML += '<td contenteditable="true">Dato ' + i + '</td>';
                    tablaHTML += '<td contenteditable="true">Valor ' + i + '</td>';
                    tablaHTML += '<td contenteditable="true">Extra ' + i + '</td>';
                    tablaHTML += '<td><button class="btn btn-sm btn-danger delete-row"><i class="fas fa-trash"></i></button></td>';
                    tablaHTML += '</tr>';
                }
            }
            
            $('#tabla-editable tbody').html(tablaHTML);
        } else {
            $('#tabla-container').hide();
        }
    });
    
    // Mostrar mapa al seleccionar
    $('#select-mapa').change(function() {
        var mapa = $(this).val();
        if (mapa) {
            $('#mapa-actual').text('Editando: ' + mapa);
            $('#mapa-container').show();
            
            // Aquí iría el código para cargar los datos reales del mapa
            // Por ahora usamos datos ficticios para demostración
            if (mapa === 'mapa-general') {
                $('#titulo-mapa').val('Mapa General de Santiago de Cuba');
                $('#descripcion-mapa').val('Mapa general que muestra los principales accidentes geográficos de la provincia.');
                $('#preview-mapa').attr('src', '../img/mapa-santiago.jpg');
            } else {
                $('#titulo-mapa').val('Título de ejemplo para ' + mapa);
                $('#descripcion-mapa').val('Descripción de ejemplo para ' + mapa);
                $('#preview-mapa').attr('src', '../img/mapa-placeholder.png');
            }
        } else {
            $('#mapa-container').hide();
        }
    });
    
    // Añadir fila a la tabla
    $('#add-row').click(function() {
        var newRow = '<tr>';
        newRow += '<td contenteditable="true">Nuevo dato</td>';
        newRow += '<td contenteditable="true">Nuevo valor</td>';
        newRow += '<td contenteditable="true">Nuevo extra</td>';
        newRow += '<td><button class="btn btn-sm btn-danger delete-row"><i class="fas fa-trash"></i></button></td>';
        newRow += '</tr>';
        
        $('#tabla-editable tbody').append(newRow);
    });
    
    // Eliminar fila de la tabla
    $(document).on('click', '.delete-row', function() {
        $(this).closest('tr').remove();
    });
    
    // Guardar cambios en texto
    $('#guardar-texto').click(function() {
        alert('Cambios guardados (simulación)');
        // Aquí iría el código para guardar los cambios realmente
    });
    
    // Guardar cambios en tabla
    $('#guardar-tabla').click(function() {
        alert('Tabla guardada (simulación)');
        // Aquí iría el código para guardar los cambios realmente
    });
    
    // Guardar cambios en mapa
    $('#guardar-mapa').click(function() {
        alert('Mapa actualizado (simulación)');
        // Aquí iría el código para guardar los cambios realmente
    });
    
    // Formulario de cambio de contraseña
    $('#cambiar-clave').submit(function(e) {
        e.preventDefault();
        
        var claveActual = $('#clave-actual').val();
        var claveNueva = $('#clave-nueva').val();
        var claveConfirmar = $('#clave-confirmar').val();
        
        if (claveNueva !== claveConfirmar) {
            alert('Las contraseñas no coinciden');
            return;
        }
        
        alert('Contraseña cambiada (simulación)');
        this.reset();
    });
    
    // Formulario de opciones generales
    $('#opciones-generales').submit(function(e) {
        e.preventDefault();
        alert('Opciones guardadas (simulación)');
    });
});
</script>
</body>
</html>