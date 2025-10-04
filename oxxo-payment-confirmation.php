<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'config/oxxo-info.php';
require_once 'includes/functions.php';

// Verificar que se pasó el ID de la orden
if (!isset($_GET['order']) || empty($_GET['order'])) {
    header('Location: index.php');
    exit;
}

$orderNumber = sanitizeInput($_GET['order']);

// Obtener información de la orden
$db = getDB();
$stmt = $db->prepare("
    SELECT 
        o.*,
        oi.product_name,
        oi.quantity,
        oi.product_price,
        oi.total_price
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.order_number = ? AND o.payment_method = 'oxxo_deposit'
");
$stmt->execute([$orderNumber]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

// Obtener todos los items si hay más de uno
$stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order['id']]);
$orderItems = $stmt->fetchAll();

// Generar referencia OXXO única
$oxxoReference = OxxoInfo::generateReference($order['id']);

// Actualizar la orden con la referencia OXXO si no existe
if (empty($order['reference_number'])) {
    $stmt = $db->prepare("UPDATE orders SET reference_number = ? WHERE id = ?");
    $stmt->execute([$oxxoReference, $order['id']]);
    $order['reference_number'] = $oxxoReference;
}

// Obtener instrucciones de pago
$paymentInstructions = OxxoInfo::getPaymentInstructions($oxxoReference, $order['total_amount']);

