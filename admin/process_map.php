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

// Crear directorio de datos si no existe
$data_dir = SITE_ROOT . '/data';
if (!file_exists($data_dir)) {
    mkdir($data_dir, 0755, true);
}

$maps_data_file = $data_dir . '/maps.json';

// Inicializar el archivo de datos de mapas si no existe
if (!file_exists($maps_data_file)) {
    $initial_data = [
        'mapa-general' => [
            'title' => 'Mapa General de Santiago de Cuba',
            'description' => 'Mapa general que muestra los principales accidentes geográficos de la provincia.',
            'image' => 'img/mapa-santiago.jpg'
        ],
        'mapa-cuencas' => [
            'title' => 'Mapa de Cuencas Hidrográficas',
            'description' => 'Mapa que muestra las principales cuencas hidrográficas de la provincia.',
            'image' => 'img/mapa-placeholder.png'
        ],
        'mapa-embalses' => [
            'title' => 'Mapa de Embalses',
            'description' => 'Localización y características de los embalses de la provincia.',
            'image' => 'img/mapa-placeholder.png'
        ],
        'mapa-acuiferos' => [
            'title' => 'Mapa de Acuíferos',
            'description' => 'Distribución de los principales acuíferos en Santiago de Cuba.',
            'image' => 'img/mapa-placeholder.png'
        ]
    ];
    
    file_put_contents($maps_data_file, json_encode($initial_data, JSON_PRETTY_PRINT));
}

// Procesar solicitud
$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'get_maps':
        // Obtener lista de mapas
        if (!file_exists($maps_data_file)) {
            echo json_encode(['success' => false, 'message' => 'Error al leer los datos de mapas']);
            exit;
        }
        
        $maps_data = json_decode(file_get_contents($maps_data_file), true);
        echo json_encode(['success' => true, 'data' => $maps_data]);
        break;
        
    case 'get_map':
        // Obtener datos de un mapa específico
        $map_id = isset($_POST['map_id']) ? $_POST['map_id'] : '';
        
        if (!$map_id) {
            echo json_encode(['success' => false, 'message' => 'ID de mapa no especificado']);
            exit;
        }
        
        if (!file_exists($maps_data_file)) {
            echo json_encode(['success' => false, 'message' => 'Error al leer los datos de mapas']);
            exit;
        }
        
        $maps_data = json_decode(file_get_contents($maps_data_file), true);
        
        if (!isset($maps_data[$map_id])) {
            echo json_encode(['success' => false, 'message' => 'Mapa no encontrado']);
            exit;
        }
        
        echo json_encode(['success' => true, 'data' => $maps_data[$map_id]]);
        break;
        
    case 'save_map':
        // Guardar datos de un mapa
        $map_id = isset($_POST['map_id']) ? $_POST['map_id'] : '';
        $title = isset($_POST['title']) ? $_POST['title'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';
        
        if (!$map_id || !$title) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            exit;
        }
        
        if (!file_exists($maps_data_file)) {
            echo json_encode(['success' => false, 'message' => 'Error al leer los datos de mapas']);
            exit;
        }
        
        $maps_data = json_decode(file_get_contents($maps_data_file), true);
        
        // Verificar si existe el mapa
        if (!isset($maps_data[$map_id])) {
            $maps_data[$map_id] = [
                'title' => $title,
                'description' => $description,
                'image' => 'img/mapa-placeholder.png'
            ];
        } else {
            $maps_data[$map_id]['title'] = $title;
            $maps_data[$map_id]['description'] = $description;
        }
        
        // Procesar imagen si se ha subido
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image_path = upload_image($_FILES['image'], 'img/mapas');
            if ($image_path) {
                $maps_data[$map_id]['image'] = $image_path;
            }
        }
        
        // Guardar cambios
        $result = file_put_contents($maps_data_file, json_encode($maps_data, JSON_PRETTY_PRINT));
        
        if ($result === false) {
            echo json_encode(['success' => false, 'message' => 'Error al guardar los datos']);
            exit;
        }
        
        echo json_encode(['success' => true, 'message' => 'Mapa guardado correctamente']);
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Acción desconocida']);
        break;
}
