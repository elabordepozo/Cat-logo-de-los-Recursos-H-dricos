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
    case 'get_page':
        // Obtener contenido de la página
        $page = isset($_POST['page']) ? $_POST['page'] : '';
        if (!$page) {
            echo json_encode(['success' => false, 'message' => 'Página no especificada']);
            exit;
        }
        
        $content = read_html_file($page);
        if ($content === false) {
            echo json_encode(['success' => false, 'message' => 'Error al leer el archivo']);
            exit;
        }
        
        echo json_encode(['success' => true, 'data' => $content]);
        break;
        
    case 'save_page':
        // Guardar cambios en la página
        $page = isset($_POST['page']) ? $_POST['page'] : '';
        $title = isset($_POST['title']) ? $_POST['title'] : '';
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        
        if (!$page || !$title || !$content) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            exit;
        }
        
        $result = save_html_file($page, $title, $content);
        if (!$result) {
            echo json_encode(['success' => false, 'message' => 'Error al guardar los cambios']);
            exit;
        }
        
        echo json_encode(['success' => true, 'message' => 'Cambios guardados correctamente']);
        break;
        
    case 'get_pages':
        // Obtener lista de páginas
        $pages = get_html_files();
        echo json_encode(['success' => true, 'data' => $pages]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Acción desconocida']);
        break;
}