$pageTitle = 'Confirmación de Pago OXXO';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .oxxo-payment-page {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem;
            min-height: 70vh;
        }
        
        .page-header {
            background: linear-gradient(135deg, #ff6b35, #f7931e);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .page-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .page-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .payment-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .step-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            position: relative;
            border-left: 5px solid #ff6b35;
        }
        
        .step-card h3 {
            color: #ff6b35;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .step-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .oxxo-section {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        
        .oxxo-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .oxxo-logo {
            font-size: 4rem;
            color: #ff6b35;
            margin-bottom: 1rem;
        }
        
        .oxxo-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .payment-details, .reference-details {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            border: 2px dashed #ff6b35;
        }
        
        .reference-card {
            background: linear-gradient(135deg, #ff6b35, #f7931e);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .reference-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .reference-number {
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
            background: rgba(255,255,255,0.2);
            padding: 1rem;
            border-radius: 10px;
            border: 2px dashed rgba(255,255,255,0.5);
        }
        
        .instructions-list {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        
        .instructions-list ul {
            list-style: none;
            padding: 0;
        }
        
        .instructions-list li {
            padding: 1rem;
            margin-bottom: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-left: 4px solid #ff6b35;
        }
        
        .instructions-list li:nth-child(odd) {
            background: #fff5f0;
        }
        
        .step-number {
            background: #ff6b35;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }
        
        .order-summary {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        
        .order-summary h3 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .order-item:last-child {
            border-bottom: none;
            font-weight: bold;
            color: #ff6b35;
            font-size: 1.1rem;
        }
        
        .alert-info {
            background: #e1f5fe;
            color: #0277bd;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #0277bd;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .alert-warning {
            background: #fff3e0;
            color: #ef6c00;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #ef6c00;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .btn-copy {
            background: #007bff;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            margin-left: 0.5rem;
            transition: background 0.3s;
        }
        
        .btn-copy:hover {
            background: #0056b3;
        }
        
        .contact-info {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }
        
        .contact-info h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            padding: 0.5rem 0;
        }
        
        .contact-item i {
            color: #ff6b35;
            width: 20px;
        }
        
        .back-actions {
            text-align: center;
            margin-top: 2rem;
        }
        
        .btn-back {
            display: inline-block;
            color: #007bff;
            text-decoration: none;
            padding: 1rem 2rem;
            border: 2px solid #007bff;
            border-radius: 25px;
            transition: all 0.3s;
            margin: 0 1rem;
        }
        
        .btn-back:hover {
            background: #007bff;
            color: white;
        }
        
        @media (max-width: 768px) {
            .oxxo-info {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .reference-number {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="oxxo-payment-page">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-store"></i>
                Pago por OXXO
            </h1>
            <p class="page-subtitle">
                Tu pedido #<?php echo $order['order_number']; ?> está listo para pagarse
            </p>
        </div>
        
        <div class="alert-info">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>Importante:</strong> Conserva tu comprobante de pago. El procesamiento de tu pedido puede tomar de 24 a 48 horas después de realizar el pago.
            </div>
        </div>
        
        <div class="alert-warning">
            <i class="fas fa-clock"></i>
            <div>
                <strong>Tiempo límite:</strong> Tienes 48 horas para realizar el pago antes de que tu orden sea cancelada automáticamente.
            </div>
        </div>
        
        <div class="oxxo-section">
            <div class="oxxo-header">
                <div class="oxxo-logo">
                    <i class="fas fa-building"></i>
                </div>
                <h2>Instrucciones para Pagar en OXXO</h2>
                <p>Sigue estos pasos para completar tu pago de forma segura</p>
            </div>
            
            <div class="reference-card">
                <div class="reference-title">Tu Referencia de Pago:</div>
                <div class="reference-number" id="referenceNumber"><?php echo $oxxoReference; ?></div>
                <button onclick="copyReference()" class="btn-copy">
                    <i class="fas fa-copy"></i> Copiar Referencia
                </button>
            </div>
            
            <div class="instructions-list">
                <h3><i class="fas fa-list-ol"></i> Pasos para Realizar el Pago:</h3>
                <ul>
                    <?php foreach ($paymentInstructions as $index => $instruction): ?>
                        <li>
                            <span class="step-number"><?php echo $index + 1; ?></span>
                            <?php echo $instruction; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="oxxo-info">
                <div class="payment-details">
                    <h4><i class="fas fa-receipt"></i> Datos del Pago</h4>
                    <div class="detail-item">
                        <strong>Empresa:</strong><br>
                        Mi Tienda Online S.A. de C.V.
                    </div>
                    <div class="detail-item">
                        <strong>RFC:</strong> MTO123456789
                    </div>
                    <div class="detail-item">
                        <strong>Teléfono:</strong> (55) 1234-5678
                    </div>
                </div>
                
                <div class="reference-details">
                    <h4><i class="fas fa-ticket"></i> Información de la Referencia</h4>
                    <div class="detail-item">
                        <strong>Número de Referencia:</strong><br>
                        <span class="reference-number-small"><?php echo $oxxoReference; ?></span>
                    </div>
                    <div class="detail-item">
                        <strong>Monto a Pagar:</strong><br>
                        <span class="amount-large"><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong>Número de Orden:</strong><br>
                        <?php echo $order['order_number']; ?>
                    </div>
                </div>
            </div>
            
            <div class="order-summary">
                <h3><i class="fas fa-shopping-bag"></i> Resumen de tu Pedido</h3>
                
                <?php foreach ($orderItems as $item): ?>
                    <div class="order-item">
                        <div>
                            <strong><?php echo $item['product_name']; ?></strong><br>
                            <small><?php echo $item['quantity']; ?> x <?php echo formatPrice($item['product_price']); ?></small>
                        </div>
                        <div><?php echo formatPrice($item['total_price']); ?></div>
                    </div>
                <?php endforeach; ?>
                
                <div class="order-item">
                    <div><strong>Total a Pagar:</strong></div>
                    <div><?php echo formatPrice($order['total_amount']); ?></div>
                </div>
            </div>
        </div>
        
        <div class="contact-info">
            <h3><i class="fas fa-headset"></i> ¿Necesitas Ayuda?</h3>
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <span>Llámanos: (55) 1234-5678</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <span>Escríbenos: soporte@mitiendaonline.com</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-clock"></i>
                <span>Horario de atención: Lunes a Viernes 9:00 - 18:00</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-calendar-alt"></i>
                <span>Pedido realizado el: <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></span>
            </div>
        </div>
        
        <div class="back-actions">
            <a href="index.php" class="btn-back">
                <i class="fas fa-home"></i>
                Volver al Inicio
            </a>
            <a href="products.php" class="btn-back">
                <i class="fas fa-shopping-cart"></i>
                Seguir Comprando
            </a>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        function copyReference() {
            const referenceText = '<?php echo $oxxoReference; ?>';
            
            navigator.clipboard.writeText(referenceText).then(function() {
                // Mostrar notificación de éxito
                const btn = document.querySelector('.btn-copy');
                const originalText = btn.innerHTML;
                
                btn.innerHTML = '<i class="fas fa-check"></i> ¡Copiado!';
                btn.style.background = '#28a745';
                
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.style.background = '';
                }, 2000);
            }).catch(function() {
                // Fallback para navegadores sin soporte para clipboard
                alert('Referencia: ' + referenceText);
            });
        }
        
        // Auto-scroll suave hacia arriba al cargar la página
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Resaltar la referencia de pago periódicamente
        setInterval(() => {
            document.getElementById('referenceNumber').style.boxShadow = '0 0 20px rgba(255, 107, 53, 0.5)';
            setTimeout(() => {
                document.getElementById('referenceNumber').style.boxShadow = 'none';
            }, 1000);
        }, 5000);
    </script>
</body>
</html>
