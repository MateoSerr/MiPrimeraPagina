<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Verificar que sea una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('index.php', 'Acceso no autorizado', 'error');
}

// Verificar token CSRF
if (!verifyCSRFToken($_POST['csrf_token'])) {
    redirectWithMessage('index.php', 'Token de seguridad inválido', 'error');
}

// Obtener y sanitizar datos del formulario
$orderNumber = sanitizeInput($_POST['order_number']);
$customerName = sanitizeInput($_POST['customer_name']);
$customerEmail = sanitizeInput($_POST['customer_email']);
$paymentReference = sanitizeInput($_POST['payment_reference']);
$paymentDate = sanitizeInput($_POST['payment_date']);
$paymentAmount = (float)$_POST['payment_amount'];
$bankUsed = sanitizeInput($_POST['bank_used']);
$notes = sanitizeInput($_POST['notes']);

// Validaciones básicas
$errors = [];

if (empty($orderNumber)) $errors[] = 'Número de pedido es requerido';
if (empty($customerName)) $errors[] = 'Nombre del cliente es requerido';
if (empty($customerEmail) || !validateEmail($customerEmail)) $errors[] = 'Email válido es requerido';
if (empty($paymentDate)) $errors[] = 'Fecha del pago es requerida';
if ($paymentAmount <= 0) $errors[] = 'Monto del pago debe ser mayor a 0';

// Verificar que la fecha no sea futura
if (strtotime($paymentDate) > strtotime(date('Y-m-d'))) {
    $errors[] = 'La fecha del pago no puede ser futura';
}

if (empty($errors)) {
    try {
        $db = getDB();
        
        // Verificar que el pedido existe y está pendiente
        $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ? AND status = 'pending'");
        $stmt->execute([$orderNumber]);
        $order = $stmt->fetch();
        
        if (!$order) {
            redirectWithMessage('index.php', 'Pedido no encontrado o ya procesado', 'error');
        }
        
        // Verificar que el monto coincida
        $expectedAmount = (float)$order['total_amount'];
        $tolerance = 0.01; // Tolerancia de 1 centavo
        if (abs($paymentAmount - $expectedAmount) > $tolerance) {
            redirectWithMessage('payment-confirmation.php?order=' . $orderNumber, 
                'El monto ingresado no coincide exáctamente con el total del pedido ($' . number_format($expectedAmount, 2) . ')', 'error');
        }
        
        // Actualizar el pedido con la información de pago
        $stmt = $db->prepare("
            UPDATE orders 
            SET payment_status = 'pending_verification',
                payment_reference = ?,
                status = 'processing',
                updated_at = NOW()
            WHERE order_number = ?
        ");
        $stmt->execute([$paymentReference, $orderNumber]);
        
        // Insertar registro en una tabla de confirmaciones de pago (si existe)
        // Si no existe, podemos crear la tabla o usar la tabla orders directamente
        
        // Enviar notificación por email al cliente (éxito)
        $subject = "Confirmación de Pago Recibida - Pedido {$orderNumber}";
        $message = "
¡Hola {$customerName}!

Hemos recibido tu confirmación de pago para el pedido {$orderNumber}.

Detalles de tu confirmación:
- Referencia/Número de operación: {$paymentReference}
- Fecha del pago: {$paymentDate}
- Monto: $" . number_format($paymentAmount, 2) . "
- Banco utilizado: " . ($bankUsed === 'primary' ? 'Banco Principal' : 'Banco Alternativo') . "

Tu pago está siendo verificado. Una vez confirmado, recibirás otro email confirmando que tu pedido ha sido procesado y enviado.

Espera más instrucciones en las próximas 24-48 horas hábiles.

¡Gracias por confiar en nosotros!

Atentamente,
El equipo de " . SITE_NAME . "
        ";
        
        // Enviar notificación por email al administrador
        $adminSubject = "Nueva Confirmación de Pago - Pedido {$orderNumber}";
        $adminMessage = "
Se ha recibido una nueva confirmación de pago:

Detalles del Pedido:
- Número de Pedido: {$orderNumber}
- Cliente: {$customerName}
- Email: {$customerEmail}
- Total del pedido: $" . number_format($expectedAmount, 2) . "

Detalles del Pago:
- Referencia/Número de operación: {$paymentReference}
- Fecha del pago: {$paymentDate}
- Monto transferido: $" . number_format($paymentAmount, 2) . "
- Banco utilizado: " . ($bankUsed === 'primary' ? 'Banco Principal' : 'Banco Alternativo') . "

Comentarios del cliente:
{$notes}

Acción requerida:
1. Verificar el depósito/transferencia
2. Confirmar que los datos coinciden
3. Cambiar el estatus del pedido a 'paid' si todo es correcto
4. Procesar y enviar el pedido

Dirección de envío:
{$order['shipping_address']}
{$order['city']}, {$order['state']} {$order['zip_code']}
        ";
        
        // Función simple para enviar emails (puedes usar PHPMailer para una solución más robusta)
        $customerEmailSent = mail($customerEmail, $subject, $message, 
            'From: ' . FROM_EMAIL . "\r\n" .
            'Reply-To: ' . ADMIN_EMAIL . "\r\n" .
            'Content-Type: text/plain; charset=UTF-8'
        );
        
        $adminEmailSent = mail(ADMIN_EMAIL, $adminSubject, $adminMessage,
            'From: ' . FROM_EMAIL . "\r\n" .
            'Content-Type: text/plain; charset=UTF-8'
        );
        
        // Redirigir a página de éxito
        $successMessage = 'Confirmación de pago recibida exitosamente. Te contactaremos pronto para confirmar tu pago.';
        redirectWithMessage('payment-success.php?order=' . $orderNumber, $successMessage, 'success');
        
    } catch (Exception $e) {
        error_log("Error al procesar confirmación de pago: " . $e->getMessage());
        redirectWithMessage('payment-confirmation.php?order=' . $orderNumber, 
            'Error al procesar la confirmación: ' . $e->getMessage(), 'error');
    }
} else {
    $errorMessage = implode('<br>', $errors);
    redirectWithMessage('payment-confirmation.php?order=' . $orderNumber, $errorMessage, 'error');
}
?>

