<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/email-system.php';

// Verificar autenticación de admin
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: payments.php');
    exit;
}

$orderNumber = sanitizeInput($_POST['order_number'] ?? '');
$action = sanitizeInput($_POST['action'] ?? ''); // 'accept' o 'reject'

if (empty($orderNumber) || !in_array($action, ['accept', 'reject'])) {
    header('Location: payments.php?error=invalid_request');
    exit;
}

$db = getDB();

// Obtener información de la orden
$stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$orderNumber]);
$orderData = $stmt->fetch();

if (!$orderData) {
    header('Location: payments.php?error=order_not_found');
    exit;
}

try {
    if ($action === 'accept') {
        // Marcar el pago como verificado y cambiar estado
        $stmt = $db->prepare("
            UPDATE orders 
            SET status = 'paid', 
                payment_status = 'paid',
                updated_at = NOW(),
                note = CONCAT(COALESCE(note, ''), ' | Pago verificado el ', NOW())
            WHERE order_number = ?
        ");
        $stmt->execute([$orderNumber]);
        
        // Re-actualizar $orderData con los nuevos datos
        $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
        $stmt->execute([$orderNumber]);
        $orderData = $stmt->fetch();
        
        // Enviar emails de confirmación de pago verificado
        EmailSystem::sendPaymentVerifiedClient($orderData);
        EmailSystem::sendPaymentVerifiedAdmin($orderData);
        
        $successMessage = "Pago del pedido #{$orderNumber} verificado exitosamente. Se han enviado las notificaciones.";
        
    } else if ($action === 'reject') {
        // Pueden agregarse más acciones para pago rechazado
        $reason = sanitizeInput($_POST['rejection_reason'] ?? 'No especificado');
        
        $stmt = $db->prepare("
            UPDATE orders 
            SET status = 'cancelled', 
                payment_status = 'failed',
                updated_at = NOW(),
                note = CONCAT(COALESCE(note, ''), ' | Pago rechazado: ', ?, ' el ', NOW())
            WHERE order_number = ?
        ");
        $stmt->execute([$reason, $orderNumber]);
        
        $successMessage = "Pago del pedido #{$orderNumber} marcado como rechazado.";
    }
    
    // Redirigir con mensaje de éxito
    header('Location: payments.php?success=' . urlencode($successMessage));
    exit;
    
} catch (Exception $e) {
    header('Location: payments.php?error=' . urlencode('Error al procesar la verificación: ' . $e->getMessage()));
    exit;
}
?>





