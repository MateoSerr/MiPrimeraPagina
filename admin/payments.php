<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();

// Verificar sesión de administrador (por ahora simple check)
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Gestión de Pagos';

// Manejar actualización de estado de pago
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        die('Token CSRF inválido');
    }
    
    $orderId = (int)$_POST['order_id'];
    $action = $_POST['action'];
    
    try {
        $db = getDB();
        
        if ($action === 'confirm_payment') {
            $stmt = $db->prepare("UPDATE orders SET payment_status = 'paid', status = 'processing' WHERE id = ?");
            $stmt->execute([$orderId]);
            
            // Obtener información del pedido para enviar email
            $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
            $stmt->execute([$orderId]);
            $order = $stmt->fetch();
            
            // Enviar email de confirmación al cliente
            $subject = "Pago Confirmado - Pedido {$order['order_number']}";
            $message = "
¡Hola! 

Nos complace informarte que hemos confirmado el recibo de tu pago de $" . number_format($order['total_amount'], 2) . " para el pedido {$order['order_number']}.

Tu pedido ha sido actualizado al estado 'PROCESANDO' y comenzaremos a prepararlo inmediatamente.

En las próximas 24 horas recibirás otro email con información de seguimiento cuando tu pedido sea enviado.

¡Gracias por tu compra!

El equipo de " . SITE_NAME . "
            ";
            
            mail($order['customer_email'], $subject, $message, 
                'From: ' . FROM_EMAIL . "\r\n" .
                'Content-Type: text/plain; charset=UTF-8'
            );
            
            $successMessage = 'Pago confirmado y cliente notificado por email.';
            
        } elseif ($action === 'reject_payment') {
            $stmt = $db->prepare("UPDATE orders SET payment_status = 'failed', status = 'cancelled' WHERE id = ?");
            $stmt->execute([$orderId]);
            $successMessage = 'Pago rechazado y pedido cancelado. y pedido cancelado.';
        }
        
    } catch (Exception $e) {
        $errorMessage = 'Error: ' . $e->getMessage();
    }
}

// Obtener órdenes pendientes de verificación
$db = getDB();
$stmt = $db->prepare("
    SELECT o.*, oi.product_name, oi.quantity 
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.payment_status = 'pending_verification'
    ORDER BY o.created_at DESC
");
$stmt->execute();
$pendingOrders = $stmt->fetchAll();

// Agrupar por pedido
$groupedOrders = [];
foreach ($pendingOrders as $order) {
    $orderId = $order['id'];
    if (!isset($groupedOrders[$orderId])) {
        $groupedOrders[$orderId] = $order;
        $groupedOrders[$orderId]['items'] = [];
    }
    $groupedOrders[$orderId]['items'][] = [
        'product_name' => $order['product_name'],
        'quantity' => $order['quantity']
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding: 1rem 0;
            border-bottom: 2px solid #e9ecef;
        }
        
        .admin-title {
            font-size: 2rem;
            color: #2c3e50;
            margin: 0;
        }
        
        .admin-nav {
            display: flex;
            gap: 1rem;
        }
        
        .admin-nav a {
            padding: 0.5rem 1rem;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .admin-nav a:hover {
            background: #0056b3;
        }
        
        .pending-payments {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .pending-header {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: white;
            padding: 1.5rem;
            margin: 0;
        }
        
        .order-card {
            border-bottom: 1px solid #e9ecef;
            padding: 2rem;
        }
        
        .order-card:last-child {
            border-bottom: none;
        }
        
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .order-item {
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
        }
        
        .order-item label {
            font-weight: bold;
            color: #495057;
        }
        
        .order-items {
            background: #fff3cd;
            padding: 1rem;
            border-radius: 5px;
            border-left: 4px solid #ffc107;
            margin-bottom: 1rem;
        }
        
        .order-items h4 {
            margin-bottom: 0.5rem;
            color: #856404;
        }
        
        .payment-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        
        .btn-confirm {
            background: #28a745;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .btn-confirm:hover {
            background: #218838;
        }
        
        .btn-reject {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .btn-reject:hover {
            background: #c82333;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            color: #6c757d;
            font-weight: bold;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">
                <i class="fas fa-university"></i> Gestión de Pagos
            </h1>
            <div class="admin-nav">
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
        
        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $successMessage; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($errorMessage)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $errorMessage; ?>
            </div>
        <?php endif; ?>
        
        <div class="stats-summary">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($groupedOrders); ?></div>
                <div class="stat-label">Pagos Pendientes</div>
            </div>
        </div>
        
        <div class="pending-payments">
            <h2 class="pending-header">
                <i class="fas fa-clock"></i> Pagos Pendientes de Verificación
            </h2>
            
            <?php if (empty($groupedOrders)): ?>
                <div style="padding: 3rem; text-align: center; color: #6c757d;">
                    <i class="fas fa-check-circle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3>¡Excelente!</h3>
                    <p>No hay pagos pendientes de verificación en este momento.</p>
                </div>
            <?php else: ?>
                <?php foreach ($groupedOrders as $order): ?>
                    <div class="order-card">
                        <div class="order-info">
                            <div class="order-item">
                                <label>Número de Pedido:</label>
                                <span style="font-weight: bold; color: #007bff;"><?php echo $order['order_number']; ?></span>
                            </div>
                            <div class="order-item">
                                <label>Cliente:</label>
                                <span><?php echo $order['customer_name']; ?></span>
                            </div>
                            <div class="order-item">
                                <label>Email:</label>
                                <span><?php echo $order['customer_email']; ?></span>
                            </div>
                            <div class="order-item">
                                <label>Teléfono:</label>
                                <span><?php echo $order['customer_phone']; ?></span>
                            </div>
                            <div class="order-item">
                                <label>Total:</label>
                                <span style="font-weight: bold; color: #28a745;"><?php echo formatPrice($order['total_amount']); ?></span>
                            </div>
                            <div class="order-item">
                                <label>Fecha del Pedido:</label>
                                <span><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></span>
                            </div>
                            <div class="order-item">
                                <label>Referencia de Pago:</label>
                                <span style="font-weight: bold;"><?php echo $order['payment_reference'] ?: 'No especificada'; ?></span>
                            </div>
                        </div>
                        
                        <div class="order-items">
                            <h4>Productos Pedidos:</h4>
                            <ul style="margin: 0; padding-left: 1rem;">
                                <?php foreach ($order['items'] as $item): ?>
                                    <li><?php echo $item['product_name']; ?> - Cantidad: <?php echo $item['quantity']; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div style="background: #e3f2fd; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                            <h4 style="margin-bottom: 0.5rem; color: #1976d2;">Dirección de Envío:</h4>
                            <p style="margin: 0;">
                                <?php echo $order['shipping_address'] . ', ' . $order['city'] . ', ' . $order['state'] . ' ' . $order['zip_code']; ?>
                            </p>
                        </div>
                        
                        <div class="payment-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <input type="hidden" name="action" value="confirm_payment">
                                <button type="submit" class="btn-confirm" onclick="return confirm('¿Confirmar pago de $<?php echo number_format($order['total_amount'], 2); ?> para el pedido <?php echo $order['order_number']; ?>?')">
                                    <i class="fas fa-check"></i> Confirmar Pago
                                </button>
                            </form>
                            
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <input type="hidden" name="action" value="reject_payment">
                                <button type="submit" class="btn-reject" onclick="return confirm('¿Estás seguro de rechazar este pago? El pedido será cancelado.')">
                                    <i class="fas fa-times"></i> Rechazar Pago
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
