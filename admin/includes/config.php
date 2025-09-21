<?php
// Configuración general
define('SITE_ROOT', dirname(dirname(dirname(__FILE__))));
define('ADMIN_ROOT', dirname(dirname(__FILE__)));

// Datos de acceso (en un entorno real, esto debería estar en un archivo fuera del directorio web)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');

// Configuración de rutas
define('SITE_URL', '/WEB CATALOGO');
define('ADMIN_URL', SITE_URL . '/admin');

// Iniciar la sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Función para verificar si el usuario está logueado
function is_logged_in() {
    return isset($_SESSION['logueado']) && $_SESSION['logueado'] === true;
}

// Función para redirigir si no está logueado
function check_login() {
    if (!is_logged_in()) {
        header('Location: index.php');
        exit;
    }
}

// Función para mostrar mensajes de alerta
function show_alert($message, $type = 'success') {
    $_SESSION['alert'] = [
        'message' => $message,
        'type' => $type
    ];
}

// Función para obtener y limpiar mensajes de alerta
function get_alert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}
