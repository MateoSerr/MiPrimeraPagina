<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Confirmación de Pedido';

// Obtener número de pedido
$orderNumber = isset($_GET['order']) ? sanitizeInput($_GET['order']) : '';

if (empty($orderNumber)) {
    redirectWithMessage('index.php', 'Pedido no encontrado', 'error');
}

// Obtener información del pedido
$db = getDB();
$stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$orderNumber]);
$order = $stmt->fetch();

if (!$order) {
    redirectWithMessage('index.php', 'Pedido no encontrado', 'error');
}

// Obtener items del pedido
$stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order['id']]);
$orderItems = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="confirmation-page">
            <div class="confirmation-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>¡Pedido Confirmado!</h1>
                <p>Gracias por tu compra. Tu pedido ha sido procesado exitosamente.</p>
            </div>
            
            <div class="order-details">
                <div class="order-info">
                    <h2>Detalles del Pedido</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Número de Pedido:</label>
                            <span><?php echo $order['order_number']; ?></span>
                        </div>
                        <div class="info-item">
                            <label>Fecha:</label>
                            <span><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></span>
                        </div>
                        <div class="info-item">
                            <label>Estado:</label>
                            <span class="status status-<?php echo $order['status']; ?>">
                                <?php 
                                $statusLabels = [
                                    'pending' => 'Pendiente',
                                    'processing' => 'Procesando',
                                    'shipped' => 'Enviado',
                                    'delivered' => 'Entregado',
                                    'cancelled' => 'Cancelado',
                                    'refunded' => 'Reembolsado'
                                ];
                                echo $statusLabels[$order['status']] ?? ucfirst($order['status']);
                                ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <label>Método de Pago:</label>
                            <span><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="shipping-info">
                    <h3>Dirección de Envío</h3>
                    <div class="address-details">
                        <p><strong><?php echo $order['customer_name']; ?></strong></p>
                        <p><?php echo $order['shipping_address']; ?></p>
                        <p><?php echo $order['city'] . ', ' . $order['state'] . ' ' . $order['zip_code']; ?></p>
                        <p><?php echo $order['customer_email']; ?></p>
                        <p><?php echo $order['customer_phone']; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="order-items">
                <h3>Productos Pedidos</h3>
                <div class="items-list">
                    <?php foreach ($orderItems as $item): ?>
                        <div class="order-item">
                            <div class="item-info">
                                <h4><?php echo $item['product_name']; ?></h4>
                                <p>Cantidad: <?php echo $item['quantity']; ?></p>
                                <p>Precio unitario: <?php echo formatPrice($item['product_price']); ?></p>
                            </div>
                            <div class="item-total">
                                <?php echo formatPrice($item['total_price']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Envío:</span>
                        <span>Gratis</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="confirmation-actions">
                <?php if ($order['payment_method'] === 'bank_transfer' && $order['status'] === 'pending'): ?>
                    <a href="<?php echo SITE_URL; ?>/payment-confirmation.php?order=<?php echo $orderNumber; ?>" class="btn btn-success">
                        <i class="fas fa-university"></i> Ver Instrucciones de Pago
                    </a>
                <?php endif; ?>
                <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Continuar Comprando
                </a>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline">
                    <i class="fas fa-shopping-bag"></i> Ver Más Productos
                </a>
            </div>
            
            <div class="next-steps">
                <h3>Próximos Pasos</h3>
                <div class="steps-grid">
                    <div class="step">
                        <i class="fas fa-envelope"></i>
                        <h4>Confirmación por Email</h4>
                        <p>Recibirás un email de confirmación con todos los detalles de tu pedido.</p>
                    </div>
                    <div class="step">
                        <i class="fas fa-box"></i>
                        <h4>Preparación</h4>
                        <p>Tu pedido será preparado y empaquetado con cuidado.</p>
                    </div>
                    <div class="step">
                        <i class="fas fa-truck"></i>
                        <h4>Envío</h4>
                        <p>Te notificaremos cuando tu pedido sea enviado con el número de seguimiento.</p>
                    </div>
                    <div class="step">
                        <i class="fas fa-home"></i>
                        <h4>Entrega</h4>
                        <p>Tu pedido llegará a la dirección especificada en 2-3 días hábiles.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <style>
        .confirmation-page {
            padding: 2rem 0;
        }
        
        .confirmation-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border-radius: 10px;
        }
        
        .success-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .confirmation-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .order-details {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .order-info,
        .shipping-info {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .info-grid {
            display: grid;
            gap: 1rem;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-item label {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #d1ecf1; color: #0c5460; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-delivered { background: #d1ecf1; color: #0c5460; }
        
        .address-details p {
            margin-bottom: 0.5rem;
        }
        
        .order-items {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        
        .items-list {
            margin-bottom: 2rem;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-info h4 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }
        
        .item-info p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .item-total {
            font-weight: bold;
            font-size: 1.1rem;
            color: #e74c3c;
        }
        
        .order-summary {
            border-top: 2px solid #e74c3c;
            padding-top: 1rem;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .summary-row.total {
            font-weight: bold;
            font-size: 1.2rem;
            border-top: 1px solid #eee;
            padding-top: 1rem;
            margin-top: 1rem;
        }
        
        .confirmation-actions {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .confirmation-actions .btn {
            margin: 0 0.5rem;
        }
        
        .next-steps {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
        }
        
        .next-steps h3 {
            text-align: center;
            margin-bottom: 2rem;
            color: #2c3e50;
        }
        
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .step {
            text-align: center;
            padding: 1.5rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .step i {
            font-size: 2rem;
            color: #e74c3c;
            margin-bottom: 1rem;
        }
        
        .step h4 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }
        
        .step p {
            color: #666;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .order-details {
                grid-template-columns: 1fr;
            }
            
            .confirmation-actions .btn {
                display: block;
                margin: 0.5rem 0;
            }
        }
    </style>
</body>
</html>
