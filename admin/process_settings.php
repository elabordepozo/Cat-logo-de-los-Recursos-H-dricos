<?php
require_once 'includes/config.php';
require_once 'includes/file_functions.php';

// Verificar que el usuario esté logueado
check_login();

// Verificar que sea una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Procesar solicitud
$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'get_settings':
        // Obtener configuración actual
        $config = read_site_config();
        echo json_encode(['success' => true, 'data' => $config]);
        break;
        
    case 'save_settings':
        // Guardar configuración
        $site_title = isset($_POST['site_title']) ? $_POST['site_title'] : '';
        $footer_copyright = isset($_POST['footer_copyright']) ? $_POST['footer_copyright'] : '';
        $contact_data = isset($_POST['contact_data']) ? $_POST['contact_data'] : '';
        
        if (!$site_title) {
            echo json_encode(['success' => false, 'message' => 'El título del sitio es obligatorio']);
            exit;
        }
        
        $config = [
            'site_title' => $site_title,
            'footer_copyright' => $footer_copyright,
            'contact_data' => $contact_data
        ];
        
        $result = save_site_config($config);
        
        if (!$result) {
            echo json_encode(['success' => false, 'message' => 'Error al guardar la configuración']);
            exit;
        }
        
        echo json_encode(['success' => true, 'message' => 'Configuración guardada correctamente']);
        break;
        
    case 'change_password':
        // Cambiar contraseña
        $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
        $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
        
        if (!$current_password || !$new_password || !$confirm_password) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
            exit;
        }
        
        if ($new_password !== $confirm_password) {
            echo json_encode(['success' => false, 'message' => 'Las contraseñas no coinciden']);
            exit;
        }
        
        $result = change_admin_password($current_password, $new_password);
        
        if (!$result) {
            echo json_encode(['success' => false, 'message' => 'La contraseña actual es incorrecta']);
            exit;
        }
        
        echo json_encode(['success' => true, 'message' => 'Contraseña cambiada correctamente']);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Acción desconocida']);
        break;
}
