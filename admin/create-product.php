<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar sesión de admin
if (!isset($_SESSION['admin_logged_in']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Configurar para JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $db = getDB();
    
    // Validar datos básicos
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'El nombre es requerido';
    if ($price <= 0) $errors[] = 'El precio debe ser mayor a 0';
    if ($stock < 0) $errors[] = 'El stock no puede ser negativo';
    if ($category_id <= 0) $errors[] = 'Debe seleccionar una categoría';
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
        exit;
    }
    
    // Manejar imagen
    $imageFileName = null;
    
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
        $uploadDir = '../assets/images/';
        
        // Verificar si el directorio existe, si no crearlo
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $uploadFile = $_FILES['product_image'];
        $imageFileType = strtolower(pathinfo($uploadFile['name'], PATHINFO_EXTENSION));
        
        // Validar tipo de archivo
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
        if (!in_array($imageFileType, $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido. Use JPG, PNG, GIF, SVG o WebP.']);
            exit;
        }
        
        // Validar tamaño (2MB máximo)
        if ($uploadFile['size'] > 2 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'El archivo es demasiado grande. Máximo 2MB.']);
            exit;
        }
        
        // Generar nombre único para la imagen
        $timestamp = date('Ymd_His');
        $imageFileName = 'product_' . $timestamp . '_' . uniqid() . '.' . $imageFileType;
        $uploadPath = $uploadDir . $imageFileName;
        
        // Mover el archivo
        if (!move_uploaded_file($uploadFile['tmp_name'], $uploadPath)) {
            echo json_encode(['success' => false, 'message' => 'Error al subir la imagen']);
            exit;
        }
    }
    
    // Insertar producto en la base de datos
    $stmt = $db->prepare("
        INSERT INTO products (name, description, price, stock, category_id, image, status, featured, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, 'active', 0, NOW(), NOW())
    ");
    
    $stmt->execute([$name, $description, $price, $stock, $category_id, $imageFileName]);
    
    $productId = $db->lastInsertId();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Producto creado exitosamente',
        'product_id' => $productId,
        'image' => $imageFileName
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>

