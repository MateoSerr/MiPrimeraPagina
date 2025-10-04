<?php
session_start();

// Crear sesión de admin directamente sin login
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_email'] = 'admin@mitienda.com';
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';
$_SESSION['username'] = 'admin';
$_SESSION['first_name'] = 'Administrador';
$_SESSION['last_name'] = 'Sistema';

echo "<h1>🚀 ADMIN BYPASS ACTIVADO</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}</style>";

echo "<div style='background:#e8f5e8;padding:2rem;border-radius:12px;border:2px solid #28a745;margin:2rem 0;'>";
echo "<h2>✅ SESIONES DE ADMIN CREADAS:</h2>";
echo "<ul>";
foreach ($_SESSION as $key => $value) {
    echo "<li><strong>\$_SESSION['{$key}']</strong> = {$value}</li>";
}
echo "</ul>";
echo "</div>";

echo "<div style='text-align:center;'>";
echo "<a href='admin/dashboard.php' style='background:#007bff;color:white;padding:2rem 4rem;text-decoration:none;border-radius:10px;font-size:1.2rem;margin:1rem;display:inline-block;'>";
echo "📊 IR AL DASHBOARD ADMIN";
echo "</a>";

echo "<a href='admin/products.php' style='background:#28a745;color:white;padding:2rem 4rem;text-decoration:none;border-radius:10px;font-size:1.2rem;margin:1rem;display:inline-block;'>";
echo "📦 GESTIÓN DE PRODUCTOS";
echo "</a>";

echo "<a href='admin/orders.php' style='background:#ffc107;color:black;padding:2rem 4rem;text-decoration:none;border-radius:10px;font-size:1.2rem;margin:1rem;display:inline-block;'>";
echo "📋 GESTIÓN DE PEDIDOS";
echo "</a>";
echo "</div>";

echo "<div style='background:#fff3cd;padding:2rem;border-radius:12px;border:2px solid #ffc107;margin:2rem 0;'>";
echo "<h3>⚠️ BYPASS TEMPORAL</h3>";
echo "<p>Esta página es solo para testing. Una vez que funcione el dashboard, podremos arreglar el login original.</p>";
echo "<p><strong>PASO SIGUIENTE:</strong> Una vez en el dashboard, prueba todas las funcionalidades admin.</p>";
echo "</div>";
?>
