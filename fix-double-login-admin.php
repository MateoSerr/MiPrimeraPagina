<?php
session_start();

echo "<h1>🔧 CORRECCIÓN LOGIN DOBLE ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem; border-radius:8px;margin:2rem 0;}
.btn{background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
code{background:#4a5568;padding:0.2rem 0.5rem;border-radius:3px;}
</style>";

echo "<div class='info'>";
echo "<h3>🔍 PROBLEMA IDENTIFICADO:</h3>";
echo "<p><strong>El admin dashboard minimal funciona</strong> ✅</p>";
echo "<p><strong>Pero las páginas admin reales piden login de nuevo</strong> ❌</p>";
echo "<p><strong>Causa:</strong> Variables de sesión incompletas</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📊 ESTADO ACTUAL DE SESIÓN ADMIN:</h3>";
if (empty($_SESSION)) {
    echo "<p>❌ SESIÓN VACÍA</p>";
} else {
    $adminVars = [
        'user_id' => $_SESSION['user_id'] ?? 'NO TIENE',
        'role' => $_SESSION['role'] ?? 'NO TIENE',
        'user_role' => $_SESSION['user_role'] ?? 'NO TIENE',
        'admin_logged_in' => $_SESSION['admin_logged_in'] ?? 'NO TIENE'
    ];
    
    echo "<div style='background:#4a5568;padding:1rem;border-radius:5px;'>";
    foreach ($adminVars as $var => $value) {
        $status = $value === 'NO TIENE' ? '❌' : "✅ ({$value})";
        echo "<p><code>\$_SESSION['{$var}']</code> → {$status}</p>";
    }
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>🎯 PÁGINAS QUE REQUIEREN VERIFICACIÓN:</h3>";
echo "<p><strong>admin/products.php necesita:</strong></p>";
echo "<pre style='background:#4a5568;padding:1rem;border-radius:5px;'>
if (isset(\$_SESSION['user_id']) && isset(\$_SESSION['role']) && \$_SESSION['role'] === 'admin') {
    \$isAdmin = true;
}
</pre>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'fix_admin') {
    echo "<div class='ok'>";
    echo "<h3>🔧 APLICANDO CORRECCIÓN ADMIN...</h3>";
    
    // Limpiar sesión anterior y crear sesión admin completa
    session_destroy();
    session_start();
    
    // Crear TODAS las variables admin necesarias
    $_SESSION['user_id'] = 1;
    $_SESSION['email'] = 'admin@mitienda.com';
    $_SESSION['role'] = 'admin';                 // ✅ Para páginas admin estrictas
    $_SESSION['user_role'] = 'admin';            // ✅ Para header.php y otras páginas
    $_SESSION['admin_logged_in'] = true;         // ✅ Para sistema admin antiguo
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['user_name'] = 'Administrador Sistema'; // ✅ Para header.php
    $_SESSION['username'] = 'admin';
    $_SESSION['user_email'] = 'admin@mitienda.com';  // ✅ Para UserManager
    $_SESSION['user_status'] = 'active';         // ✅ Para UserManager
    
    echo "<p>✅ Sesión admin COMPLETA creada</p>";
    echo "<p>✅ Todas las páginas admin deberían funcionar ahora</p>";
    echo "</div>";
}

// Verificar qué páginas funcionarán después de la corrección
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1 && 
    isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    
    echo "<div class='ok'>";
    echo "<h3>🎉 SESIÓN ADMIN COMPLETA</h3>";
    echo "<p>✅ Las siguientes páginas ya deberían funcionar:</p>";
    echo "<ul>";
    echo "<li><a href='admin/products.php' target='_blank' style='color:#28a745;'>Gestión de Productos</a></li>";
    echo "<li><a href='admin/users.php' target='_blank' style='color:#28a745;'>Gestión de Usuarios</a></li>";
    echo "<li><a href='admin/orders.php' target='_blank' style='color:#28a745;'>Gestión de Pedidos</a></li>";
    echo "<li><a href='admin/payments-oxxo.php' target='_blank' style='color:#28a745;'>Pagos OXXO</a></li>";
    echo "<li><a href='admin/dashboard.php' target='_blank' style='color:#28a745;'>Dashboard Principal</a></li>";
    echo "</ul>";
    echo "</div>";
} else {
    echo "<div class='warning'>";
    echo "<h3>⚠️ SESIÓN ADMIN INCOMPLETA</h3>";
    echo "<p>Algunas páginas admin seguirán pidiendo login de nuevo</p>";
    echo "</div>";
}

echo "<div style='text-align:center;margin:2rem 0;'>";
echo "<form method='POST' style='display:inline;'>";
echo "<input type='hidden' name='action' value='fix_admin'>";
echo "<button type='submit' style='background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;font-size:1.1rem;'>";
echo "🔧 CORREGIR SESIÓN ADMIN COMPLETA";
echo "</button>";
echo "</form>";

echo "<a href='auth/login.php' class='btn'>🔄 Probar Login Original</a>";
echo "<a href='admin/dashboard-minimal.php' class='btn'>📊 Dashboard Minimal</a>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>💡 EXPLICACIÓN:</h3>";
echo "<p><strong>Dashboard Minimal:</strong> Sin verificaciones → Siempre funciona ✅</p>";
echo "<p><strong>Páginas Admin Reales:</strong> Con verificaciones estrictas → Necesitan variables completas ✅</p>";
echo "<p><strong>La solución:</strong> Crear todas las variables de sesión necesarias ✅</p>";
echo "</div>";
?>
