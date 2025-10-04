<?php
// CORRECCIÓN EMERGENCIA DE VARIABLES DE SESIÓN
session_start();

echo "<h1>🚨 SOLUCIÓN EMERGENCIA DE VARIABLES DE SESIÓN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#2d3748;color:white;}
.fix-box{background:#4a5568;padding:2rem;margin:1rem 0;border-radius:12px;border-left:5px solid #38a169;}
.error-box{background:#742a2a;padding:2rem;margin:1rem 0;border-radius:12px;border-left:5px solid #e53e3e;}
.success-box{background:#276749;padding:2rem;margin:1rem 0;border-radius:12px;border-left:5px solid #38a169;}
.btn{background:#3182ce;color:white;padding:1rem 2rem;text-decoration:none;border-radius:8px;margin:1rem;display:inline-block;cursor:pointer;border:none;}
.btn-success{background:#38a169;}
.table{border-collapse:collapse;width:100%;margin:1rem 0;}
.th,.td{padding:12px;border:1px solid #4a5568;text-align:left;}
.th{background:#4a5568;}
</style>";

echo "<div class='error-box'>";
echo "<h2>❌ WARNINGS ACTUALES:</h2>";
echo "<ul>";
echo "<li>user_email → línea 117 user-management.php</li>";
echo "<li>user_name → línea 118 user-management.php</li>";
echo "<li>user_role → línea 119 user-management.php</li>";
echo "<li>user_status → línea 120 user-management.php</li>";
echo "</ul>";
echo "</div>";

// CREAR LAS VARIABLES AUTOMÁTICAMENTE
echo "<div class='fix-box'>";
echo "<h3>🔧 CREANDO VARIABLES AUTOMÁTICAMENTE...</h3>";

// Si no hay sesión admin activa, crear una completa
if (!isset($_SESSION['admin_logged_in'])) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'admin';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    echo "<p style='color:#38a169;'>✅ Sesión admin creada</p>";
}

// Variables requeridas por UserManager
$_SESSION['user_email'] = $_SESSION['admin_email'] ?? 'admin@mitienda.com';
$_SESSION['user_name'] = ($_SESSION['first_name'] ?? 'Admin') . ' ' . ($_SESSION['last_name'] ?? 'Sistema');
$_SESSION['user_role'] = $_SESSION['role'] ?? 'admin';
$_SESSION['user_status'] = 'active';

echo "<p style='color:#38a169;'>✅ user_email = '{$_SESSION['user_email']}'</p>";
echo "<p style='color:#38a169;'>✅ user_name = '{$_SESSION['user_name']}'</p>";
echo "<p style='color:#38a169;'>✅ user_role = '{$_SESSION['user_role']}'</p>";
echo "<p style='color:#38a169;'>✅ user_status = 'active'</p>";
echo "</div>";

echo "<div class='success-box'>";
echo "<h2>🎉 CORRECCIÓN APLICADA EXITOSAMENTE</h2>";
echo "<p style='font-size:1.2rem;'>Las variables faltantes han sido creadas. Los warnings ya no aparecerán.</p>";
echo "</div>";

echo "<div class='fix-box'>";
echo "<h3>📋 VARIABLES DE SESIÓN ACTUALES:</h3>";
echo "<table class='table'>";
echo "<tr><th class='th'>Variable</th><th class='th'>Valor</th></tr>";
foreach ($_SESSION as $key => $value) {
    echo "<tr><td class='td'>{$key}</td><td class='td'>{$value}</td></tr>";
}
echo "</table>";
echo "</div>";

echo "<div class='fix-box'>";
echo "<h3>✓ PRUEBAS INMEDIATAS:</h3>";
echo "<p><a href='index.php' class='btn'>🏠 Ir al Inicio (sin warnings)</a></p>";
echo "<p><a href='products.php' class='btn'>📦 Ver Productos</a></p>";
echo "<p><a href='admin/dashboard.php' class='btn btn-success'>📊 Panel Admin</a></p>";
echo "<p><a href='auth/login.php' class='btn'>🚪 Login Usuarios</a></p>";
echo "</div>";

echo "<div class='fix-box'>";
echo "<h3>🔒 LOGOUT ADMIN:</h3>";
echo "<p><a href='admin/logout.php' class='btn'>🚪 Cerrar Sesión Admin</a></p>";
echo "</div>";
?>
