<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Sistema de Envío de Emails
 */
class EmailSystem {
    
    private static $adminEmail = 'admin@mitiendaonline.com';
    private static $fromEmail = 'noreply@mitiendaonline.com';
    private static $fromName = 'Mi Tienda Online';
    
    /**
     * Enviar email de confirmación de pago OXXO al cliente
     */
    public static function sendOxxoPaymentConfirmation($orderData, $oxxoReference) {
        $subject = "Confirmación de Pago OXXO - Pedido #{$orderData['order_number']}";
        $customerName = $orderData['customer_name'];
        $totalAmount = $orderData['total_amount'];
        
        $htmlBody = self::getOxxoEmailTemplate($orderData, $oxxoReference);
        $textBody = self::getOxxoEmailTextTemplate($orderData, $oxxoReference);
        
        return self::sendEmail($orderData['customer_email'], $subject, $htmlBody, $textBody);
    }
    
    /**
     * Enviar email de confirmación de pago OXXO al administrador
     */
    public static function sendOxxoAdminNotification($orderData, $oxxoReference) {
        $subject = "NUEVO PAGO OXXO - Pedido #{$orderData['order_number']}";
        $customerName = $orderData['customer_name'];
        
        $htmlBody = self::getAdminOxxoEmailTemplate($orderData, $oxxoReference);
        $textBody = self::getAdminOxxoEmailTextTemplate($orderData, $oxxoReference);
        
        return self::sendEmail(self::$adminEmail, $subject, $htmlBody, $textBody);
    }
    
    /**
     * Enviar email de confirmación cuando el pago es verificado
     */
    public static function sendPaymentVerifiedClient($orderData) {
        $subject = "¡Pago Confirmado! - Pedido #{$orderData['order_number']} en Proceso";
        
        $htmlBody = self::getPaymentVerifiedEmailTemplate($orderData);
        $textBody = self::getPaymentVerifiedEmailTextTemplate($orderData);
        
        return self::sendEmail($orderData['customer_email'], $subject, $htmlBody, $textBody);
    }
    
    /**
     * Enviar email de confirmación al admin cuando el pago es verificado
     */
    public static function sendPaymentVerifiedAdmin($orderData) {
        $subject = "PAGO VERIFICADO - Procesar Pedido #{$orderData['order_number']}";
        
        $htmlBody = self::getPaymentVerifiedAdminEmailTemplate($orderData);
        $textBody = self::getPaymentVerifiedAdminEmailTextTemplate($orderData);
        
        return self::sendEmail(self::$adminEmail, $subject, $htmlBody, $textBody);
    }
    
    /**
     * Enviar email genérico
     */
    private static function sendEmail($to, $subject, $htmlBody, $textBody = '') {
        $headers = [
            'From' => self::$fromName . ' <' . self::$fromEmail . '>',
            'Reply-To' => self::$fromEmail,
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/html; charset=UTF-8'
        ];
        
        // Para desarrollo local, registrar en log y también intentar envío real
        if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1') {
            self::logEmail($to, $subject, $htmlBody);
            
            // También intentar envío real si está configurado SMTP
            if (defined('SMTP_USERNAME') && !empty(SMTP_USERNAME) && defined('SMTP_PASSWORD') && !empty(SMTP_PASSWORD)) {
                $sent = mail($to, $subject, $htmlBody, implode("\r\n", $headers));
                self::logEmailAction($to, $subject, $sent ? 'SENT_SUCCESS' : 'SENT_FAILED');
                return $sent;
            } else {
                self::logEmailAction($to, $subject, 'DEVELOPMENT_MODE_NO_SMTP');
                return true; // Retorna true en desarrollo por simplicidad
            }
        }
        
