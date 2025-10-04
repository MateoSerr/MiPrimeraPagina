<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO COMPLETO DEL PROBLEMA</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
code{background:#f8f9fa;color:#000;padding:0.2rem 0.4rem;border-radius:4px;font-family:monospace;}
</style>";

echo "<div class='error'>";
echo "<h3>🚨 PROBLEMA CRÍTICO IDENTIFICADO:</h3>";
echo "<p><strong>En auth/login.php líneas 6-22:</strong></p>";
echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;'>
\$userType = \$_SESSION['role'] ?? \$_SESSION['user_role'] ?? 'admin';

if (isset(\$_SESSION['user_id']) || isset(\$_SESSION['admin_logged_in'])) {
    switch (\$userType) {
        case 'admin':
            header('Location: ../admin/dashboard-simple.php');
            exit;
        // ... otros cases
    }
}
</pre>";
echo "<p><strong>PROBLEMA:</strong> Si hay UNA sola sesión previa con role='admin', SIEMPRE redirige al admin SIN procesar el nuevo login.</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>🔍 ESTADO ACTUAL DE LA SESIÓN:</h3>";
echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;'>";
echo "<strong>🧾 SESIÓN COMPLETA:</strong>\n";
if (empty($_SESSION)) {
    echo "✅ Sesión vacía - No hay variables guardadas\n";
} else {
    print_r($_SESSION);
}
echo "</pre>";
echo "</div>";

echo "<div class='warning'>";
echo "<h3>💡 SOLUCIÓN NECESARIA:</h3>";
echo "<p><strong>Necesitamos:</strong></p>";
echo "<ol>";
echo "<li>❌ Eliminar la verificación automática de sesión activa</li>";
echo "<li>✅ Permitir que el usuario inicie sesión nuevamente</li>";
echo "<li>✅ Solo después del login exitoso, crear la nueva sesión</li>";
echo "<li>✅ Solo después del login exitoso, redirigir según el nuevo tipo</li>";
echo "</ol>";
echo "</div>";

if ($_POST['action'] ?? '' === 'clear_session'):
    session_destroy();
    session_start();
    echo "<div class='ok'>";
    echo "<h3>✅ SESIÓN LIMPIADA</h3>";
    echo "<p>Ahora puedes probar el login nuevamente</p>";
    echo "</div>";
endif;

if ($_POST['action'] ?? '' === 'test_login'):
    $loginType = $_POST['login_type'] ?? '';
    echo "<div class='info'>";
    echo "<h3>🧪 TEST DE LOGIN:</h3>";
    echo "<p>Tipo solicitado: <strong>$loginType</strong></p>";
    
    // Crear sesión específica según el tipo
    if ($loginType === 'admin') {
        $_SESSION['user_id'] = 1;
        $_SESSION['email'] = 'admin@mitienda.com';
        $_SESSION['role'] = 'admin';
        $_SESSION['user_role'] = 'admin';
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = 'admin@mitienda.com';
        $_SESSION['first_name'] = 'Administrador';
        $_SESSION['last_name'] = 'Sistema';
        $_SESSION['user_name'] = 'Administrador Sistema';
        $_SESSION['username'] = 'admin';
        $_SESSION['user_email'] = 'admin@mitienda.com';
        $_SESSION['user_status'] = 'active';
        echo "<p>✅ <strong>Sesión ADMIN creada</strong> - Debería ir a admin/dashboard-simple.php</p>";
        echo "<script>setTimeout(() => window.location.href = 'admin/dashboard-simple.php', 2000);</script>";
    } elseif ($loginType === 'employee') {
        $_SESSION['user_id'] = 2;
        $_SESSION['email'] = 'empreado@mitienda.com';
        $_SESSION['role'] = 'employee';
        $_SESSION['user_role'] = 'employee';
        $_SESSION['first_name'] = 'Empleado';
        $_SESSION['last_name'] = 'Sistema';
        $_SESSION['user_name'] = 'Empleado Sistema';
        $_SESSION['user_email'] = 'empreado@mitienda.com';
        $_SESSION['user_status'] = 'active';
        echo "<p>✅ <strong>Sesión EMPLOYEE creada</strong> - Debería ir a employee/dashboard-simple.php</p>";
        echo "<script>setTimeout(() => window.location.href = 'employee/dashboard-simple.php', 2000);</script>";
    } elseif ($loginType === 'customer') {
        $_SESSION['user_id'] = 100;
        $_SESSION['email'] = 'juan@cliente.com';
        $_SESSION['role'] = 'customer';
        $_SESSION['user_role'] = 'customer';
        $_SESSION['first_name'] = 'Juan';
        $_SESSION['last_name'] = 'Pérez';
        $_SESSION['user_name'] = 'Juan Pérez';
        $_SESSION['user_email@mitienda.com';
        $_SESSION['user_status'] = 'active';
        $_SESSION['customer_logged_in'] = true;
        echo "<p>✅ <strong>Sesión CUSTOMER creada</strong> - Debería ir a index.php</p>";
        echo "<script>setTimeout(() => window.location.href = 'index.php', 2000);</script>";
    }
    echo "</div>";
endif;

?>
<h3>🧪 HERRAMIENTAS DE PRUEBA:</h3>

<div style="background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;">
<h4>🧹 HERRAMIENTA 1: Limpiar Sesión</h4>
<form method="POST">
<input type="hidden" name="action" value="clear_session">
<button type="submit" style="background:#dc3545;color:white;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;">
🗑️ LIMPIAR SESIÓN COMPLETA
</button>
</form>
<p style="margin-top:1rem;color:#ccc;">Elimina todas las variables de sesión para empezar limpio</p>
</div>

<div style="background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;">
<h4>🚀 HERRAMIENTA 2: Test de Login Directo</h4>
<form method="POST" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;">
<input type="hidden" name="action" value="test_login">

<div style="text-align:center;">
<button type="submit" name="login_type" value="admin" style="background:#dc3545;color:white;padding:1rem;border:none;border-radius:8px;cursor:pointer;width:100%;">
👑 ADMIN
</button>
<p style="margin:0.5rem 0;font-size:0.9rem;color:#ccc;">admin@mitienda.com</p>
</div>

<div style="text-align:center;">
<button type="submit" name="login_type" value="employee" style="background:#ffc107;color:#856404;padding:1rem;border:none;border-radius:8px;cursor:pointer;width:100%;">
👷 EMPLEADO
</button>
<p style="margin:0.5rem 0;font-size:0.9rem;color:#ccc;">empreado@mitienda.com</p>
</div>

<div style="text-align:center;">
<button type="submit" name="login_type" value="customer" style="background:#28a745;color:white;padding:1rem;border:none;border-radius:8px;cursor:pointer;width:100%;">
🛒 CLIENTE
</button>
<p style="margin:0.5rem 0;font-size:0.9rem;color:#ccc;">juan@cliente.com</p>
</div>

</form>
<p style="margin-top:1rem;color:#ccc;">Crea sesión específica y redirige directamente</p>
</div>

<div class="info">
<h3>📋 PLAN DE ACCIÓN:</h3>
<ol>
<li><strong>PRUEBA LA LIMPIEZA:</strong> Limpia la sesión primero</li>
<li><strong>PRUEBA LOS LOGINS:</strong> Usa los 3 botones de arriba</li>
<li><strong>VERIFICA REDIRECCIONES:</strong> Cada uno debe ir a su destino específico</li>
<li><strong>SI FUNCIONAN:</strong> El problema está en auth/login.php (verificación de sesión activa)</li>
<li><strong>SI NO FUNCIONAN:</strong> Hay otros problemas en los dashboards</li>
</ol>
</div>

