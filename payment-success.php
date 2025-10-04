<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Confirmación de Pago Recibida';

// Obtener número de pedido
$orderNumber = isset($_GET['order']) ? sanitizeInput($_GET['order']) : '';

if (empty($orderNumber)) {
    redirectWithMessage('index.php', 'Solicitud no válida', 'error');
}

// Obtener información del pedido
if (!empty($orderNumber)) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$orderNumber]);
    $order = $stmt->fetch();
}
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
        <div class="payment-success">
            <div class="success-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>¡Confirmación Recibida!</h1>
                <p>Hemos recibido tu confirmación de pago y está siendo procesada.</p>
            </div>
            
            <?php if (isset($order)): ?>
            <div class="order-reference">
                <h2>Referencia de tu Pedido</h2>
                <div class="line-item">
                    <label>Número de Pedido:</label>
                    <span class="order-number"><?php echo $order['order_number']; ?></span>
                </div>
                <div class="line-item">
                    <label>Estado Actual:</label>
                    <span class="status status-processing">
                        <i class="fas fa-clock"></i> Verificando Pago
                    </span>
                </div>
                <div class="line-item">
                    <label>Total del Pedido:</label>
                    <span class="amount"><?php echo formatPrice($order['total_amount']); ?></span>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="next-steps">
                <h2><i class="fas fa-list-ol"></i> ¿Qué sigue ahora?</h2>
                
                <div class="steps-timeline">
                    <div class="timeline-step current">
                        <div class="timeline-marker">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <h3>Confirmación Enviada</h3>
                            <p>Tu confirmación de pago ha sido recibida exitosamente. El equipo está verificando los detalles.</p>
                            <span class="timeline-time">Completado</span>
                        </div>
                    </div>
                    
                    <div class="timeline-step upcoming">
                        <div class="timeline-marker">
                            <i class="fas fa-search"></i>
                        </div>
                        <div class="timeline-content">
                            <h3>Verificación de Pago</h3>
                            <p>Estamos verificando tu transferencia/depósito en nuestros registros bancarios.</p>
                            <span class="timeline-time">En proceso (24-48 hrs)</span>
                        </div>
                    </div>
                    
                    <div class="timeline-step upcoming">
                        <div class="timeline-marker">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="timeline-content">
                            <h3>Procesamiento</h3>
                            <p>Una vez confirmado el pago, procesaremos y empaquetaremos tu pedido.</p>
                            <span class="timeline-time">Próximamente</span>
                        </div>
                    </div>
                    
                    <div class="timeline-step upcoming">
                        <div class="timeline-marker">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="timeline-content">
                            <h3>Enviado</h3>
                            <p>Te enviaremos un email con el número de seguimiento cuando tu pedido sea despachado.</p>
                            <span class="timeline-time">2-3 días hábiles</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-section">
                <h2><i class="fas fa-headset"></i> Soporte y Contacto</h2>
                
                <div class="contact-grid">
                    <div class="contact-card">
                        <i class="fas fa-envelope"></i>
                        <h3>Email</h3>
                        <p>Para dudas sobre tu pedido:</p>
                        <a href="mailto:admin@mitienda.com">admin@mitienda.com</a>
                    </div>
                    
                    <div class="contact-card">
                        <i class="fas fa-phone"></i>
                        <h3>Teléfono</h3>
                        <p>Atención al cliente:</p>
                        <a href="tel:+5281234567890">+52 81 2345 6789</a>
                    </div>
                    
                    <div class="contact-card">
                        <i class="fas fa-clock"></i>
                        <h3>Horarios</h3>
                        <p>Lunes a Viernes:</p>
                        <span>9:00 AM - 7:00 PM</span>
                    </div>
                </div>
            </div>
            
            <div class="important-notes">
                <h2><i class="fas fa-exclamation-triangle"></i> Información Importante</h2>
                
                <div class="notes-grid">
                    <div class="note-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Tiempo de Verificación</h4>
                            <p>La verificación de pagos puede tomar de 24 a 48 horas hábiles. Ten paciencia mientras verificamos tu depósito.</p>
                        </div>
                    </div>
                    
                    <div class="note-item">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h4>Seguridad</h4>
                            <p>Si recibes algún email sospechoso, verifica que venga de @mitienda.com antes de responder.</p>
                        </div>
                    </div>
                    
                    <div class="note-item">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <h4>Actualizaciones</h4>
                            <p>Te mantendremos informado por email sobre el estado de tu pedido en cada paso del proceso.</p>
                        </div>
                    </div>
                    
                    <div class="note-item">
                        <i class="fas fa-redo"></i>
                        <div>
                            <h4>Cambios</h4>
                            <p>Si necesitas hacer cambios en tu dirección o pedido, contáctanos lo antes posible.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="<?php echo SITE_URL; ?>/order-confirmation.php?order=<?php echo $orderNumber; ?>" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Ver Detalles del Pedido
                </a>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-secondary">
                    <i class="fas fa-shopping-bag"></i> Continuar Comprando
                </a>
                <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Volver al Inicio
                </a>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <style>
        .payment-success {
            padding: 2rem 0;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .success-header {
            text-align: center;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 3rem 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            box-shadow: 0 10px 30px rgba(40,167,69,0.3);
        }
        
        .success-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .success-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        
        .success-header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .order-reference,
        .next-steps,
        .contact-section,
        .important-notes {
            background: white;
            margin-bottom: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .order-reference h2,
        .next-steps h2,
        .contact-section h2,
        .important-notes h2 {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            margin: 0;
            padding: 1.5rem;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .order-reference {
            padding: 2rem;
        }
        
        .line-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .line-item:last-child {
            border-bottom: none;
        }
        
        .line-item label {
            font-weight: bold;
            color: #495057;
        }
        
        .order-number {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #007bff;
            font-size: 1.2rem;
        }
        
        .status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .status-processing {
            background: #fff3cd;
            color: #856404;
        }
        
        .amount {
            font-weight: bold;
            color: #28a745;
            font-size: 1.3rem;
        }
        
        .steps-timeline {
            padding: 2rem;
        }
        
        .timeline-step {
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .timeline-step:last-child {
            margin-bottom: 0;
        }
        
        .timeline-step:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 24px;
            top: 48px;
            width: 2px;
            height: calc(100% - 24px);
            background: #dee2e6;
        }
        
        .timeline-marker {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: bold;
            flex-shrink: 0;
            z-index: 1;
        }
        
        .timeline-step.current .timeline-marker {
            background: #28a745;
            color: white;
        }
        
        .timeline-step.upcoming .timeline-marker {
            background: #dee2e6;
            color: #6c757d;
        }
        
        .timeline-content h3 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .timeline-content p {
            color: #495057;
            margin-bottom: 0.5rem;
            line-height: 1.5;
        }
        
        .timeline-time {
            font-size: 0.9rem;
            font-weight: bold;
            color: #6c757d;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
        }
        
        .contact-card {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #007bff;
        }
        
        .contact-card i {
            font-size: 2rem;
            color: #007bff;
            margin-bottom: 1rem;
        }
        
        .contact-card h3 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }
        
        .contact-card p {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .contact-card a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        
        .contact-card span {
            font-weight: bold;
            color: #495057;
        }
        
        .notes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
        }
        
        .note-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #17a2b8;
        }
        
        .note-item i {
            font-size: 1.5rem;
            color: #17a2b8;
            margin-top: 0.2rem;
            flex-shrink: 0;
        }
        
        .note-item h4 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-size: 1rem;
        }
        
        .note-item p {
            color: #495057;
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        
        .action-buttons .btn {
            padding: 1rem 2rem;
            font-size: 1rem;
            margin: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .notes-grid {
                grid-template-columns: 1fr;
            }
            
            .timeline-step {
                flex-direction: column;
                text-align: center;
            }
            
            .timeline-step:not(:last-child)::after {
                display: none;
            }
        }
    </style>
</body>
</html>

