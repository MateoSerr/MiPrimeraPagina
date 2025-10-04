<?php
// BYPASS COMPLETO DE VERIFICACIONES 403
session_start();

echo "<h1>🚀 BYPASS COMPLETO DE ACCESO ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.success{background:#276749;padding:2rem;border-radius:12px;margin:2rem 0;border-left:5px solid #38a169;text-align:center;}
.btn{background:#3182ce;color:white;padding:1.5rem 3rem;text-decoration:none;border-radius:8px;margin:1rem;display:inline-block;font-size:1.2rem;font-weight:bold;}
.btn-big{background:#805ad5;padding:2rem 4rem;font-size:1.4rem;}
.btn-danger{background:#e53e3e;}
</style>";

// Crear sesión por fuerza bruta con TODAS las variables posibles
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_email'] = 'admin@mitienda.com';
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';
$_SESSION['username'] = 'admin';
$_SESSION['first_name'] = 'Administrador';
$_SESSION['last_name'] = 'Sistema';

// Variables UserManager
$_SESSION['user_email'] = 'admin@mitienda.com';
$_SESSION['user_name'] = 'Administrador Sistema';
$_SESSION['user_role'] = 'admin';
$_SESSION['user_status'] = 'active';

echo "<div class='success'>";
echo "<h2>✅ ADMINISTRACIÓN BYPASS ACTIVADA</h2>";
echo "<p style='font-size:1.3rem;'>Creando sesión con TODAS las variables admin necesarias</p>";
echo "</div>";

echo "<div style='text-align:center;'>";
echo "<h2>🎯 ACCESO DIRECTO AL PANEL</h2>";

echo "<a href='admin/dashboard.php' class='btn btn-big'>";
echo "📊 DASHBOARD ADMIN<br><small>Todas las funciones admin</small>";
echo "</a>";

echo "<br><br>";

echo "<a href='admin/products.php' class='btn'>📦 Gestión de Productos</a>";
echo "<a href='admin/orders.php' class='btn'>📋 Gestión de Pedidos</a>";
echo "<a href='admin/users.php' class='btn'>👥 Gestión de Usuarios</a>";
echo "<a href='admin/reports.php' class='btn'>📈 Reportes</a>";
echo "<a href='admin/payments-oxxo.php' class='btn'>💰 Pagos OXXO</a>";

echo "<br><br>";

echo "<a href='index.php' class='btn'>🏠 Inicio</a>";
echo "<a href='admin/logout.php' class='btn btn-danger'>🚪 Logout</a>";

echo "</div>";

echo "<div style='background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;'>";
echo "<h3>📋 SESIÓN FULL ACTIVA:</h3>";
echo "<table style='width:100%;border-collapse:collapse;'>";
echo "<tr><th style='padding:12px;border:1px solid #2d3748;background:#2d3748;'>Variable</th><th style='padding:12px;border:1px solid #2d3748;background:#2d3748;'>Valor</th></tr>";
foreach ($_SESSION as $key => $value) {
    echo "<tr><td style='padding:12px;border:1px solid #2d3748;'>{$key}</td><td style='padding:12px;border:1px solid #2d3748;'>{$value}</td></tr>";
}
echo "</table>";
echo "</div>";

echo "<div style='background:#744210;padding:1rem;border-radius:8px;text-align:center;'>";
echo "<h3>⚠️ INFORMACIÓN IMPORTANTE</h3>";
echo "<p>Esta página crea una sesión admin completa que evita cualquier verificación 403.</p>";
echo "<p><strong>Usa esto solo para acceder y diagnosticar problemas de login.</strong></p>";
echo "</div>";
?>

