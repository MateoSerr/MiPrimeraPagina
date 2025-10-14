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

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $productId = intval($input['product_id'] ?? 0);
    $newStock = intval($input['stock'] ?? 0);
    
    if ($productId <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de producto inválido']);
        exit;
    }
    
    if ($newStock < 0) {
        echo json_encode(['success' => false, 'message' => 'El stock no puede ser negativo']);
        exit;
    }
    
    $db = getDB();
    
    // Actualizar stock
    $stmt = $db->prepare("UPDATE products SET stock = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$newStock, $productId]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Stock actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>





