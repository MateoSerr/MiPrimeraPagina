<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar Correos - Mi Tienda Online</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 2rem; max-width: 800px; margin: 0 auto; }
        .step { background: #f8f9fa; padding: 1.5rem; margin: 1rem 0; border-radius: 8px; border-left: 4px solid #007bff; }
        .step h3 { margin-top: 0; color: #007bff; }
        .form-group { margin: 1rem 0; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 0.5rem; }
        .form-group input { width: 100%; padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px; font-size: 1rem; }
        .btn { background: #28a745; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .btn:hover { background: #1e7e34; }
        .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 1rem; border-radius: 4px; margin: 1rem 0; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; padding: 1rem; border-radius: 4px; margin: 1rem 0; }
        .error { background: #f8d7da; border: 1px solid #f5c6cb; padding: 1rem; border-radius: 4px; margin: 1rem 0; }
        code { background: #e9ecef; padding: 0.2rem 0.4rem; border-radius: 3px; font-family: monospace; }
    </style>
</head>
<body>
    <h1>📧 Configuración Fácil de Correos</h1>
    
    <?php
    // Procesar formulario si se envió
    if ($_POST && isset($_POST['gmail']) && isset($_POST['password'])) {
        $gmail = $_POST['gmail'];
        $password = $_POST['password'];
        
        if (!empty($gmail) && !empty($password)) {
            // Actualizar config.php
            $configFile = __DIR__ . '/config/config.php';
            $configContent = file_get_contents($configFile);
            
            // Replace placeholders
            $configContent = str_replace("define('SMTP_USERNAME', 'tu-email@gmail.com');", "define('SMTP_USERNAME', '$gmail');", $configContent);
            $configContent = str_replace("define('SMTP_PASSWORD', 'tu-contraseña-de-app');", "define('SMTP_PASSWORD', '$password');", $configContent);
            $configContent = str_replace("define('FROM_EMAIL', 'tu-email@gmail.com');", "define('FROM_EMAIL', '$gmail');", $configContent);
            
            file_put_contents($configFile, $configContent);
            
            echo '<div class="success">';
            echo '<h3>✅ ¡Configuración Guardada!</h3>';
            echo '<p>Los correos están configurados con Gmail SMTP.</p>';
            echo '</div>';
        } else {
            echo '<div class="error">';
            echo '<h3>❌ Campos Obligatorios</h3>';
            echo '<p>Por favor completa tu Gmail y contraseña de aplicación.</p>';
            echo '</div>';
        }
    }
    ?>
    
    <div class="step">
        <h3>🔐 Paso 1: Crear Contraseña de Aplicación en Gmail</h3>
        <ol>
            <li>Ve a <strong>myaccount.google.com</strong></li>
            <li>Sección <strong>"Seguridad"</strong></li>
            <li><strong>"Iniciar sesión en Google"</strong> → <strong>"Autenticación de 2 factores"</strong></li>
            <li><strong>"Contraseñas de aplicaciones"</strong></li>
            <li><strong>"Seleccionar aplicación"</strong> → <strong>"Correo"</strong></li>
            <li><strong>"Seleccionar dispositivo"</strong> → <strong>"Otro (nombre personalizado)"</strong></li>
            <li>Escribe: <code>Tienda Online</code></li>
            <li>Obtendrás una contraseña de 16 caracteres como: <code>abcd efgh ijkl mnop</code></li>
        </ol>
        
        <div class="warning">
            <strong>⚠️ Importante:</strong> Necesitas tener la autenticación de 2 factores activada en tu cuenta Gmail para crear contraseñas de aplicación.
        </div>
    </div>
    
    <div class="step">
        <h3>⚙️ Paso 2: Configurar en Mi Tienda Online</h3>
        
        <form method="POST">
            <div class="form-group">
                <label for="gmail">📧 Tu Gmail:</label>
                <input type="email" id="gmail" name="gmail" placeholder="tu-email@gmail.com" required>
            </div>
            
            <div class="form-group">
                <label for="password">🔑 Contraseña de Aplicación:</label>
                <input type="password" id="password" name="password" placeholder="abcd efgh ijkl mnop" required>
                <small>La contraseña de 16 caracteres que generaste en el paso 1 (con espacios)</small>
            </div>
            
            <button type="submit" class="btn">💾 Guardar Configuración</button>
        </form>
        
        <div class="steps">
            <?php
            // Verificar configuración actual
            require_once 'config/config.php';
            
            echo "<h4>📋 Configuración Actual:</h4>";
            echo "<ul>";
            echo "<li><strong>Gmail:</strong> " . (defined('SMTP_USERNAME') ? SMTP_USERNAME : 'No configurado') . "</li>";
            echo "<li><strong>Contraseña:</strong> " . (defined('SMTP_PASSWORD') && !empty(SMTP_PASSWORD) ? 'Configurada' : 'No configurada') . "</li>";
            echo "<li><strong>Servidor:</strong> " . (defined('SMTP_HOST') ? SMTP_HOST : 'No configurado') . "</li>";
            echo "</ul>";
            ?>
        </div>
    </div>
    
    <div class="step">
        <h3>🧪 Paso 3: Probar envío de correo</h3>
        
        <?php if (defined('SMTP_USERNAME') && !empty(SMTP_USERNAME) && defined('SMTP_PASSWORD') && !empty(SMTP_PASSWORD)): ?>
            <p>✅ ¡Gmail configurado! Ahora puedes probar envío real.</p>
            
            <form method="POST" style="margin: 1rem 0;">
                <input type="hidden" name="test_email" value="1">
                <div class="form-group">
                    <label for="test_to">📧 Email de prueba:</label>
                    <input type="email" id="test_to" name="test_to" placeholder="email@ejemplo.com" required>
                </div>
                <button type="submit" class="btn">📤 Enviar Correo de Prueba</button>
            </form>
            
            <?php
            // Test de envío
            if (isset($_POST['test_email']) && isset($_POST['test_to'])) {
                require_once 'includes/email-system.php';
                
                $testEmail = $_POST['test_to'];
                $orderData = [
                    'order_number' => 'TEST-' . time(),
                    'customer_name' => 'Cliente de Prueba',
                    'customer_email' => $testEmail,
                    'total_amount' => 99.99
                ];
                
                echo '<div style="background: #e1f5fe; padding: 1rem; border-radius: 4px; margin: 1rem 0;">';
                echo '<h4>📤 Enviando correo de prueba...</h4>';
                
                try {
                    $result = EmailSystem::sendOxxoPaymentConfirmation($orderData, 'OXXOTEST123');
                    
                    if ($result) {
                        echo '<p style="color: green;">✅ ¡Correo enviado exitosamente!</p>';
                        echo '<p>Revisa la bandeja de entrada de <strong>' . $testEmail . '</strong></p>';
                        echo '<p>También revisa la carpeta de spam si no lo ves.</p>';
                    } else {
                        echo '<p style="color: red;">❌ Error al enviar correo</p>';
                        echo '<p>Verifica que la configuración de Gmail sea correcta.</p>';
                    }
                } catch (Exception $e) {
                    echo '<p style="color: red;">❌ Error: ' . $e->getMessage() . '</p>';
                }
                echo '</div>';
            }
            ?>
            
        <?php else: ?>
            <p>Configura tu Gmail arriba para poder probar el envío de correos.</p>
        <?php endif; ?>
    </div>
    
    <div class="step">
        <h3>🎯 ¡Ya está!</h3>
        <p><strong>Una vez configurado:</strong></p>
        <ul>
            <li>✅ Los correos se enviarán automáticamente al completar un pedido</li>
            <li>✅ El cliente recibirá instrucciones de pago OXXO</li>
            <li>✅ Tú recibirás notificación de nuevos pedidos</li>
            <li>✅ Cuando verifiques el pago, el cliente recibirá confirmación</li>
        </ul>
    </div>
    
    <div style="margin-top: 2rem; text-align: center;">
        <p><strong>¿Todo configurado?</strong></p>
        <p>
            <a href="cart.php" style="display: inline-block; background: #007bff; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 4px; margin: 0.25rem;">🛒 Ir al Carrito</a>
            <a href="checkout.php" style="display: inline-block; background: #28a745; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 4px; margin: 0.25rem;">💳 Probar Checkout</a>
        </p>
    </div>
</body>
</html>

