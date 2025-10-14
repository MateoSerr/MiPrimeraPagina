<?php
session_start();
require_once '../config/database.php';

// Verificar que es impresor
$isImpresor = (
    (isset($_SESSION['role']) && $_SESSION['role'] === 'impresor') ||
    (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'impresor')
);

if (!$isImpresor) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cotizacionId = $_POST['cotizacion_id'] ?? null;
    $nuevoEstado = $_POST['estado'] ?? null;
    
    if (!$cotizacionId || !$nuevoEstado) {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
        exit;
    }
    
    try {
        $db = Database::getInstance();
        $connection = $db->getConnection();
        
        // Verificar que la cotización está asignada al impresor
        $stmt = $connection->prepare("
            SELECT id FROM cotizaciones 
            WHERE id = ? AND impresor_id = ?
        ");
        $stmt->execute([$cotizacionId, $_SESSION['user_id']]);
        
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Cotización no encontrada o no asignada']);
            exit;
        }
        
        // Actualizar estado de la cotización
        $updateStmt = $connection->prepare("
            UPDATE cotizaciones 
            SET estado = ?, fecha_respuesta = NOW() 
            WHERE id = ?
        ");
        
        if ($updateStmt->execute([$nuevoEstado, $cotizacionId])) {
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



