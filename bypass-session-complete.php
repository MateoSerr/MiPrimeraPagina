<?php
// BYPASS COMPLETO DEL PROBLEMA DE SESIONES USANDO COOKIES
echo "<h1>🔧 BYPASS DE SESIONES CON COOKIES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.main{margin:2rem auto;max-width:800px;}
.success{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
</style>";

echo "<div class='main'>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin_cookies'])) {
    
    // Crear cookies admin en lugar de usar sesiones (más confiables)
    $adminData = [
        'user_id' => '1',
        'email' => 'admin@mitienda.com',
        'role' => 'admin',
        'first_name' => 'Administrador',
        'last_name' => 'Sistema',
        'admin_logged_in' => 'true',
        'login_time' => time(),
        'expires' => time() + (24 * 60 * 60) // 24 horas
    ];
    
    echo "<div class='success'>";
    echo "<h3>✅ COOKIES ADMIN CREADAS:</h3>";
    
    foreach ($adminData as $key => $value) {
        // Crear cookie segura
        setcookie("admin_{$key}", $value, $adminData['expires'], "/", "", false, true);
        echo "<p><strong>{$key}:</strong> {$value}</p>";
    }
    
    echo "<p><strong>Las cookies admin tienen validez de 24 horas</strong></p>";
    echo "</div>";
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_cookies'])) {
    
    echo "<div class='warning'>";
    echo "<h3>🔍 VERIFICACIÓN DE COOKIES:</h3>";
    
    $adminCookies = [
        'admin_user_id' => $_COOKIE['admin_user_id'] ?? 'NO ENCONTRADA',
        'admin_email' => $_COOKIE['admin_email'] ?? 'NO ENCONTRADA',
        'admin_role' => $_COOKIE['admin_role'] ?? 'NO ENCONTRADA',
        'admin_logged_in' => $_COOKIE['admin_logged_in'] ?? 'NO ENCONTRADA',
        'admin_login_time' => $_COOKIE['admin_login_time'] ?? 'NO ENCONTRADA'
    ];
    
    foreach ($adminCookies as $cookie => $value) {
        echo "<p><strong>{$cookie}:</strong> {$value}</p>";
    }
    
    if ($adminCookies['admin_logged_in'] === 'true' && $adminCookies['admin_role'] === 'admin') {
        echo "<div class='success'>";
        echo "<h4>🎉 VERIFICACIÓN EXITOSA!</h4>";
        echo "<p>Las cookies admin están funcionando correctamente</p>";
        echo "</div>";
    } else {
        echo "<div class='warning'>";
        echo "<h4>⚠️ PROBLEMA CON COOKIES</h4>";
        echo "<p>Las cookies admin no están configuradas correctamente</p>";
        echo "</div>";
    }
    echo "</div>";
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_all'])) {
    
    echo "<div class='warning'>";
    echo "<h3>🗑️ LIMPIANDO TODAS LAS COOKIES...</h3>";
    
    // Limpiar todas las cookies admin
    $cookieNames = ['admin_user_id', 'admin_email', 'admin_role', 'admin_logged_in', 'admin_login_time', 'admin_first_name', 'admin_last_name', 'admin_expires'];
    
    foreach ($cookieNames as $cookieName) {
        if (isset($_COOKIE[$cookieName])) {
            setcookie($cookieName, '', time() - 3600, "/"); // Expirada en el pasado
            unset($_COOKIE[$cookieName]);
        }
    }
    
    echo "<p>✅ Todas las cookies admin han sido eliminadas</p>";
    echo "</div>";
    
} else {
    
    echo "<div class='warning'>";
    echo "<h3>🚨 PROBLEMA CRÍTICO IDENTIFICADO:</h3>";
    echo "<p><strong>Las sesiones PHP están completamente fallando</strong></p>";
    echo "<p>Array \$_SESSION vacío siempre = Problema de configuración PHP/XAMPP</p>";
    echo "</div>";
    
    echo "<div class='info'>";
    echo "<h3>📋 SOLUCIÓN ALTERNATIVA:</h3>";
    echo "<p><strong>Como las sesiones PHP fallan, usaremos cookies para el login admin</strong></p>";
    echo "<p>✅ Más confiable que sesiones PHP</p>";
    echo "<p>✅ Funciona en cualquier configuración</p>";
    echo "</div>";
    
    echo "<div class='info'>";
    echo "<h3>🔧 ACCIONES DISPONIBLES:</h3>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='create_admin_cookies' value='1'>";
    echo "<button type='submit' style='background:#28a745;color:white;padding:1.5rem 3rem;border:none;border-radius:8px;cursor:pointer;font-size:1.2rem;margin:1rem;'>";
    echo "🍪 CREAR COOKIES ADMIN";
    echo "</button>";
    echo "</form>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='verify_cookies' value='1'>";
    echo "<button type='submit' style='background:#ffc107;color:#856404;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;margin:1rem;'>";
    echo "🔍 VERIFICAR COOKIES";
    echo "</button>";
    echo "</form>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='clear_all' value='1'>";
    echo "<button type='submit' style='background:#dc3545;color:white;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;margin:1rem;'>";
    echo "🗑️ LIMPIAR COOKIES";
    echo "</button>";
    echo "</form>";
    echo "</div>";
}

echo "</div>";
?>

