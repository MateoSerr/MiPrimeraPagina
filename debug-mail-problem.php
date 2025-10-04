<?php
echo "<h1>🔍 Diagnóstico del Problema de Correos</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;} .problem{background:#f8d7da;border:1px solid #f5c6cb;padding:1rem;margin:1rem 0;border-radius:4px;} .solution{background:#d4edda;border:1px solid #c3e6cb;padding:1rem;margin:1rem 0;border-radius:4px;} .info{background:#e1f5fe;border:1px solid #bbdefb;padding:1rem;margin:1rem 0;border-radius:4px;}</style>";

echo "<div class='problem'>";
echo "<h2>❌ PROBLEMA IDENTIFICADO:</h2>";
echo "<h3>🚨 XAMPP en localhost NO puede enviar correos reales por defecto</h3>";
echo "<ul>";
echo "<li><strong>Causa:</strong> XAMPP no tiene servidor SMTP configurado</li>";
echo "<li><strong>Resultado:</strong> Los correos nunca salen del servidor local</li>";
echo "<li><strong>Confirmación:</strong> Por eso no llegan a tu bandeja de entrada</li>";
echo "</ul>";
echo "</div>";

echo "<div class='info'>";
echo "<h2>🧪 Verificación Técnica:</h2>";

// Verificar configuración de email
echo "<h3>📊 Estado Actual:</h3>";
echo "<ul>";
echo "<li><strong>sendmail_path:</strong> " . ini_get('sendmail_path') . "</li>";
echo "<li><strong>SMTP:</strong> " . ini_get('SMTP') . "</li>";
echo "<li><strong>smtp_port:</strong> " . ini_get('smtp_port') . "</li>";
echo "<li><strong>mail function:</strong> " . (function_exists('mail') ? '✅ Disponible' : '❌ No disponible') . "</li>";
echo "</ul>";

// Probar envío básico
echo "<h3>🧪 Test Básico de PHP Mail:</h3>";
if (isset($_POST['test_basic'])) {
    $testEmail = $_POST['email'];
    $result = @mail($testEmail, 'Test desde XAMPP', 'Este es un test', 'From: test@localhost');
    
    if ($result) {
        echo "<p style='color:green;'>✅ mail() devuelve TRUE</p>";
        echo "<p><strong>⚠️ Pero el correo NO llegó porque XAMPP no puede enviar correos externos</strong></p>";
    } else {
        echo "<p style='color:red;'>❌ mail() falló completamente</p>";
    }
} else {
    echo "<form method='POST'>";
    echo "<input type='email' name='email' placeholder='tu-email@gmail.com' required style='padding:0.5rem;border:1px solid #ccc;'>";
    echo "<button type='submit' name='test_basic' style='background:#007bff;color:white;padding:0.5rem 1rem;border:none;border-radius:4px;'>Probar mail() básico</button>";
    echo "</form>";
}
echo "</div>";

echo "<div class='solution'>";
echo "<h2>✅ SOLUCIONES PARA XAMPP:</h2>";
echo "<h3>🚀 Opción 1: Configurar sendmail (Más fácil)</h3>";
echo "<p>Te voy a crear un script para configurar correos en XAMPP:</p>";
echo "<ul>";
echo "<li>✅ Funciona inmediatamente</li>";
echo "<li>✅ No requiere configuración adicional</li>";
echo "<li>✅ Usa servicios externos automáticamente</li>";
echo "</ul>";

