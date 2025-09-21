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
    case 'get_table':
        // Obtener datos de la tabla
        $table = isset($_POST['table']) ? $_POST['table'] : '';
        if (!$table) {
            echo json_encode(['success' => false, 'message' => 'Tabla no especificada']);
            exit;
        }
        
        $data = read_table_data($table);
        if ($data === false) {
            // Si no existe, devolver una estructura vacía
            echo json_encode([
                'success' => true, 
                'data' => [
                    'headers' => ['Columna 1', 'Columna 2', 'Columna 3'],
                    'rows' => []
                ]
            ]);
            exit;
        }
        
        // Extraer encabezados (primera fila) y datos
        $headers = array_shift($data);
        
        echo json_encode([
            'success' => true, 
            'data' => [
                'headers' => $headers,
                'rows' => $data
            ]
        ]);
        break;
        
    case 'save_table':
        // Guardar datos de la tabla
        $table = isset($_POST['table']) ? $_POST['table'] : '';
        $headers = isset($_POST['headers']) ? $_POST['headers'] : [];
        $rows = isset($_POST['rows']) ? $_POST['rows'] : [];
        
        if (!$table || empty($headers)) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            exit;
        }
        
        // Combinar encabezados y filas
        $data = array_merge([$headers], $rows);
        
        $result = save_table_data($table, $data);
        if (!$result) {
            echo json_encode(['success' => false, 'message' => 'Error al guardar los datos']);
            exit;
        }
        
        echo json_encode(['success' => true, 'message' => 'Datos guardados correctamente']);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Acción desconocida']);
        break;
}
