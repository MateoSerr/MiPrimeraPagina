<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar sesión de administrador
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: payments-oxxo.php?error=Método no permitido');
    exit;
}

// Obtener datos del formulario
$orderNumber = $_POST['order_number'] ?? '';
$action = $_POST['action'] ?? '';
$confirmAction = $_POST['confirm_action'] ?? '';

// Validar acción
if (empty($confirmAction) || !in_array($confirmAction, ['delete', 'delete_all', 'delete_pending'])) {
    header('Location: payments-oxxo.php?error=Acción inválida');
    exit;
}

try {
    $db = getDB();
    
    // Iniciar transacción para eliminar en cascada
    $db->beginTransaction();
    $deletedCount = 0;
    
    try {
        if ($confirmAction === 'delete') {
            // Eliminar pedido individual
            $stmt = $db->prepare("SELECT id, order_number FROM orders WHERE order_number = ? AND payment_method = 'oxxo_deposit'");
            $stmt->execute([$orderNumber]);
            $order = $stmt->fetch();
            
            if (!$order) {
                header('Location: payments-oxxo.php?error=Pedido no encontrado');
                exit;
            }
            
            // Eliminar items del pedido primero (por la foreign key)
            $stmt = $db->prepare("DELETE FROM order_items WHERE order_id = ?");
            $stmt->execute([$order['id']]);
            
            // Eliminar el pedido
            $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
            $stmt->execute([$order['id']]);
            
            $deletedCount = 1;
            $message = "Pedido " . $order['order_number'] . " eliminado exitosamente";
            
        } elseif ($confirmAction === 'delete_all') {
            // Eliminar TODOS los pedidos OXXO
            $stmt = $db->prepare("SELECT id FROM orders WHERE payment_method = 'oxxo_deposit'");
            $stmt->execute();
            $allOrders = $stmt->fetchAll();
            
            foreach ($allOrders as $order) {
                // Eliminar items del pedido
                $stmt = $db->prepare("DELETE FROM order_items WHERE order_id = ?");
                $stmt->execute([$order['id']]);
                
                // Eliminar el pedido
                $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
                $stmt->execute([$order['id']]);
                
                $deletedCount++;
            }
            
            $message = $deletedCount . " pedidos OXXO eliminados completamente";
            
        } elseif ($confirmAction === 'delete_pending') {
            // Eliminar solo los pendientes
            $stmt = $db->prepare("SELECT id FROM orders WHERE payment_method = 'oxxo_deposit' AND status = 'pending'");
            $stmt->execute();
            $pendingOrders = $stmt->fetchAll();
            
            foreach ($pendingOrders as $order) {
                // Eliminar items del pedido
                $stmt = $db->prepare("DELETE FROM order_items WHERE order_id = ?");
                $stmt->execute([$order['id']]);
                
                // Eliminar el pedido
                $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
                $stmt->execute([$order['id']]);
                
                $deletedCount++;
            }
            
            $message = $deletedCount . " pedidos pendientes limpiados exitosamente";
        }
        
        // Confirmar transacción
        $db->commit();
        
        // Redirigir con mensaje de éxito
        header('Location: payments-oxxo.php?success=' . urlencode($message));
        exit;
        
    } catch (Exception $e) {
        // Rollback en caso de error
        $db->rollBack();
        throw $e;
    }
    
} catch (Exception $e) {
    header('Location: payments-oxxo.php?error=Error al eliminar pedido: ' . urlencode($e->getMessage()));
    exit;
}
?>
