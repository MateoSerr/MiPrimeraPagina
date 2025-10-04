<?php
// ACTIVACIÓN COMPLETA DE ADMIN
session_start();

echo "<h1>🚀 ACTIVACIÓN COMPLETA DE ADMINISTRADOR</h1>";
echo "<style>body{font-family:Arial;padding:2rem;background:#1a202c;color:white;}</style>";

// Crear sesión completa de admin
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_email'] = 'admin@mitienda.com';
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';
$_SESSION['username'] = 'admin';
$_SESSION['first_name'] = 'Administrador';
$_SESSION['last_name'] = 'Sistema';

// Variables requeridas por UserManager
$_SESSION['user_email'] = 'admin@mitienda.com';
$_SESSION['user_name'] = 'Administrador Sistema';
 $_SESSION['user_role'] = 'admin';
$_SESSION['user_status'] = 'active';

echo "<div style='background:#276749;padding:2rem;border-radius:12px;margin:2rem 0;'>";
echo "<h2>✅ ADMINISTRADOR ACTIVADO EXITOSAMENTE</h2>";
echo "<p style='font-size:1.2rem;'>Todas las variables de sesión han sido establecidas.</p>";
echo "</div>";

echo "<div style='background:#3182ce;padding:2rem;border-radius:12px;text-align:center;margin:2rem 0;'>";
echo "<h2>🔗 ACCESO DIRECTO</h2>";
echo "<a href='index.php' style='background:#38a169;color:white;padding:1.5rem 3rem;text-decoration:none;border-radius:8px;margin:1rem;display:inline-block;font-size:1.2rem;'>🏠 INICIO</a>";
echo "<a href='admin/dashboard.php' style='background:#805ad5;color:white;padding:1.5rem 3rem;text-decoration:none;border-radius:8px;margin:1rem;display:inline-block;font-size:1.2rem;'>📊 PANEL ADMIN</a>";
echo "<a href='admin/products.php' style='background:#dd6b20;color:white;padding:1.5rem 3rem;text-decoration:none;border-radius:8px;margin:1rem;display:inline-block;font-size:1.2rem;'>📦 PRODUCTOS</a>";
echo "<a href='admin/orders.php' style='background:#e53e3e;color:white;padding:1.5rem 3rem;text-decoration:none;border-radius:8px;margin:1rem;display:inline-block;font-size:1.2rem;'>📋 PEDIDOS</a>";
echo "</div>";

echo "<div style='background:#4a5568;padding:2rem;border-radius:12px;margin:2rem 0;'>";
echo "<h3>📋 ESTADO COMPLETO:</h3>";
foreach ($_SESSION as $key => $value) {
    echo "<p><strong>{$key}:</strong> {$value}</p>";
}
echo "</div>";
?>

