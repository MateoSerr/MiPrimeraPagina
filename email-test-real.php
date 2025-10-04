<?php
require_once 'includes/email-system.php';
require_once 'includes/functions.php';

echo "<h2>📧 Test Real de Envío de Correos</h2>";

// Verificar si estamos en localhost
echo "<p><strong>Servidor actual:</strong> " . $_SERVER['HTTP_HOST'] . "</p>";

if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1') {
    echo "<div style='background: #fff3cd; padding: 1rem; border-radius: 5px; margin: 1rem 0;'>";
    echo "<h3>⚠️ Modo Desarrollo Local Detectado</h3>";
    echo "<p><strong>Los correos NO se envían realmente en localhost por seguridad.</strong></p>";
    echo "<p>En su lugar, se registran en carpetas de logs para desarrollo.</p>";
    echo "</div>";
}

// Datos de prueba
$orderData = [
    'order_number' => 'TEST' . date('YmdHis'),
    'customer_name' => 'Cliente de Prueba',
    'customer_email' => 'test@example.com',
    'total_amount' => 999.99,
    'payment_method' => 'oxxo_deposit'
];

// Test correo pre-confirmación
echo "<h3>🛒 Probando Pre-Confirmación:</h3>";
try {
    $result1 = EmailSystem::sendOxxoPaymentConfirmation($orderData, 'OXXOTEST123');
    echo "<p style='color: green;'>✅ Resultado: " . ($result1 ? 'Éxito' : 'Fallo') . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

// Test correo admin
echo "<h3>👥 Probando Notificación Admin:</h3>";
try {
    $result2 = EmailSystem::sendAdminPaymentNotification($orderData, 'OXXOTEST123');
    echo "<p style='color: green;'>✅ Resultado: " . ($result2 ? 'Éxito' : 'Fallo') . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

// Verificar configuración
echo "<h3>🔧 Configuración Actual:</h3>";
echo "<ul>";
echo "<li><strong>SMTP_HOST:</strong> " . (defined('SMTP_HOST') ? SMTP_HOST : 'No definido') . "</li>";
echo "<li><strong>SMTP_USERNAME:</strong> " . (defined('SMTP_USERNAME') ? (SMTP_USERNAME ? 'Configurado' : 'VACÍO') : 'No definido') . "</li>";
echo "<li><strong>SMTP_PASSWORD:</strong> " . (defined('SMTP_PASSWORD') ? (SMTP_PASSWORD ? 'Configurado' : 'VACÍO') : 'No definido') . "</li>";
echo "<li><strong>FROM_EMAIL:</strong> " . (defined('FROM_EMAIL') ? FROM_EMAIL : 'No definido') . "</li>";
echo "</ul>";

// Verificar logs
echo "<h3>📝 Verificar Logs:</h3>";
$logDir = __DIR__ . '/logs';
if (is_dir($logDir)) {
    $files = scandir($logDir);
    $emailLogs = array_filter($files, function($file) {
        return strpos($file, 'email-') === 0;
    });
    
    if (count($emailLogs) > 0) {
        echo "<p>📄 Archivos de log encontrados:</p>";
        echo "<ul>";
        foreach ($emailLogs as $log) {
            echo "<li><a href='logs/$log' target='_blank'>$log</a></li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No hay archivos de log de correos aún.</p>";
    }
} else {
    echo "<p>La carpeta de logs no existe. Se creará automáticamente.</p>";
}

// Probar envío con configuración real
echo "<h3>📧 Test de Envío Real:</h3>";
echo "<form method='POST'>";
echo "<p>Para probar con tu email real:</p>";
echo "<input type='email' name='real_email' placeholder='tu-email@gmail.com' style='padding: 0.5rem; margin: 0.25rem; border: 1px solid #ccc;'>";
echo "<br>";
echo "<button type='submit' name='test_real' style='padding: 0.5rem 1rem; margin: 0.5rem 0; background: #28a745; color: white; border: none; cursor: pointer;'>📤 Enviar Correo Real</button>";
echo "</form>";

if (isset($_POST['test_real']) && $_POST['real_email']) {
    $realEmail = $_POST['real_email'];
    
    echo "<div style='background: #e1f5fe; padding: 1rem; margin: 1rem 0;'>";
    echo "<h4>📤 Intentando envío real a: $realEmail</h4>";
    
    $orderData['customer_email'] = $realEmail;
    
    try {
        // Cambiar temporalmente el modo para forzar envío real
        $_SERVER['HTTP_HOST'] = 'production.com'; // Simular producción
        
        $result = EmailSystem::sendOxxoPaymentConfirmation($orderData, 'REAL_TEST');
        
        if ($result) {
            echo "<p style='color: green;'>✅ ¡Correo enviado exitosamente!</p>";
            echo "<p>⚠️ <strong>Advertencia:</strong> Esto puede fallar si no tienes configurado SMTP correctamente.</p>";
        } else {
            echo "<p style='color: red;'>❌ Fallo en el envío.</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    }
    echo "</div>";
}

echo "<hr>";
echo "<h3>🚀 Soluciones:</h3>";
echo "<ol>";
echo "<li><strong>Para Desarrollo:</strong> Los correos se guardan en logs (revisa la carpeta logs/)</li>";
echo "<li><strong>Para Producción:</strong> Configura SMTP_USERNAME y SMTP_PASSWORD en config/config.php</li>";
echo "<li><strong>Alternativa:</strong> Usar servicios como Gmail SMTP, SendGrid, o Mailgun</li>";
echo "</ol>";

echo "<div style='margin-top: 2rem;'>";
echo "<p><strong>📧 Para que funcione completamente:</strong></p>";
echo "<p>1. Ve a <code>config/config.php</code></p>";
echo "<p>2. Completa <code>SMTP_USERNAME</code> y <code>SMTP_PASSWORD</code></p>";
echo "<p>3. Configura tu servidor de correo preferido</p>";
echo "</div>";
?>

