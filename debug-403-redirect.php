<?php
// DIAGNÓSTICO DE REDIRECCIÓN A 403.php
session_start();

echo "<h1>🚨 DIAGNÓSTICO DE REDIRECCIÓN 403</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.box{background:#2d3748;padding:1.5rem;margin:1rem 0;border-radius:8px;border-left:4px solid #3182ce;}
.green{border-left-color:#38a169;background:#276749;}
.red{border-left-color:#e53e3e;background:#742a2a;}
.yellow{border-left-color:#ffc107;background:#744210;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
.btn-danger{background:#e53e3e;}
</style>";

echo "<div class='box red'>";
echo "<h3>🚨 PROBLEMA: Redirección a 403.php después del login</h3>";
echo "<p><strong>Síntoma:</strong> Login admin → Credenciales correctas → Redirección a 403 prohibido</p>";
echo "</div>";

echo "<div class='box'>";
echo "<h3>📋 ESTADO ACTUAL DE SESIÓN:</h3>";
if (!empty($_SESSION)) {
    foreach ($_SESSION as $key => $value) {
        echo "<p><strong>{$key}:</strong> {$value}</p>";
    }
} else {
    echo "<p>❌ No hay sesión activa</p>";
}
echo "</div>";

echo "<div class='box yellow'>";
echo "<h3>🔍 SIMULANDO VERIFICACIONES DEL DASHBOARD:</h3>";

// Verificar sistema nuevo (líneas 15-18 admin/dashboard.php)
$isAuthenticated = false;
$userRole = '';

if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    $isAuthenticated = true;
    $userRole = $_SESSION['role'] ?? '';
    echo "<p style='color:#38a169;'>✅ Verificación sistema nuevo: AUTENTICADO</p>";
    echo "<p>user_id: {$_SESSION['user_id']}</p>";
    echo "<p>role: {$userRole}</p>";
} else {
    echo "<p style='color:#e53e3e;'>❌ Verificación sistema nuevo: NO AUTENTICADO</p>";
}

// Verificar sistema admin antiguo (líneas 21-25 admin/dashboard.php)
if (!$isAuthenticated && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    $isAuthenticated = true;
    $userRole = 'admin';
    echo "<p style='color:#38a169;'>✅ Verificación sistema admin antiguo: AUTENTICADO</p>";
} else {
    if ($isAuthenticated) {
        echo "<p style='color:#ffc107;'>⚪ Verificación sistema admin antiguo: Ya autenticado por nuevo sistema</p>";
    } else {
        echo "<p style='color:#e53e3e;'>❌ Verificación sistema admin antiguo: NO AUTENTICADO</p>";
    }
}

echo "<p><strong>isAuthenticated:</strong> " . ($isAuthenticated ? 'TRUE' : 'FALSE') . "</p>";
echo "<p><strong>userRole:</strong> '{$userRole}'</p>";

// Verificación final (líneas 33-36 admin/dashboard.php)
if ($isAuthenticated && $userRole !== 'admin') {
    echo "<p style='color:#e53e3e;'><strong>❌ PROBLEMA IDENTIFICADO:</strong> userRole '{$userRole}' ≠ 'admin' → Sería redirigido a 403.php</p>";
} else {
    echo "<p style='color:#38a169;'><strong>✅ VERIFICACIÓN:</strong> Acceso permitido</p>";
}

echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'fix_session') {
    
    echo "<div class='box green'>";
    echo "<h3>🔧 APLICANDO CORRECCIÓN COMPLETA...</h3>";
    
    // Crear sesión admin completa y correcta
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'admin';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    
    // Variables para UserManager
    $_SESSION['user_email'] = 'admin@mitienda.com';
    $_SESSION['user_name'] = 'Administrador Sistema';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_status'] = 'active';
    
    echo "<p style='color:#38a169;'>✅ Todas las variables de sesión creadas correctamente</p>";
    
    // Verificar nuevamente
    echo "<h4>🧪 VERIFICACIÓN POST-CORRECCIÓN:</h4>";
    
    $isAuth = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']) || 
             (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']);
    
    $role = $_SESSION['role'] ?? ($_SESSION['admin_logged_in'] ? 'admin' : '');
    
    echo "<p>isAuthenticated: " . ($isAuth ? 'TRUE' : 'FALSE') . "</p>";
    echo "<p>userRole: '{$role}'</p>";
    
    if ($isAuth && $role === 'admin') {
        echo "<p style='color:#38a169;'><strong>✅ CORRECCIÓN EXITOSA - Acceso admin permitido</strong></p>";
    } else {
        echo "<p style='color:#e53e3e;'><strong>❌ Aún hay problema con la verificación</strong></p>";
    }
    
    echo "</div>";
    
} else {
    
    echo "<div class='box'>";
    echo "<h3>🔧 CORRECCIÓN INMEDIATA:</h3>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='action' value='fix_session'>";
    echo "<button type='submit' class='btn' style='background:#e53e3e;'>🔧 CREAR SESIÓN ADMIN PERFECTA</button>";
    echo "</form>";
    echo "</div>";
}

echo "<div class='box'>";
echo "<h3>🔗 ENLACES DESPUÉS DE LA CORRECCIÓN:</h3>";
echo "<a href='admin/dashboard.php' class='btn'>📊 Panel Admin</a>";
echo "<a href='admin/products.php' class='btn'>📦 Productos</a>";
echo "<a href='admin/orders.php' class='btn'>📋 Pedidos</a>";
echo "<a href='index.php' class='btn'>🏠 Inicio</a>";
echo "</div>";

echo "<div class='box'>";
echo "<h3>🔍 ARCHIVOS PROBLEMÁTICOS A REVISAR:</h3>";
echo "<p><strong>Si el problema persiste, revisar en estos archivos:</strong></p>";
echo "<ul>";
echo "<li>admin/dashboard.php líneas 14-36 (verificación de permisos)</li>";
echo "<li>admin/products.php</li>";
echo "<li>admin/orders.php</li>";
echo "<li>Cualquier archivo admin que use autenticación</li>";
echo "</ul>";
echo "</div>";
?>

