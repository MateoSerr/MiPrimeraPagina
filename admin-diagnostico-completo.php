<?php
// DIAGNÓSTICO COMPLETO DEL PROBLEMA DE ADMIN
session_start();

echo "<h1>🔍 DIAGNÓSTICO COMPLETO DEL PROBLEMA ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.section{background:#2d3748;padding:2rem;margin:1rem 0;border-radius:12px;border-left:5px solid #3182ce;}
.error{background:#742a2a;border-left-color:#e53e3e;}
.success{background:#276749;border-left-color:#38a169;}
.warning{background:#744210;border-left-color:#ffc107;}
.test{border:2px dashed #ffc107;background:#74421020;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
.btn-danger{background:#e53e3e;}
.btn-warning{background:#ffc107;color:#744210;}
.code{background:#4a5568;padding:1rem;margin:1rem 0;border-radius:5px;font-family:monospace;}
</style>";

echo "<div class='section error'>";
echo "<h3>🚨 PROBLEMA REPORTADO:</h3>";
echo "<p><strong>Síntoma:</strong> Después del login de admin → Credenciales correctas → Redirección a 403.php</p>";
echo "<p><strong>Estado:</strong> SOLUCIONES PREVIAS NO FUNCIONARON</p>";
echo "</div>";

echo "<div class='section'>";
echo "<h3>📋 PASO 1: VERIFICAR SESIÓN ACTUAL</h3>";
if (!empty($_SESSION)) {
    echo "<table style='width:100%;border-collapse:collapse;'>";
    echo "<tr><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Variable</th><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Valor</th></tr>";
    foreach ($_SESSION as $key => $value) {
        echo "<tr><td style='padding:12px;border:1px solid #4a5568;'>{$key}</td><td style='padding:12px;border:1px solid #4a5568;'>{$value}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:#e53e3e;'>❌ NO HAY SESIÓN ACTIVA</p>";
}
echo "</div>";

echo "<div class='section test'>";
echo "<h3>🧪 PASO 2: SIMULAR EXACTAMENTE EL PROCESO DEL LOGIN</h3>";

// Simular exactamente el proceso del admin/login.php líneas 26-45
echo "<div class='code'>";
echo "if (\$email === 'admin@mitienda.com' && \$password === '123456') {<br>";
echo "&nbsp;&nbsp;// Crear todas las sesiones necesarias para ambos sistemas<br>";
echo "&nbsp;&nbsp;\$_SESSION['admin_logged_in'] = true;<br>";
echo "&nbsp;&nbsp;\$_SESSION['admin_email'] = \$email;<br>";
echo "&nbsp;&nbsp;\$_SESSION['user_id'] = 1;<br>";
echo "&nbsp;&nbsp;\$_SESSION['role'] = 'admin';<br>";
echo "&nbsp;&nbsp;\$_SESSION['username'] = 'admin';<br>";
echo "&nbsp;&nbsp;\$_SESSION['first_name'] = 'Administrador';<br>";
echo "&nbsp;&nbsp;\$_SESSION['last_name'] = 'Sistema';<br>";
echo "&nbsp;&nbsp;\$_SESSION['user_email'] = \$email;<br>";
echo "&nbsp;&nbsp;\$_SESSION['user_name'] = 'Administrador Sistema';<br>";
echo "&nbsp;&nbsp;\$_SESSION['user_role'] = 'admin';<br>";
echo "&nbsp;&nbsp;\$_SESSION['user_status'] = 'active';<br>";
echo "&nbsp;&nbsp;header('Location: ' . SITE_URL . '/admin/dashboard.php');<br>";
echo "&nbsp;&nbsp;exit;<br>";
echo "}";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['test_login'] === 'yes') {
    echo "<div class='warning'>";
    echo "<h4>🔧 EJECUTANDO SIMULACIÓN COMPLETA...</h4>";
    
    // Ejecutar exactamente el código del login
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'admin';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['user_email'] = 'admin@mitienda.com';
    $_SESSION['user_name'] = 'Administrador Sistema';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_status'] = 'active';
    
    echo "<p style='color:#38a169;'>✅ Todas las variables de sesión creadas</p>";
    echo "</div>";
}

echo "<form method='POST' style='text-align:center;'>";
echo "<input type='hidden' name='test_login' value='yes'>";
echo "<button type='submit' class='btn btn-warning'>🚀 SIMULAR LOGIN COMPLETO</button>";
echo "</form>";
echo "</div>";

echo "<div class='section test'>";
echo "<h3>🧪 PASO 3: SIMULAR VERIFICACIÓN DEL DASHBOARD</h3>";

// Simular exactamente el código del admin/dashboard.php líneas 11-36
echo "<div class='code'>";
echo "// Sistema combinado de verificación<br>";
echo "\$isAuthenticated = false;<br>";
echo "\$userRole = '';<br><br>";
echo "// Verificar sistema nuevo<br>";
echo "if (isset(\$_SESSION['user_id']) && !empty(\$_SESSION['user_id'])) {<br>";
echo "&nbsp;&nbsp;\$isAuthenticated = true;<br>";
echo "&nbsp;&nbsp;\$userRole = \$_SESSION['role'] ?? '';<br>";
echo "}<br><br>";
echo "// Verificar sistema admin antiguo<br>";
echo "if (!\$isAuthenticated && isset(\$_SESSION['admin_logged_in']) && \$_SESSION['admin_logged_in']) {<br>";
echo "&nbsp;&nbsp;\$isAuthenticated = true;<br>";
echo "&nbsp;&nbsp;\$userRole = 'admin';<br>";
echo "}<br><br>";
echo "// Verificación final<br>";
echo "if (\$isAuthenticated && \$userRole !== 'admin') {<br>";
echo "&nbsp;&nbsp;header('Location: ../403.php');<br>";
echo "&nbsp;&nbsp;exit;<br>";
echo "}";
echo "</div>";

// Ejecutar la verificación
if (!empty($_SESSION)) {
    $isAuthenticated = false;
    $userRole = '';
    
    if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
        $isAuthenticated = true;
        $userRole = $_SESSION['role'] ?? '';
        echo "<p style='color:#38a169;'>✅ Verificación sistema nuevo: PASA (user_id = {$_SESSION['user_id']})</p>";
    } else {
        echo "<p style='color:#e53e3e;'>❌ Verificación sistema nuevo: FALLA (user_id faltante)</p>";
    }
    
    if (!$isAuthenticated && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
        $isAuthenticated = true;
        $userRole = 'admin';
        echo "<p style='color:#38a169;'>✅ Verificación sistema antiguo: PASA</p>";
    } else {
        echo "<p style='color:#ffc107;'>⚪ Verificación sistema antiguo: {($isAuthenticated ? 'Ya autenticado' : 'No aplicable')}</p>";
    }
    
    echo "<p><strong>RESULTADO:</strong></p>";
    echo "<p>isAuthenticated: " . ($isAuthenticated ? '<span style="color:#38a169;">TRUE</span>' : '<span style="color:#e53e3e;">FALSE</span>') . "</p>";
    echo "<p>userRole: '{$userRole}'</p>";
    
    if ($isAuthenticated && $userRole !== 'admin') {
        echo "<p style='color:#e53e3e;'><strong>❌ PROBLEMA IDENTIFICADO:</strong> userRole '{$userRole}' ≠ 'admin' → Sería redirigido a 403.php</p>";
    } else {
        echo "<p style='color:#38a169;'><strong>✅ VERIFICACIÓN:</strong> Dashboard debería permitir acceso</p>";
    }
    
    // Verificar UserManager::getCurrentUser() línea 38
    echo "<h4>🧪 PROBANDO UserManager::getCurrentUser():</h4>";
    
    try {
        require_once 'includes/user-management.php';
        $user = UserManager::getCurrentUser();
        
        if ($user) {
            echo "<p style='color:#38a169;'>✅ UserManager::getCurrentUser() funciona correctamente</p>";
            echo "<pre style='background:#4a5568;padding:1rem;border-radius:5px;'>" . print_r($user, true) . "</pre>";
        } else {
            echo "<p style='color:#e53e3e;'>❌ UserManager::getCurrentUser() retorna null</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color:#e53e3e;'>❌ ERROR en UserManager::getCurrentUser(): " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color:#e53e3e;'>❌ No hay sesión para verificar</p>";
}
echo "</div>";

echo "<div class='section'>";
echo "<h3>🎯 PASO 4: SOLUCIONES DISPONIBLES</h3>";
echo "<p><a href='admin/dashboard.php' class='btn'>📊 Probar Dashboard Directo</a></p>";
echo "<p><a href='admin/login.php' class='btn'>🔑 Probar Login Original</a></p>";
echo "<p><a href='admin-bypass-403.php' class='btn btn-danger'>🚀 Bypass Completo</a></p>";
echo "<p><a href='complete-session-reset.php' class='btn btn-warning'>🔄 Reseteo Completo</a></p>";
echo "</div>";
?>

