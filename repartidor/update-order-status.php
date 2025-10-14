<?php
session_start();
require_once '../config/database.php';

// Verificar que es repartidor
$isRepartidor = (
    (isset($_SESSION['role']) && $_SESSION['role'] === 'repartidor') ||
    (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'repartidor')
);

if (!$isRepartidor) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pedidoId = $_POST['pedido_id'] ?? null;
    $nuevoEstado = $_POST['estado'] ?? null;
    
    if (!$pedidoId || !$nuevoEstado) {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
        exit;
    }
    
    try {
        $db = Database::getInstance();
        $connection = $db->getConnection();
        
        // Verificar que el pedido está asignado al repartidor
        $stmt = $connection->prepare("
            SELECT id FROM pedidos 
            WHERE id = ? AND repartidor_id = ?
        ");
        $stmt->execute([$pedidoId, $_SESSION['user_id']]);
        
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Pedido no encontrado o no asignado']);
            exit;
        }
        
        // Actualizar estado del pedido
        $updateStmt = $connection->prepare("
            UPDATE pedidos 
            SET estado = ?, fecha_entrega = NOW() 
            WHERE id = ?
        ");
        
        if ($updateStmt->execute([$nuevoEstado, $pedidoId])) {
            echo json_encode(['success' => true, 'message' => 'Estado actualizado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar estado']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>



