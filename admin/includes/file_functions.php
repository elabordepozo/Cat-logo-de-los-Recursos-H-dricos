<?php
require_once 'config.php';

/**
 * Lee el contenido de un archivo HTML
 * 
 * @param string $file_path Ruta del archivo
 * @return array|bool Array con título y contenido, o false si hay error
 */
function read_html_file($file_path) {
    // Verificar que la ruta está dentro del directorio permitido
    $full_path = SITE_ROOT . '/' . $file_path;
    if (!file_exists($full_path)) {
        return false;
    }
    
    $content = file_get_contents($full_path);
    if ($content === false) {
        return false;
    }
    
    // Extraer el título
    $title = '';
    if (preg_match('/<title>(.*?)<\/title>/s', $content, $matches)) {
        $title = $matches[1];
    }
    
    // Extraer el contenido principal
    $main_content = '';
    if (preg_match('/<main[^>]*>(.*?)<\/main>/s', $content, $matches)) {
        $main_content = $matches[1];
    }
    
    return [
        'title' => $title,
        'content' => $main_content,
        'full_content' => $content
    ];
}

/**
 * Guarda cambios en un archivo HTML
 * 
 * @param string $file_path Ruta del archivo
 * @param string $title Nuevo título
 * @param string $content Nuevo contenido para el main
 * @return bool Éxito o fallo
 */
function save_html_file($file_path, $title, $content) {
    $full_path = SITE_ROOT . '/' . $file_path;
    
    // Verificar que la ruta está dentro del directorio permitido
    if (!file_exists($full_path)) {
        return false;
    }
    
    $file_content = file_get_contents($full_path);
    if ($file_content === false) {
        return false;
    }
    
    // Actualizar el título
    $file_content = preg_replace('/<title>(.*?)<\/title>/s', '<title>' . $title . '</title>', $file_content);
    
    // Actualizar el contenido principal
    $file_content = preg_replace('/<main[^>]*>(.*?)<\/main>/s', '<main>' . $content . '</main>', $file_content);
    
    // Guardar el archivo
    return file_put_contents($full_path, $file_content) !== false;
}

/**
 * Obtiene una lista de archivos HTML en un directorio y subdirectorios
 * 
 * @param string $dir Directorio a escanear
 * @return array Lista de archivos
 */
function get_html_files($dir = '') {
    $result = [];
    $base_dir = SITE_ROOT . '/' . $dir;
    $items = scandir($base_dir);
    
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') continue;
        
        $path = $dir . '/' . $item;
        $full_path = SITE_ROOT . '/' . $path;
        
        if (is_dir($full_path)) {
            // Es un directorio, escanear recursivamente
            $sub_files = get_html_files($path);
            $result = array_merge($result, $sub_files);
        } elseif (pathinfo($full_path, PATHINFO_EXTENSION) == 'html') {
            // Es un archivo HTML
            $rel_path = ltrim($path, '/');
            $result[] = $rel_path;
        }
    }
    
    return $result;
}

/**
 * Guarda datos de tabla en un archivo CSV
 * 
 * @param string $table_name Nombre de la tabla
 * @param array $data Datos a guardar
 * @return bool Éxito o fallo
 */
function save_table_data($table_name, $data) {
    $file_path = SITE_ROOT . '/data/' . $table_name . '.csv';
    
    // Asegurarse de que el directorio existe
    $dir = dirname($file_path);
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
    
    // Abrir el archivo para escritura
    $handle = fopen($file_path, 'w');
    if ($handle === false) {
        return false;
    }
    
    // Escribir los datos
    foreach ($data as $row) {
        fputcsv($handle, $row);
    }
    
    fclose($handle);
    return true;
}

/**
 * Lee datos de tabla desde un archivo CSV
 * 
 * @param string $table_name Nombre de la tabla
 * @return array|bool Datos de la tabla o false si hay error
 */
function read_table_data($table_name) {
    $file_path = SITE_ROOT . '/data/' . $table_name . '.csv';
    
    if (!file_exists($file_path)) {
        return false;
    }
    
    $data = [];
    $handle = fopen($file_path, 'r');
    
    if ($handle !== false) {
        while (($row = fgetcsv($handle)) !== false) {
            $data[] = $row;
        }
        fclose($handle);
    }
    
    return $data;
}

/**
 * Sube una imagen al servidor
 * 
 * @param array $file Datos del archivo subido
 * @param string $destination Directorio destino (relativo a SITE_ROOT)
 * @return string|bool Ruta relativa de la imagen o false si hay error
 */
function upload_image($file, $destination) {
    // Verificar errores
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Crear directorio si no existe
    $upload_dir = SITE_ROOT . '/' . $destination;
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Generar nombre de archivo único
    $filename = basename($file['name']);
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $new_name = uniqid() . '.' . $ext;
    $upload_path = $upload_dir . '/' . $new_name;
    
    // Mover el archivo
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        return $destination . '/' . $new_name;
    }
    
    return false;
}

/**
 * Guarda la configuración del sitio en un archivo JSON
 * 
 * @param array $config Configuración a guardar
 * @return bool Éxito o fallo
 */
function save_site_config($config) {
    $file_path = ADMIN_ROOT . '/data/site_config.json';
    
    // Asegurarse de que el directorio existe
    $dir = dirname($file_path);
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
    
    return file_put_contents($file_path, json_encode($config, JSON_PRETTY_PRINT)) !== false;
}

/**
 * Lee la configuración del sitio desde un archivo JSON
 * 
 * @return array Configuración del sitio
 */
function read_site_config() {
    $file_path = ADMIN_ROOT . '/data/site_config.json';
    
    if (!file_exists($file_path)) {
        // Valores por defecto
        return [
            'site_title' => 'Catálogo de los Recursos Hidráulicos - Santiago de Cuba',
            'footer_copyright' => '© ' . date('Y') . ' - Catálogo de los Recursos Hidráulicos de Santiago de Cuba',
            'contact_data' => "Dirección: Ave. America Micro7\nTeléfono: +5359998199\nEmail: delegacion.stg@hidro.gob.cu"
        ];
    }
    
    $content = file_get_contents($file_path);
    return json_decode($content, true);
}

/**
 * Cambia la contraseña del administrador
 * 
 * @param string $old_pass Contraseña actual
 * @param string $new_pass Nueva contraseña
 * @return bool Éxito o fallo
 */
function change_admin_password($old_pass, $new_pass) {
    if ($old_pass !== ADMIN_PASS) {
        return false;
    }
    
    $config_file = ADMIN_ROOT . '/includes/config.php';
    $content = file_get_contents($config_file);
    
    // Reemplazar la contraseña
    $content = preg_replace(
        "/define\('ADMIN_PASS', '.*?'\);/",
        "define('ADMIN_PASS', '$new_pass');",
        $content
    );
    
    return file_put_contents($config_file, $content) !== false;
}
