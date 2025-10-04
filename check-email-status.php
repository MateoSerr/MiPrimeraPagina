<?php
require_once 'config/config.php';

echo "<h1>🔍 Diagnóstico Completo de Correos</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;} .section{border:1px solid #ccc;padding:1rem;margin:1rem 0;} .success{background:#d4edda;border-color:#c3e6cb;} .warning{background:#fff3cd;border-color:#ffeaa7;} .error{background:#f8d7da;border-color:#f5c6cb;} .info{background:#e1f5fe;border-color:#bbdefb;} code{background:#f8f9fa;padding:0.2rem 0.4rem;border-radius:3px;}</style>";

echo "<div class='section'>";
echo "<h2>🔧 Estado de Configuración:</h2>";

// Verificar si está configurado
$username = defined('SMTP_USERNAME') ? SMTP_USERNAME : 'NO DEFINIDO';
$password = defined('SMTP_PASSWORD') ? (SMTP_PASSWORD ? 'CONFIGURADO (+' . strlen(SMTP_PASSWORD) . ' caracteres)' : 'VACÍO') : 'NO DEFINIDO';
$from_email = defined('FROM_EMAIL') ? FROM_EMAIL : 'NO DEFINIDO';
$host = defined('SMTP_HOST') ? SMTP_HOST : 'NO DEFINIDO';

echo "<ul>";
echo "<li><strong>SMTP_HOST:</strong> $host</li>";
echo "<li><strong>SMTP_USERNAME:</strong> <code>$username</code></li>";
echo "<li><strong>SMTP_PASSWORD:</strong> $password</li>";
echo "<li><strong>FROM_EMAIL:</strong> <code>$from_email</code></li>";
echo "</ul>";
echo "</div>";

// Determinar estado
$isConfigured = !empty($username) && !empty($password) && $username !== 'tu-email@gmail.com' && $password !== 'tu-contraseña-de-app';

if ($isConfigured) {
    echo "<div class='section success'>";
    echo "<h2>✅ ¡CONFIGURADO CORRECTAMENTE!</h2>";
    echo "<p>Tu sistema de correos está configurado y <strong>DEBERÍA FUNCIONAR</strong>.</p>";
    echo "</div>";
} else {
    echo "<div class='section error'>";
    echo "<h2>❌ NO ESTÁ CONFIGURADO</h2>";
    echo "<p><strong>Los correos NO SE ENVIARÁN porque faltan credenciales.</strong></p>";
    echo "</div>";
}

echo "<div class='section'>";
echo "<h2>🧪 Test Real de Envío:</h2>";
echo "<form method='POST'>";
echo "<p>Ingresa un email real para probar:</p>";
echo "<input type='email' name='test_email' placeholder='tu-email@gmail.com' required style='width:300px;padding:0.5rem;border:1px solid #ccc;'>";
echo "<br><br>";
echo "<button type='submit' name='send_test' style='background:#28a745;color:white;padding:0.75rem 1.5rem;border:none;border-radius:4px;cursor:pointer;'>📤 Enviar Correo Real</button>";
echo "</form>";
echo "</div>";

// Probar envío si se solicita
if (isset($_POST['send_test']) && $_POST['test_email']) {
    $testEmail = $_POST['test_email'];
    
    echo "<div class='section info'>";
    echo "<h3>📤 Resultado del Test:</h3>";
    
    try {
        require_once 'includes/email-system.php';
        
        $orderData = [
            'order_number' => 'TEST-' . date('YmdHis'),
            'customer_name' => 'Cliente de Prueba',
            'customer_email' => $testEmail,
            'total_amount' => 99.99
        ];
        
        echo "<p>🔄 Enviando correo a: <strong>$testEmail</strong>...</p>";
        
        // Configurar headers para test
        $headers = [
            'From' => FROM_NAME . ' <' . FROM_EMAIL . '>',
            'Reply-To' => FROM_EMAIL,
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/html; charset=UTF-8'
        ];
        
        $subject = "Test - Confirmación de Pedido Prueba";
        $htmlBody = "<h1>🎉 ¡Este es un correo de prueba!</h1>";
        $htmlBody .= "<p>Si recibiste este correo, tu sistema está funcionando correctamente.</p>";
        $htmlBody .= "<p><strong>Configurado en:</strong> " . date('Y-m-d H:i:s') . "</p>";
        
        $result = mail($testEmail, $subject, $htmlBody, implode("\r\n", $headers));
        
        if ($result) {
            echo "<h4 style='color:green;'>✅ ¡CORREO ENVIADO EXITOSAMENTE!</h4>";
            echo "<ul>";
            echo "<li>📧 Email enviado a: <strong>$testEmail</strong></li>";
            echo "<li>⏰ Hora: " . date('Y-m-d H:i:s') . "</li>";
            echo "<li>📨 Asunto: <strong>$subject</strong></li>";
            echo "</ul>";
            echo "<p><strong>✨ ¿Qué hacer ahora?</strong></p>";
            echo "<ol>";
            echo "<li>🗂️ Revisa tu bandeja de entrada en <strong>$testEmail</strong></li>";
            echo "<li>📁 OJO: Revisa también la carpeta de SPAM</li>";
            echo "<li>📧 Si NO aparece, revisa que la configuración sea correcta</li>";
            echo "</ol>";
        } else {
            echo "<h4 style='color:red;'>❌ ERROR EN EL ENVÍO</h4>";
            echo "<ul>";
            echo "<li>🚨 El servidor no pudo enviar el correo</li>";
            echo "<li>🔧 Verifica tu configuración SMTP</li>";
            echo "<li>📧 Revisa que las credenciales sean correctas</li>";
            echo "</ul>";
        }
        
    } catch (Exception $e) {
        echo "<h4 style='color:red;'>❌ ERROR: " . $e->getMessage() . "</h4>";
    }
    
    echo "</div>";
}

