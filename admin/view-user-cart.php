<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();

// Verificar sesión de administrador
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Ver Carrito de Usuario';

// Obtener ID de usuario desde la URL
$userId = $_GET['user_id'] ?? null;
$orderId = $_GET['order_id'] ?? null;

if (!$userId && !$orderId) {
    header('Location: payments-oxxo.php?error=ID de usuario o pedido requerido');
    exit;
}

try {
    $db = getDB();
    
    // Si tenemos orderId, buscar el usuario asociado
    if ($orderId) {
        $stmt = $db->prepare("SELECT user_id, customer_name, customer_email FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        
        if ($order) {
            $userId = $order['user_id'];
            $userName = $order['customer_name'];
            $userEmail = $order['customer_email'];
        }
    }
    
    // Obtener información del usuario
    if ($userId) {
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
    }
    
    // Obtener pedidos del usuario
    $stmt = $db->prepare("
        SELECT o.*, 
               COUNT(oi.id) as item_count,
               GROUP_CONCAT(oi.product_name SEPARATOR ', ') as products_summary
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$userId]);
    $userOrders = $stmt->fetchAll();
    
    // Si hay orderId específico, obtener los items de ese pedido
    $currentOrderItems = [];
    if ($orderId) {
        $stmt = $db->prepare("
            SELECT oi.*, p.image as product_image
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        $currentOrderItems = $stmt->fetchAll();
    }

} catch (Exception $e) {
    header('Location: payments-oxxo.php?error=Error al cargar datos: ' . urlencode($e->getMessage()));
    exit;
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
        .cart-container { margin: 2rem auto; max-width: 1200px; padding: 1rem; }
        .cart-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem; border-radius: 12px; color: white; margin-bottom: 2rem; }
        .cart-items { display: grid; gap: 1rem; margin-bottom: 2rem; }
        .cart-item { background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: flex; gap: 1rem; align-items: center; }
        .item-image img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
        .item-info { flex: 1; }
        .item-price { font-size: 1.5rem; font-weight: bold; color: #28a745; }
        .back-btn { background: #6c757d; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 6px; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; }
        .user-info { background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .no-items { text-align: center; padding: 3rem; color: #6c757d; }
    </style>
</head>
<body>
    <div class="cart-container">
        <a href="payments-oxxo.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Volver a Pagos OXXO
        </a>
        
        <div class="cart-header">
            <h1><i class="fas fa-shopping-cart"></i> Carrito del Usuario</h1>
            <?php if ($user): ?>
                <p><strong><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></strong></p>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
                <p>ID de Usuario: <?php echo $user['id']; ?></p>
            <?php else: ?>
                <p>Usuario: <?php echo htmlspecialchars($userName ?? 'Desconocido'); ?></p>
                <p>Email: <?php echo htmlspecialchars($userEmail ?? ''); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="user-info">
            <h3><i class="fas fa-history"></i> Historial de Pedidos</h3>
            <?php if (!empty($userOrders)): ?>
                <p>Total de pedidos: <strong><?php echo count($userOrders); ?></strong></p>
                <p>Último pedido: <strong><?php echo date('d/m/Y H:i', strtotime($userOrders[0]['created_at'])); ?></strong></p>
            <?php else: ?>
                <p>No hay historial de pedidos</p>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($currentOrderItems)): ?>
            <div class="cart-items">
                <h3><i class="fas fa-box"></i> Items del Pedido: <?php echo htmlspecialchars($userOrders[0]['order_number'] ?? ''); ?></h3>
                
                <?php foreach ($currentOrderItems as $item): ?>
                    <div class="cart-item">
                        <div class="item-image">
                            <?php if ($item['product_image']): ?>
                                <img src="<?php echo SITE_URL; ?>/assets/images/<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                            <?php else: ?>
                                <img src="<?php echo SITE_URL; ?>/assets/images/placeholder.svg" alt="Sin imagen">
                            <?php endif; ?>
                        </div>
                        
                        <div class="item-info">
                            <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                            <p><strong>Cantidad:</strong> <?php echo $item['quantity']; ?></p>
                            <p><strong>Precio Unitario:</strong> $<?php echo number_format($item['product_price'], 2); ?></p>
                            <p><strong>Total:</strong> $<?php echo number_format($item['total_price'], 2); ?></p>
                        </div>
                        
                        <div class="item-price">
                            $<?php echo number_format($item['total_price'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-calculator"></i> Resumen del Pedido</h3>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-top: 1px solid #eee;">
                    <span style="font-size: 1.25rem; font-weight: bold;">Total del Pedido:</span>
                    <span style="font-size: 2rem; font-weight: bold; color: #28a745;">
                        $<?php echo number_format($userOrders[0]['total_amount'] ?? 0, 2); ?>
                    </span>
                </xff-style>
                
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee;">
                    <p><strong>Estado:</strong> <span style="color: #dc3545;"><?php echo ucfirst($userOrders[0]['status'] ?? 'Desconocido'); ?></span></p>
                    <p><strong>Método de Pago:</strong> <?php echo ucfirst($userOrders[0]['payment_method'] ?? 'Desconocido'); ?></p>
                    <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($userOrders[0]['created_at'] ?? 'now')); ?></p>
                </div>
            </div>
            
        <?php else: ?>
            <div class="no-items">
                <i class="fas fa-shopping-cart" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                <h3>No hay items en este pedido</h3>
                <p>El pedido seleccionado no tiene productos asociados.</p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($userOrders)): ?>
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 2rem;">
                <h3><i class="fas fa-list"></i> Todos los Pedidos del Usuario</h3>
                <div style="display: grid; gap: 1rem; margin-top: 1rem;">
                    <?php foreach ($userOrders as $order): ?>
                        <div style="padding: 1rem; border: 1px solid #eee; border-radius: 8px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <h4><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></h4>
                                    <p>Estado: <span style="color: <?php echo $order['status'] === 'pending' ? '#ffc107' : '#28a745'; ?>"><?php echo ucfirst($order['status']); ?></span></p>
                                    <p><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #28a745;">
                                        $<?php echo number_format($order['total_amount'], 2); ?>
                                    </div>
                                    <a href="view-user-cart.php?order_id=<?php echo $order['id']; ?>" class="back-btn" style="margin: 0;">
                                        <i class="fas fa-eye"></i>
                                        Ver Detalle
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
