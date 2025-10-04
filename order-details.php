<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();

// Obtener ID del pedido
$orderId = (int)($_GET['id'] ?? 0);

if (!$orderId) {
    header('Location: ../404.php');
    exit;
}

try {
    $db = getDB();
    
    // Obtener información del pedido
    $stmt = $db->prepare("
        SELECT o.*, u.first_name, u.last_name, u.email as user_email, u.phone as user_phone
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?
    ");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
    
    if (!$order) {
        header('Location: ../404.php');
        exit;
    }
    
    // Obtener items del pedido
    $stmt = $db->prepare("
        SELECT oi.*, p.image as product_image, p.status as product_status
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$orderId]);
    $orderItems = $stmt->fetchAll();
    
    $pageTitle = 'Detalles del Pedido';
    $pageDescription = 'Información completa del pedido ' . $order['order_number'];

} catch (Exception $e) {
    header('Location: ../404.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .order-details-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .order-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
        
        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .order-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .order-card h3 {
            color: #007bff;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
        }
        
        .info-value {
            color: #333;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        
        .status-pending {
            background: #ffc107;
            color: #856404;
        }
        
        .status-processing {
            background: #17a2b8;
            color: white;
        }
        
        .status-shipped {
            background: #6f42c1;
            color: white;
        }
        
        .status-delivered {
            background: #28a745;
            color: white;
        }
        
        .status-cancelled {
            background: #dc3545;
            color: white;
        }
        
        .order-items {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .order-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .item-info {
            flex: 1;
        }
        
        .item-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .item-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #28a745;
        }
        
        .back-button {
            background: #6c757d;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }
        
        .back-button:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="order-details-container">
        <a href="javascript:history.back()" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Volver
        </a>
        
        <div class="order-header">
            <h1><i class="fas fa-clipboard-list"></i> Detalles del Pedido</h1>
            <h2>#<?php echo htmlspecialchars($order['order_number']); ?></h2>
            <p>Fecha: <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
        </div>
        
        <div class="order-info-grid">
            <!-- Información del pedido -->
            <div class="order-card">
                <h3><i class="fas fa-box"></i> Información del Pedido</h3>
                
                <div class="info-row">
                    <span class="info-label">Número:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['order_number']); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Estado:</span>
                    <span class="status-badge status-<?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Método de Pago:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['payment_method']); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Estado de Pago:</span>
                    <span class="info-value status-<?php echo $order['payment_status']; ?>">
                        <?php echo ucfirst($order['payment_status']); ?>
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Total:</span>
                    <span class="info-value" style="font-weight: bold; font-size: 1.2rem; color: #28a745;">
                        <?php echo formatPrice($order['total_amount']); ?>
                    </span>
                </div>
            </div>
            
            <!-- Información del cliente -->
            <div class="order-card">
                <h3><i class="fas fa-user"></i> Información del Cliente</h3>
                
                <div class="info-row">
                    <span class="info-label">Nombre:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['customer_name']); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['customer_email']); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Teléfono:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['customer_phone'] ?? 'No disponible'); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Usuario:</span>
                    <span class="info-value">
                        <?php if ($order['first_name']): ?>
                            <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                        <?php else: ?>
                            No registrado
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            
            <!-- Dirección de envío -->
            <div class="order-card">
                <h3><i class="fas fa-map-marker-alt"></i> Dirección de Envío</h3>
                
                <div class="info-row">
                    <span class="info-label">Dirección:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['shipping_address']); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Ciudad:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['city']); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Estado:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['state']); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Código Postal:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['zip_code']); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Items del pedido -->
        <div class="order-items">
            <h3><i class="fas fa-shopping-cart"></i> Productos del Pedido (<?php echo count($orderItems); ?>)</h3>
            
            <?php if (!empty($orderItems)): ?>
                <?php foreach ($orderItems as $item): ?>
                    <div class="order-item">
                        <div class="item-image">
                            <?php if ($item['product_image']): ?>
                                <img src="<?php echo getProductImage($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                            <?php else: ?>
                                <img src="<?php echo getProductImage('placeholder.svg'); ?>" alt="Sin imagen">
                            <?php endif; ?>
                        </div>
                        
                        <div class="item-info">
                            <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                            <div>Cantidad: <?php echo $item['quantity']; ?></div>
                            <div>Código: <?php echo $item['product_id']; ?></div>
                        </div>
                        
                        <div class="item-price">
                            <?php echo formatPrice($item['total_price']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay productos en este pedido.</p>
            <?php endif; ?>
            
            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 2px solid #007bff;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 1.5rem; font-weight: bold;">Total del Pedido:</span>
                    <span style="font-size: 2rem; font-weight: bold; color: #28a745;">
                        <?php echo formatPrice($order['total_amount']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
