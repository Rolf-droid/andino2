<?php
namespace App\Helpers;

class UploadHelper {
    const MAX_FILE_SIZE = 5242880; // 5MB
    const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    const UPLOAD_DIR = __DIR__ . '/../../public/uploads/';
    
    public static function upload($file, $page = 'general', $section = '') {
        // Validar error
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Error al subir archivo'];
        }
        
        // Validar tamaño
        if ($file['size'] > self::MAX_FILE_SIZE) {
            return ['success' => false, 'message' => 'Archivo muy grande (máx 5MB)'];
        }
        
        // Validar extensión
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS)) {
            return ['success' => false, 'message' => 'Formato no permitido. Use: jpg, jpeg, png, gif o webp'];
        }
        
        // Crear directorio
        $uploadPath = self::UPLOAD_DIR . $page . '/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        
        // Generar nombre único
        $filename = uniqid() . '_' . time() . '.' . $ext;
        $filepath = $uploadPath . $filename;
        
        // Mover archivo
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $url = 'uploads/' . $page . '/' . $filename;
            return [
                'success' => true,
                'url' => $url,
                'filename' => $filename,
                'message' => 'Imagen subida correctamente'
            ];
        }
        
        return ['success' => false, 'message' => 'Error al guardar archivo'];
    }
    
    public static function delete($filepath) {
        $fullPath = self::UPLOAD_DIR . $filepath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }
}