        $sent = mail($to, $subject, $htmlBody, implode("\r\n", $headers));
        self::logEmailAction($to, $subject, $sent ? 'SENT_SUCCESS' : 'SENT_FAILED');
        return $sent;
    }
    
    /**
     * Log emails para desarrollo local
     */
    private static function logEmail($to, $subject, $body) {
        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/emails-' . date('Y-m-d') . '.log';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] TO: {$to}\nSUBJECT: {$subject}\n{$body}\n" . str_repeat('-', 80) . "\n";
        
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Template HTML para email de confirmación OXXO al cliente
     */
    private static function getOxxoEmailTemplate($orderData, $oxxoReference) {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Confirmación de Pago OXXO</title>
            <style>
                .email-container { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #ff6b35, #f7931e); color: white; padding: 30px; text-align: center; border-radius: 10px; margin-bottom: 20px; }
                .content { padding: 20px; background: #f9f9f9; border-radius: 10px; margin-bottom: 20px; }
                .reference-box { background: #fff; border: 3px dashed #ff6b35; padding: 20px; text-align: center; margin: 20px 0; border-radius: 10px; }
                .reference-number { font-size: 24px; font-weight: bold; color: #ff6b35; font-family: monospace; }
                .amount { font-size: 20px; color: #28a745; font-weight: bold; }
                .instructions { background: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
                .instructions ul { list-style: none; padding: 0; }
                .instructions li { padding: 10px 0; border-bottom: 1px solid #eee; }
                .instructions li:nth-child(even) { background: #f8f9fa; margin: 0 -20px; padding-left: 20px; padding-right: 20px; }
                .footer { text-align: center; color: #666; margin-top: 30px; }
            </style>
        </head>
        <body>
            <div class="email-container">
                <div class="header">
                    <h1>¡Confirma tu Pago en OXXO!</h1>
                    <p>Tu pedido #' . $orderData['order_number'] . ' está listo para pagarse</p>
                </div>
                
                <div class="content">
                    <h2>Hola ' . htmlspecialchars($orderData['customer_name']) . ',</h2>
                    <p>Gracias por tu compra. Tu pedido ha sido registrado exitosamente y está listo para el pago.</p>
                    
                    <div class="reference-box">
                        <h3>Tu Referencia de Pago:</h3>
                        <div class="reference-number">' . $oxxoReference . '</div>
                        <div class="amount">Monto: $' . number_format($orderData['total_amount'], 2) . '</div>
                    </div>
                    
                    <div class="instructions">
                        <h3>📋 Instrucciones para Pagar:</h3>
                        <ul>
                            <li>📍 Acerca a tu tienda OXXO más cercana</li>
                            <li>💳 Solicita realizar un pago</li>
                            <li>🔖 Proporciona esta referencia: ' . $oxxoReference . '</li>
                            <li>💰 Entrega la cantidad exacta: $' . number_format($orderData['total_amount'], 2) . '</li>
                            <li>📄 Conserva tu ticket/comprobante</li>
                            <li>⏰ Tu pedido será procesado en 24-48 horas</li>
                        </ul>
                    </div>
                    
                    <p><strong>⚠️ Importante:</strong> Conserva tu comprobante de pago como comprobante.</p>
                    <p><strong>⏰ Tiempo límite:</strong> Tienes 48 horas para realizar el pago.</p>
                </div>
                
                <div class="footer">
                    <p>Si tienes preguntas, contáctanos: soporte@mitiendaonline.com | (55) 1234-5678</p>
                    <p>Mi Tienda Online - © 2023</p>
                </div>
            </div>
        </body>
        </html>';
    }
    
    /**
     * Template de texto plano para email OXXO al cliente
     */
    private static function getOxxoEmailTextTemplate($orderData, $oxxoReference) {
        return "
Confirmación de Pago OXXO - Pedido #{$orderData['order_number']}

Hola {$orderData['customer_name']},

Tu pedido ha sido registrado exitosamente.

REFERENCIA DE PAGO: {$oxxoReference}
MONTO: $" . number_format($orderData['total_amount'], 2) . "

INSTRUCCIONES:
1. Ve a tu tienda OXXO más cercana
2. Solicita realizar un pago  
3. Proporciona esta referencia: {$oxxoReference}
4. Entrega la cantidad exacta: $" . number_format($orderData['total_amount'], 2) . "
5. Conserva tu ticket/comprobante
6. Tu pedido será procesado en 24-48 horas

IMPORTANTE: Conserva tu comprobante de pago
TIEMPO LÍMITE: 48 horas para realizar el pago

Contacto: soporte@mitiendaonline.com | (55) 1234-5678
Mi Tienda Online - © 2023";
    }
    
    /**
     * Template HTML para notificación de pago OXXO al admin
     */
    private static function getAdminOxxoEmailTemplate($orderData, $oxxoReference) {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Nuevo Pago OXXO - Pedido #' . $orderData['order_number'] . '</title>
            <style>
                .email-container { font-family: Arial, sans Sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #dc3545, #fd7e14); color: white; padding: 20px; text-align: center; border-radius: 10px; margin-bottom: 20px; }
                .order-details { background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
                .oxxo-info { background: #fff3cd; padding: 20px; border: 2px solid #ffc107; border-radius: 10px; }
                .action-required { background: #d1ecf1; border: 2px solid #17a2b8; padding: 15px; border-radius: 10px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class="email-container">
                <div class="header">
                    <h1>🔔 NUEVO PAGO OXXO REGISTRADO</h1>
                    <p>Se requiere verificación manual del pago</p>
                </div>
                
                <div class="order-details">
                    <h2>📋 Detalles del Pedido:</h2>
                    <p><strong>Número de Pedido:</strong> #' . $orderData['order_number'] . '</p>
                    <p><strong>Cliente:</strong> ' . htmlspecialchars($orderData['customer_name']) . '</p>
                    <p><strong>Email:</strong> ' . $orderData['customer_email'] . '</p>
                    <p><strong>Teléfono:</strong> ' . ($orderData['customer_phone'] ?? 'No proporcionado') . '</p>
                    <p><strong>Dirección:</strong> ' . htmlspecialchars($orderData['shipping_address']) . '</p>
                    <p><strong>Total:</strong> $' . number_format($orderData['total_amount'], 2) . '</p>
                    <p><strong>Fecha:</strong> ' . date('d/m/Y H:i:s', strtotime($orderData['created_at'])) . '</p>
                </div>
                
                <div class="oxxo-info">
                    <h3>🏪 Información de Pago OXXO:</h3>
                    <p><strong>Referencia:</strong> ' . $oxxoReference . '</p>
                    <p><strong>Monto:</strong> $' . number_format($orderData['total_amount'], 2) . '</p>
                    <p><strong>Estado:</strong> Pendiente de verificación</p>
                </div>
                
                <div class="action-required">
                    <h3>⚡ ACCIÓN REQUERIDA:</h3>
                    <p>El cliente realizará el pago en OXXO y necesita verificar el comprobante para procesar la orden.</p>
                    <p><strong>Procesamiento:</strong></p>
                    <ul>
                        <li>⏳ Esperar el pago del cliente en 48 horas</li>
                        <li>💳 Verificar el comprobante cuando el cliente lo envíe</li>
                        <li>✅ Cambiar estado a "pagado" cuando sea verificado</li>
                        <li>📦 Proceder con el envío del pedido</li>
                    </ul>
                </div>
                
                <p><a href="' . SITE_URL . '/admin/orders.php?order=' . $orderData['order_number'] . '" style="background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; display: inline-block;">Ver Pedido en Admin</a></p>
            </div>
        </body>
        </html>';
    }
    
    /**
     * Template de texto plano para notificación admin OXXO
     */
    private static function getAdminOxxoEmailTextTemplate($orderData, $oxxoReference) {
        return "
NUEVO PAGO OXXO - Pedido #{$orderData['order_number']}

DETALLES DEL PEDIDO:
- Cliente: {$orderData['customer_name']}
- Email: {$orderData['customer_email']}
- Teléfono: " . ($orderData['customer_phone'] ?? 'No proporcionado') . "
- Dirección: {$orderData['shipping_address']}
- Total: $" . number_format($orderData['total_amount'], 2) . "
- Fecha: " . date('d/m/Y H:i:s', strtotime($orderData['created_at'])) . "

INFORMACIÓN OXXO:
- Referencia: {$oxxoReference}
- Monto: $" . number_format($orderData['total_amount'], 2) . "
- Estado: Pendiente de verificación

ACCIÓN REQUERIDA:
El cliente realizará el pago en OXXO. Necesitas verificar el comprobante cuando lo envíe para procesar la orden.

Ver pedido: " . SITE_URL . "/admin/orders.php?order={$orderData['order_number']}";
    }
    
    /**
     * Template HTML para confirmación de pago verificado al cliente
     */
    private static function getPaymentVerifiedEmailTemplate($orderData) {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>¡Pago Confirmado! - Pedido #' . $orderData['order_number'] . '</title>
            <style>
                .email-container { font-family: Arial, sans Sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 30px; text-align: center; border-radius: 10px; margin-bottom: 20px; }
                .success-badge { background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 10px; text-align: center; margin: 20px 0; }
                .order-tracking { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0; }
                .next-steps { background: white; padding: 20px; border-left: 4px solid #28a745; }
                .footer { text-align: center; color: #666; margin-top: 30px; }
            </style>
        </head>
        <body>
            <div class="email-container">
                <div class="header">
                    <h1>✅ ¡PAGO CONFIRMADO!</h1>
                    <p>Tu pedido #' . $orderData['order_number'] . ' está en proceso</p>
                </div>
                
                <div class="success-badge">
                    <h2>🎉 ¡Gracias por tu pago!</h2>
                    <p>Hemos confirmado tu pago y tu pedido está siendo procesado.</p>
                </div>
                
                <div class="order-tracking">
                    <h3>📦 Estado de tu Pedido:</h3>
                    <p><strong>Pedido:</strong> #' . $orderData['product_name'] . '</p>
                    <p><strong>Monto:</strong> $' . number_format($orderData['total_amount'], 2) . '</p>
                    <p><strong>Estado:</strong> <span style="color: #28a745; font-weight: bold;">Pagado ✓</span></p>
                    <p><strong>Próximo paso:</strong> Preparación para envío</p>
                </div>
                
                <div class="next-steps">
                    <h3>🚀 ¿Qué sigue?</h3>
                    <ul>
                        <li>🔍 Estamos preparando tu pedido</li>
                        <li>📦 Te enviaremos información de seguimiento próximamente</li>
                        <li>🚚 Recibirás tu pedido en el plazo establecido</li>
                        <li>📞 Si tienes preguntas, contáctanos</li>
                    </ul>
                </div>
                
                <div class="footer">
                    <p><SITE_NAME></p>
                    <p>Contacto: soporte@mitiendaonline.com | (55) 1234-5678</p>
                    <p>Gracias por elegirnos 🛍️</p>
                </div>
            </div>
        </body>
        </html>';
    }
    
    /**
     * Template de texto plano para pago verificado al cliente
     */
    private static function getPaymentVerifiedEmailTextTemplate($orderData) {
        return "
¡PAGO CONFIRMADO! - Pedido #{$orderData['order_number']}

¡Gracias por tu pago! Tu pedido está siendo procesado.

PEDIDO #{{$orderData['order_number']}}
- Monto pagado: $" . number_format($orderData['total_amount'], 2) . "
- Estado: Pagado ✓
- Próximo paso: Preparación para envío

¿Qué sigue?
- Estamos preparando tu pedido
- Te enviaremos información de seguimiento
- Recibirás tu pedido en el plazo establecido

Contacto: soporte@mitiendaonline.com | (55) 1234-5678
Gracias por elegirnos 🛍️";
    }
    
    /**
     * Template HTML para confirmación de pago verificado al admin
     */
    private static function getPaymentVerifiedAdminEmailTemplate($orderData) {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>PAGO VERIFICADO - Procesar Pedido #' . $orderData['order_number'] . '</title>
            <style>
                .email-container { font-family: Arial, sans Sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #17a2b8, #6f42c1); color: white; padding: 20px; text-align: center; border-radius: 10px; margin-bottom: 20px; }
                .verified-badge { background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 10px; text-align: center; margin: 20px 0; }
                .order-info { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0; }
                .urgent-action { background: #fff3cd; border: 2px solid #ffc107; padding: 15px; border-radius: 10px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class="email-container">
                <div class="header">
                    <h1>💰 PAGO VERIFICADO</h1>
                    <p>Procesar Pedido #' . $orderData['order_number'] . ' inmediatamente</p>
                </div>
                
                <div class="verified-badge">
                    <h2>✅ PAGO CONFIRMADO</h2>
                    <p>El pago ha sido verificado y está listo para procesamiento</p>
                </div>
                
                <div class="order-info">
                    <h3>📋 Detalles del Pedido Verificado:</h3>
                    <p><strong>Pedido:</strong> #' . $orderData['order_number'] . '</p>
                    <p><strong>Cliente:</strong> ' . htmlspecialchars($orderData['customer_name']) . '</p>
                    <p><strong>Email:</strong> ' . $orderData['customer_email'] . '</p>
                    <p><strong>Monto:</strong> $' . number_format($orderData['total_amount'], 2) . '</p>
                    <p><strong>Método:</strong> OXXO Deposit</p>
                    <p><strong>Dirección:</strong> ' . htmlspecialchars($orderData['shipping_address']) . '</p>
                </div>
                
                <div class="urgent-action">
                    <h3>⚡ PROCESAMIENTO INMEDIATO REQUERIDO:</h3>
                    <ol>
                        <li>✅ El pago ha sido verificado</li>
                        <li>🔄 Cambiar estado a "pending_shipping"</li>
                        <li>📦 Preparar el pedido para envío</li>
                        <li>🚚 Generar etiqueta de envío</li>
                        <li>📧 Notificar al cliente con seguimiento</li>
                    </ol>
                </div>
                
                <p><a href="' . SITE_URL . '/admin/orders.php?order=' . $orderData['order_number'] . '" style="background: #28a745; color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; display: inline-block;">Procesar Pedido Ahora</a></p>
            </div>
        </body>
        </html>';
    }
    
    /**
     * Template de texto plano para pago verificado al admin
     */
    private static function getPaymentVerifiedAdminEmailTextTemplate($orderData) {
        return "
PAGO VERIFICADO - Procesar Pedido #{$orderData['order_number']}

✅ PAGO CONFIRMADO

Detalles del Pedido:
- Cliente: {$orderData['customer_name']}
- Email: {$orderData['customer_email']}
- Dirección: {$orderData['shipping_address']}
- Monto: $" . number_format($orderData['total_amount'], 2) . "
- Método: OXXO Deposit

PROCESAMIENTO INMEDIATO REQUERIDO:
1. El pago ha sido verificado ✓
2. Cambiar estado a 'pending_shipping'
3. Preparar el pedido para envío
4. Generar etiqueta de envío
5. Notificar al cliente con seguimiento

Procesar pedido: " . SITE_URL . "/admin/orders.php?order={$orderData['order_number']}";
    }
    
    /**
     * Registrar acción de email (éxito/fallo)
     */
    private static function logEmailAction($to, $subject, $status) {
        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $filename = $logDir . '/email-actions-' . date('Y-m-d') . '.log';
        $logLine = date('Y-m-d H:i:s') . " | $status | $to | $subject\n";
        file_put_contents($filename, $logLine, FILE_APPEND | LOCK_EX);
    }
}
?>