echo "<div class='section'>";
echo "<h2>📊 Diagnóstico del Sistema:</h2>";

// Verificar configuración PHP
echo "<h3>🐘 Configuración PHP:</h3>";
echo "<ul>";
echo "<li><strong>mail():</strong> " . (function_exists('mail') ? '✅ Disponible' : '❌ No disponible') . "</li>";
echo "<li><strong>SMTP:</strong> " . (ini_get('SMTP') ? ini_get('SMTP') : 'No configurado en php.ini') . "</li>";
echo "<li><strong>smtp_port:</strong> " . ini_get('smtp_port') . "</li>";
echo "<li><strong>sendmail_path:</strong> " . ini_get('sendmail_path') . "</li>";
echo "</ul>";

// Verificar servidor
echo "<h3>🖥️ Servidor:</h3>";
echo "<ul>";
echo "<li><strong>Servidor:</strong> " . $_SERVER['HTTP_HOST'] . "</li>";
echo "<li><strong>Sistema:</strong> " . php_uname('s') . "</li>";
echo "<li><strong>Modo:</strong> " . ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1' ? 'Desarrollo Local' : 'Producción') . "</li>";
echo "</ul>";
echo "</div>";

echo "<div class='section'>";
echo "<h2>🔧 Para que funcionen los correos:</h2>";

if (!$isConfigured) {
    echo "<div class='warning'>";
    echo "<h3>⚠️ FALTA CONFIGURAR:</h3>";
    echo "<ol>";
    echo "<li>📧 Ve a <code>setup-email.php</code></li>";
    echo "<li>💻 Crea contraseña de app en Gmail</li>";
    echo "<li>📝 Configura tu email y contraseña</li>";
    echo "<li>🧪 Prueba con el botón de arriba</li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div class='success'>";
    echo "<h3>✅ TODO LISTO:</h3>";
    echo "<p>Tu configuración parece correcta. Los correos deberían funcionar tanto en checkout como en verificaciones de pago.</p>";
    echo "</div>";
}
echo "</div>";

// Verificar logs
echo "<div class='section'>";
echo "<h2>📝 Revisar Logs:</h2>";
$logDir = __DIR__ . '/logs';
if (is_dir($logDir)) {
    $files = array_diff(scandir($logDir), ['.', '..']);
    if (count($files) > 0) {
        echo "<p>📄 Archivos de log encontrados:</p>";
        echo "<ul>";
        foreach ($files as $file) {
            if (strpos($file, 'email') !== false) {
                echo "<li><a href='logs/$file' target='_blank' style='color:#007bff;'>$file</a></li>";
            }
        }
        echo "</ul>";
    } else {
        echo "<p>No hay logs de correos aún.</p>";
    }
} else {
    echo "<p>La carpeta de logs no existe todavía.</p>";
}
echo "</div>";

echo "<div style='margin-top:2rem;text-align:center;'>";
echo "<p><strong>🧪 ¿Conclusión?</strong></p>";
if ($isConfigured) {
    echo "<p style='color:green;font-weight:bold;'>✅ Tu sistema TIENE configurado para enviar correos reales</p>";
    echo "<p><a href='cart.php' style='background:#007bff;color:white;padding:10px 20px;text-decoration:none;border-radius:4px;margin:0.25rem;'>🛒 Probar Checkout Real</a></p>";
} else {
    echo "<p style='color:orange;font-weight:bold;'>⚠️ Tu sistema NO tiene configurado para enviar correos reales</p>";
    echo "<p><a href='setup-email.php' style='background:#28a745;color:white;padding:10px 20px;text-decoration:none;border-radius:4px;margin:0.25rem;'>🔧 Configurar Ahora</a></p>";
}
echo "</div>";
?>