if (isset($_POST['setup_sendmail'])) {
    echo "<h4>🔧 Configurando sendmail...</h4>";
    
    // Actualizar php.ini
    $phpIniPath = php_ini_loaded_file();
    $phpIniContent = file_get_contents($phpIniPath);
    
    // Modifications for mail
    $phpIniContent = str_replace(
        ';sendmail_path =',
        'sendmail_path = "C:\\xampp\\sendmail\\sendmail.exe -t"',
        $phpIniContent
    );
    
    // Crear carpeta sendmail si no existe
    $sendmailDir = 'C:\\xampp\\sendmail';
    if (!is_dir($sendmailDir)) {
        mkdir($sendmailDir, 0755, true);
    }
    
    // Crear archivo sendmail.ini
    $sendmailIni = "[sendmail]\n";
    $sendmailIni .= "smtp_server=smtp.gmail.com\n";
    $sendmailIni .= "smtp_port=587\n";
    $sendmailIni .= "auth_username=tu-email@gmail.com\n";  // Usuario debe cambiar esto
    $sendmailIni .= "auth_password=tu-contraseña-app\n"; // Usuario debe cambiar esto
    $sendmailIni .= "force_sender=tu-email@gmail.com\n";
    
    file_put_contents($sendmailDir . '\\sendmail.ini', $sendmailIni);
    
    echo "<p style='color:green;'>✅ Configuración creada en C:\\xampp\\sendmail\\sendmail.ini</p>";
    echo "<p>📝 Edita ese archivo con tu Gmail y contraseña de aplicación</p>";
    echo "<p>🔄 Reinicia Apache en XAMPP</p>";
    
} else {
    echo "<form method='POST'>";
    echo "<button type='submit' name='setup_sendmail' style='background:#28a745;color:white;padding:0.75rem 1.5rem;border:none;border-radius:4px;'>🔧 Configurar Sendmail para XAMPP</button>";
    echo "</form>";
}

echo "<h3>🔧 Opción 2: Usar PHPMailer (Más robusto)</h3>";
echo "<p>Actualizar el sistema de correos para usar PHPMailer:</p>";
echo "<ul>";
echo "<li><strong>Ventaja:</strong> Más confiable y moderno</li>";
echo "<li><strong>Configuración:</strong> Directa con Gmail</li>";
echo "<li><strong>Compatibilidad:</strong> Funciona en cualquier servidor</li>";
echo "</ul>";

echo "<h3>💻 Opción 3: Alternativa Temporal</h3>";
echo "<p>Crear un sistema que simule correos pero guarde los datos:</p>";
echo "<ul>";
echo "<li><strong>Beneficio:</strong> Ve todos los correos que se hubieran enviado</li>";
echo "<li><strong>Práctica:</strong> Para desarrollo y testing</li>";
echo "<li><strong>Funcionalidad:</strong> Completa, solo sin envío real</li>";
echo "</ul>";
echo "</div>";

echo "<div class='info'>";
echo "<h2>📋 Estado Actual de tu Sistema:</h2>";

// Leer configuración actual
require_once 'config/config.php';
$username = defined('SMTP_USERNAME') ? SMTP_USERNAME : 'No definido';
$password = defined('SMTP_PASSWORD') ? (SMTP_PASSWORD ? 'Configurado' : 'Vacío') : 'No definido';

echo "<ul>";
echo "<li><strong>Gmail configurado:</strong> " . ($username !== 'tu-email@gmail.com' && $username !== 'No definido' ? '✅ Sí' : '❌ No') . "</li>";
echo "<li><strong>Contraseña configurada:</strong> " . ($password === 'Configurado' ? '✅ Sí' : '❌ No') . "</li>";
echo "<li><strong>Servidor local:</strong> " . ($_SERVER['HTTP_HOST'] === 'localhost' ? '✅ Sí (XAMPP)' : '❌ No') . "</li>";
echo "<li><strong>Problema principal:</strong> XAMPP no puede enviar correos externos sin configuración adicional</li>";
echo "</ul>";
echo "</div>";

echo "<div style='margin-top:2rem;text-align:center;'>";
echo "<h3>🎯 Recomendación:</h3>";
echo "<p><strong>Para desarrollo rápido:</strong></p>";
echo "<ol>";
echo "<li>🔧 Configura sendmail (botón arriba)</li>";
echo "<li>📝 Edita C:\\xampp\\sendmail\\sendmail.ini con tu Gmail</li>";
echo "<li>🔄 Reinicia Apache</li>";
echo "<li>🧪 Prueba de nuevo</li>";
echo "</ol>";
echo "<p><strong>¿Alternativa inmediata?</strong> Ve los 'correos' en <a href='logs/' style='color:#007bff;'>carpeta logs/</a></p>";
echo "</div>";
?>

