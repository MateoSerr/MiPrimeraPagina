<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/email-system.php';
require_once 'config/oxxo-info.php';

$pageTitle = 'Finalizar Compra';
$pageDescription = 'Completa tu compra de forma segura';

// Verificar que el carrito no esté vacío
$cartItems = getCart();
if (empty($cartItems)) {
    redirectWithMessage('cart.php', 'Tu carrito está vacío', 'warning');
}

$cartTotal = getCartTotal();

// Procesar el pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        redirectWithMessage('checkout.php', 'Token de seguridad inválido', 'error');
    }
    
    // Validar datos del formulario
    $firstName = sanitizeInput($_POST['first_name']);
    $lastName = sanitizeInput($_POST['last_name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    $city = sanitizeInput($_POST['city']);
    $state = sanitizeInput($_POST['state']);
    $zipCode = sanitizeInput($_POST['zip_code']);
    $paymentMethod = 'oxxo_deposit'; // Siempre depósito OXXO
    
    // Validaciones básicas
    $errors = [];
    
    if (empty($firstName)) $errors[] = 'El nombre es requerido';
    if (empty($lastName)) $errors[] = 'El apellido es requerido';
    if (empty($email) || !validateEmail($email)) $errors[] = 'El email es requerido y debe ser válido';
    if (empty($phone)) $errors[] = 'El teléfono es requerido';
    if (empty($address)) $errors[] = 'La dirección es requerida';
    if (empty($city)) $errors[] = 'La ciudad es requerida';
    if (empty($state)) $errors[] = 'El estado es requerido';
    if (empty($zipCode)) $errors[] = 'El código postal es requerido';
    
    if (empty($errors)) {
        try {
            $db = getDB();
            
            // Crear el pedido
            $orderNumber = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
            $status = 'pending'; // Cambiado de 'pending_verification' a 'pending'
            $paymentStatus = 'pending';
          
            // Verificar si hay usuario logueado
            $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            
            $stmt = $db->prepare("
                INSERT INTO orders (order_number, user_id, customer_name, customer_email, customer_phone, 
                                  shipping_address, city, state, zip_code, total_amount, status, 
                                  payment_method, payment_status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $customerName = $firstName . ' ' . $lastName;
            $shippingAddress = $address . ', ' . $city . ', ' . $state . ' ' . $zipCode;
            
            $stmt->execute([
                $orderNumber, $userId, $customerName, $email, $phone, $shippingAddress, 
                $city, $state, $zipCode, $cartTotal, $status, $paymentMethod, $paymentStatus
            ]);
            
            $orderId = $db->lastInsertId();
            
            // Agregar productos del pedido
            $stmt = $db->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, total_price) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($cartItems as $item) {
                $itemTotal = $item['product']['price'] * $item['quantity'];
                
                $stmt->execute([
                    $orderId, $item['product']['id'], $item['product']['name'], 
                    $item['product']['price'], $item['quantity'], $itemTotal
                ]);
            }
            
            // Limpiar el carrito
            clearCart();
            
            // Generar referencia OXXO
            $oxxoReference = OxxoInfo::generateReference($db->lastInsertId());
            
            // Actualizar la orden con la referencia OXXO
            $stmt = $db->prepare("UPDATE orders SET reference_number = ? WHERE order_number = ?");
            $stmt->execute([$oxxoReference, $orderNumber]);
            
            // Obtener datos completos de la orden para emails
            $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
            $stmt->execute([$orderNumber]);
            $orderData = $stmt->fetch();
            
            // Enviar emails de confirmación OXXO
            EmailSystem::sendOxxoPaymentConfirmation($orderData, $oxxoReference);
            EmailSystem::sendOxxoAdminNotification($orderData, $oxxoReference);
            
            // Redirigir a página de confirmación de pago OXXO
            redirectWithMessage('oxxo-payment-confirmation.php?order=' . $orderNumber, 'Pedido realizado con éxito. Sigue las instrucciones para pagar en OXXO.', 'success');
            
        } catch (Exception $e) {
            redirectWithMessage('checkout.php', 'Error al procesar el pedido: ' . $e->getMessage(), 'error');
        }
    } else {
        $errorMessage = implode('<br>', $errors);
        redirectWithMessage('checkout.php', $errorMessage, 'error');
    }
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
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Finalizar Compra</h1>
            <p>Completa tu información para procesar el pedido</p>
        </div>
        
        <div class="checkout-content">
            <div class="checkout-form-section">
                <form method="POST" class="checkout-form">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-section">
                        <h3>Información de Contacto</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">Nombre *</label>
                                <input type="text" id="first_name" name="first_name" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Apellido *</label>
                                <input type="text" id="last_name" name="last_name" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Teléfono *</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Dirección de Envío</h3>
                        <div class="form-group">
                            <label for="address">Dirección *</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">Ciudad *</label>
                                <input type="text" id="city" name="city" required>
                            </div>
                            <div class="form-group">
                                <label for="state">Estado *</label>
                                <input type="text" id="state" name="state" required>
                            </div>
                            <div class="form-group">
                                <label for="zip_code">Código Postal *</label>
                                <input type="text" id="zip_code" name="zip_code" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Método de Pago</h3>
                        <div class="payment-info">
                            <div class="payment-method-selected">
                                <span class="payment-icon"><i class="fas fa-university"></i></span>
                                <div class="payment-details">
                                    <h4>Pago por Transferencia/Depósito</h4>
                                    <p>Realizarás el pago por transferencia bancaria o depósito. Te enviaremos los datos bancarios después de confirmar tu pedido.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="<?php echo SITE_URL; ?>/cart.php" class="btn btn-outline">Volver al Carrito</a>
                        <button type="submit" class="btn btn-primary">Confirmar Pedido</button>
                    </div>
                </form>
            </div>
            
            <div class="order-summary">
                <div class="summary-card">
                    <h3>Resumen del Pedido</h3>
                    <div class="order-items">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="order-item">
                                <div class="item-image">
                                    <img src="<?php echo getProductImage($item['product']['image']); ?>" alt="<?php echo $item['product']['name']; ?>">
                                </div>
                                <div class="item-details">
                                    <h4><?php echo $item['product']['name']; ?></h4>
                                    <p>Cantidad: <?php echo $item['quantity']; ?></p>
                                    <span class="item-price"><?php echo formatPrice($item['product']['price'] * $item['quantity']); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="order-totals">
                        <div class="total-row">
                            <span>Subtotal:</span>
                            <span><?php echo formatPrice($cartTotal); ?></span>
                        </div>
                        <div class="total-row">
                            <span>Envío:</span>
                            <span>Gratis</span>
                        </div>
                        <div class="total-row final">
                            <span>Total:</span>
                            <span><?php echo formatPrice($cartTotal); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
