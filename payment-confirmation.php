<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'config/bank-info.php';
require_once 'includes/functions.php';

$pageTitle = 'Confirmación de Pago';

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

// Obtener información bancaria
$banks = BankInfo::getAllBanks();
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
        <div class="payment-confirmation">
            <div class="payment-header">
                <div class="payment-icon">
                    <i class="fas fa-university"></i>
                </div>
                <h1>Instrucciones de Pago</h1>
                <p>Tu pedido ha sido registrado. Realiza el pago usando los datos bancarios a continuación.</p>
            </div>
            
            <!-- Información del pedido -->
            <div class="order-summary-card">
                <h2>Detalles del Pedido</h2>
                <div class="order-info-grid">
                    <div class="info-item">
                        <label>Número de Pedido:</label>
                        <span class="order-number"><?php echo $order['order_number']; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Fecha:</label>
                        <span><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Total a Pagar:</label>
                        <span class="total-amount"><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Método de Pago:</label>
                        <span>Transferencia Bancaria / Depósito</span>
                    </div>
                </div>
            </div>
            
            <!-- Datos Bancarios Primarios -->
            <div class="bank-info-card">
                <h2><i class="fas fa-info-circle"></i> Datos para Transferencia/Depósito</h2>
                <?php foreach ($banks as $index => $bank): ?>
                    <div class="bank-details">
                        <div class="bank-name">
                            <h3><?php echo $bank['bank_name']; ?></h3>
                            <?php if ($index === 0): ?>
                                <span class="preferred-bank">Cuenta Principal</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="account-info">
                            <div class="account-section">
                                <h4><i class="fas fa-user-circle"></i> Datos del Titular</h4>
                                <p><strong><?php echo $bank['account_holder']; ?></strong></p>
                            </div>
                            
                            <div class="account-section">
                                <h4><i class="fas fa-credit-card"></i> Número de Cuenta</h4>
                                <p class="account-number"><?php echo $bank['account_number']; ?></p>
                                <button class="copy-btn" onclick="copyToClipboard('<?php echo $bank['account_number']; ?>')">
                                    <i class="fas fa-copy"></i> Copiar
                                </button>
                            </div>
                            
                            <div class="account-section">
                                <h4><i class="fas fa-bank"></i> CLABE</h4>
                                <p class="clabe-number"><?php echo $bank['clabe']; ?></p>
                                <button class="copy-btn" onclick="copyToClipboard('<?php echo $bank['clabe']; ?>')">
                                    <i class="fas fa-copy"></i> Copiar CLABE
                                </button>
                            </div>
                            
                            <div class="account-section">
                                <h4><i class="fas fa-map-marker-alt"></i> Sucursal</h4>
                                <p><?php echo $bank['branch_name']; ?></p>
                                <p class="branch-address"><?php echo $bank['branch_address']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Instrucciones de Pago -->
            <div class="payment-instructions">
                <h2><i class="fas fa-list-ol"></i> Instrucciones para el Pago</h2>
                <div class="instructions-list">
                    <div class="instruction-step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>Realiza la Transferencia</h4>
                            <p>Usa los datos bancarios arriba para hacer tu transferencia o depósito del monto: <strong><?php echo formatPrice($order['total_amount']); ?></strong></p>
                        </div>
                    </div>
                    
                    <div class="instruction-step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>Obtén tu Comprobante</h4>
                            <p>Guarda el comprobante de transferencia o depósito, ya que lo necesitarás para confirmar tu pago.</p>
                        </div>
                    </div>
                    
                    <div class="instruction-step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>Confirma tu Pago</h4>
                            <p>Envíanos tu comprobante por email o usa el formulario de confirmación que te enviamos.</p>
                        </div>
                    </div>
                    
                    <div class="instruction-step">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <h4>Respuesta Automática</h4>
                            <p>Una vez verificado el pago, recibirás confirmación por email y tu pedido será procesado.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formulario de Confirmación Rápida -->
            <div class="quick-confirmation">
                <h2><i class="fas fa-bolt"></i> Confirmación Rápida</h2>
                <div class="confirmation-info">
                    <p><i class="fas fa-info-circle"></i> Si ya realizaste el pago, puedes enviarnos los datos aquí:</p>
                </div>
                
                <form class="confirmation-form" method="POST" action="process-payment-confirmation.php">
                    <input type="hidden" name="order_number" value="<?php echo $orderNumber; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-group">
                        <label for="customer_name">Tu Nombre *</label>
                        <input type="text" id="customer_name" name="customer_name" value="<?php echo $order['customer_name']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_email">Tu Email *</label>
                        <input type="email" id="customer_email" name="customer_email" value="<?php echo $order['customer_email']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_reference">Referencia/Número de Operación</label>
                        <input type="text" id="payment_reference" name="payment_reference" placeholder="Ej: REF20241234...">
                        <small>Número de referencia de tu transferencia o depósito</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_date">Fecha del Pago</label>
                        <input type="date" id="payment_date" name="payment_date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_amount">Monto Transferido</label>
                        <input type="number" id="payment_amount" name="payment_amount" step="0.01" min="0" value="<?php echo $order['total_amount']; ?>" required>
                        <small>Verifica que coincida con el total de tu pedido</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="bank_used">Banco Utilizado</label>
                        <select id="bank_used" name="bank_used">
                            <option value="">Selecciona el banco que usaste</option>
                            <option value="primary"><?php echo $banks[0]['bank_name']; ?> (Cuenta Principal)</option>
                            <?php if (count($banks) > 1): ?>
                                <option value="alternative"><?php echo $banks[1]['bank_name']; ?></option>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Comentarios Adicionales</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Cualquier información adicional sobre tu pago..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-large">
                        <i class="fas fa-check"></i> Confirmar Pago Realizado
                    </button>
                </form>
            </div>
            
            <!-- Información de Contacto -->
            <div class="contact-info">
                <h3><i class="fas fa-headset"></i> ¿Necesitas Ayuda?</h3>
                <p>Si tienes alguna pregunta sobre tu pago, contáctanos:</p>
                <div class="contact-methods">
                    <a href="mailto:admin@mitienda.com" class="contact-method">
                        <i class="fas fa-envelope"></i> admin@mitienda.com
                    </a>
                    <a href="tel:+5281234567890" class="contact-method">
                        <i class="fas fa-phone"></i> +52 81 2345 6789
                    </a>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="<?php echo SITE_URL; ?>/order-confirmation.php?order=<?php echo $orderNumber; ?>" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Ver Detalles del Pedido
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
        .payment-confirmation {
            padding: 2rem 0;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .payment-header {
            text-align: center;
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 3rem 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            box-shadow: 0 10px 30px rgba(0,123,255,0.3);
        }
        
        .payment-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .payment-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        
        .order-summary-card,
        .bank-info-card,
        .payment-instructions,
        .quick-confirmation,
        .contact-info {
            background: white;
            margin-bottom: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .order-summary-card h2,
        .bank-info-card h2,
        .payment-instructions h2,
        .quick-confirmation h2 {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            margin: 0;
            padding: 1.5rem;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .order-info-grid {
            display: grid;
            gap: 1rem;
            padding: 2rem;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        
        .info-item label {
            font-weight: bold;
            color: #495057;
        }
        
        .order-number,
        .total-amount {
            font-weight: bold;
            color: #007bff;
            font-size: 1.1rem;
        }
        
        .total-amount {
            color: #dc3545;
            font-size: 1.3rem;
        }
        
        .bank-details {
            margin-bottom: 2rem;
            padding: 2rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .bank-details:last-child {
            border-bottom: none;
        }
        
        .bank-name {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .bank-name h3 {
            margin: 0;
            color: #2c3e50;
            font-size: 1.3rem;
        }
        
        .preferred-bank {
            background: #28a745;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .account-section {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .account-section h4 {
            margin-bottom: 0.8rem;
            color: #495057;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .account-number,
        .clabe-number {
            font-family: 'Courier New', monospace;
            font-size: 1.2rem;
            font-weight: bold;
            color: #007bff;
            background: #e3f2fd;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            display: inline-block;
            margin-right: 1rem;
        }
        
        .copy-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .copy-btn:hover {
            background: #0056b3;
        }
        
        .copy-btn i {
            margin-right: 0.3rem;
        }
        
        .branch-address {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .instructions-list {
            padding: 2rem;
        }
        
        .instruction-step {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #007bff;
        }
        
        .instruction-step:last-child {
            margin-bottom: 0;
        }
        
        .step-number {
            background: #007bff;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        
        .step-content h4 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .step-content p {
            color: #495057;
            margin: 0;
            line-height: 1.5;
        }
        
        .confirmation-info {
            padding: 1.5rem 2rem;
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
        }
        
        .confirmation-info p {
            margin: 0;
            color: #0c5460;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .confirmation-form {
            padding: 2rem;
            display: grid;
            gap: 1.5rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .form-group label {
            font-weight: bold;
            color: #495057;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 1rem;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #007bff;
        }
        
        .form-group small {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .btn-large {
            padding: 1.2rem 2rem;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 8px;
            margin-top: 1rem;
        }
        
        .contact-info {
            padding: 2rem;
            text-align: center;
        }
        
        .contact-info h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .contact-methods {
            display: flex;
            gap: 2rem;
            justify-content: center;
            margin-top: 1.5rem;
        }
        
        .contact-method {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 1.5rem;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
        }
        
        .contact-method:hover {
            background: #0056b3;
            color: white;
            text-decoration: none;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 3rem;
        }
        
        .action-buttons .btn {
            padding: 1rem 2rem;
            font-size: 1rem;
        }
        
        @media (max-width: 768px) {
            .contact-methods {
                flex-direction: column;
                align-items: center;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .instruction-step {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
    
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Mostrar notificación de éxito
                const btn = event.target.closest('.copy-btn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copiado';
                btn.style.background = '#28a745';
                
                setTimeout(function() {
                    btn.innerHTML = originalText;
                    btn.style.background = '#007bff';
                }, 2000);
            }).catch(function(err) {
                alert('Error al copiar: ' + err);
            });
        }
        
        // Autocompletar fecha actual
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('payment_date');
            if (dateInput) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.value = today;
            }
        });
    </script>
</body>
</html>
