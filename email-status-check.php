<?php
require_once 'config/config.php';
require_once 'includes/email-system.php';

echo "<h1>📧 CENTRO DE ESTADO DE EMAILS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;} 
.status-card{border:2px solid #ddd;padding:2rem;margin:2rem 0;border-radius:8px;background:white;}
.success{border-color:#28a745;background:#e8f5e8;}
.error{border-color:#dc3545;background:#ffebee;}
.info{border-color:#007bff;background:#e7f3ff;}
.warning{border-color:#ffc107;background:#fff3cd;}
.links{text-align:center;margin:2rem 0;}
.links a{display:inline-block;background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0.5rem;}
</style>";

echo "<div class='status-card info'>";
echo "<h2>📋 CONFIGURACIÓN ACTUAL DE EMAILS</h2>";
echo "<p><strong>Servidor SMTP:</strong> " . SMTP_HOST . "</p>";
echo "<p><strong>Puerto:</strong> " . SMTP_PORT . "</p>";
echo "<p><strong>Email origen:</strong> " . FROM_EMAIL . "</p>";
echo "<p><strong>Nombre origen:</strong> " . FROM_NAME . "</p>";

if (empty(SMTP_USERNAME) || SMTP_USERNAME === 'tu-email@gmail.com') {
    echo "<div class='warning' style='padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h3>⚠️ CONFIGURACIÓN PENDIENTE</h3>";
    echo "<p>El email no está configurado correctamente. Ve a <a href='setup-email.php'>setup-email.php</a> para configurarlo.</p>";
    echo "</div>";
} else {
    echo "<div class='success' style='padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h3>✅ CONFIGURACIÓN COMPLETADA</h3>";
    echo "<p>Las credenciales SMTP están configuradas</p>";
    echo "</div>";
}
echo "</div>";

echo "<div class='status-card'>";
echo "<h2>🔍 VERIFICAR CORREOS POR CATEGORÍA</h2>";
echo "<p>A continuación puedes verificar dónde y cómo se envían los diferentes tipos de correos:</p>";

echo "<h3>📦 CORREOS DE PEDIDOS:</h3>";
echo "<ul>";
echo "<li><strong>Confirmación cliente:</strong> Se envía desde checkout.php cuando se completa un pedido</li>";
echo "<li><strong>Notificación admin:</strong> Se envía al admin cuando hay un pedido pendiente</li>";
echo "<li><strong>Confirmación pago:</strong> Se envía cuando el admin confirma el pago</li>";
echo "</ul>";

echo "<h3>💳 CORREOS DE PAGO OXXO:</h3>";
echo "<ul>";
echo "<li><strong>Instrucciones OXXO:</strong> Se envía al cliente con las instrucciones de pago</li>";
echo "<li><strong>Admin notification:</strong> Se envía al admin sobre nuevos pagos pendientes</li>";
echo "</ul>";
echo "</div>";

echo "<div class='status-card'>";
echo "<h2>📱 SIMULADORES Y HERRAMIENTAS</h2>";
echo "<p>Usa estas herramientas para probar y verificar emails:</p>";
echo "<ul>";
echo "<li><strong>Email Simulator:</strong> simulador-correos.php - Ve todos los emails que se generarían</li>";
echo "<li><strong>Email Center:</strong> email-center.php - Centro de emails locales (modo desarrollo)</li>";
echo "<li><strong>Test Real:</strong> email-test-real.php - Envía email real de prueba</li>";
echo "<li><strong>Diagnostic:</strong> debug-mail-problem.php - Diagnostica problemas de email</li>";
echo "</ul>";
echo "</div>";

echo "<div class='status-card'>";
echo "<h2>📊 LOGS Y SEGUIMIENTO</h2>";

// Verificar si hay logs disponibles
$logPath = __DIR__ . '/logs/';
if (is_dir($logPath)) {
    $logFiles = scandir($logPath);
    $emailLogs = array_filter($logFiles, function($file) {
        return strpos($file, 'email') !== false;
    });
    
    if (count($emailLogs) > 0) {
        echo "<div class='success' style='padding:1rem;margin:1rem 0;border-radius:4px;'>";
        echo "<h3>📝 LOGS DISPONIBLES</h3>";
        foreach ($emailLogs as $log) {
            $logFile = $logPath . $log;
            if (is_file($logFile)) {
                $size = filesize($logFile);
                $modified = date('Y-m-d H:i:s', filemtime($logFile));
                echo "<p>📄 {$log} (Tamaño: {$size} bytes, Modificado: {$modified})</p>";
            }
        }
        echo "</div>";
    } else {
        echo "<p>No hay logs de email específicos aún</p>";
    }
} else {
    echo "<p>Directorio de logs no existe</p>";
}

echo "</div>";

echo "<div class='status-card'>";
echo "<h2>🌐 DIRECTORIOS DONDE SE GUARDAN EMAILS</h2>";
echo "<ul>";
echo "<li><strong>Emails enviados:</strong> check-email-status.php</li>";
echo "<li><strong>Configuración SMTP:</strong> config/config.php</li>";
echo "<li><strong>Sistema de emails:</strong> includes/email-system.php</li>";
echo "</ul>";
echo "</div>";

echo "<div class='links'>";
echo "<h3>🚀 ENLACES PARA VERIFICAR EMAILS</h3>";
echo "<a href='simulador-correos.php'>🎭 SIMULADOR DE CORREOS</a>";
echo "<a href='email-center.php'>📧 CENTRO DE EMAILS</a>";
echo "<a href='email-test-real.php'>📮 TEST REAL</a>";
echo "<a href='check-email-status.php'>❓ DIAGNÓSTICO</a>";
echo "<a href='checkout.php'>🛒 HACER PEDIDO</a>";
echo "</div>";
?>

