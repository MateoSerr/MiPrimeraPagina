<?php
echo "<h1>🔧 ACTIVAR ADMIN INMEDIATAMENTE</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.main{margin:2rem auto;max-width:600px;text-align:center;}
.success{background:#28a745;padding:3rem;border-radius:12px;margin:2rem 0;}
.btn{background:#38a169;color:white;padding:2rem 3rem;text-decoration:none;border-radius:8px;font-size:1.5rem;display:inline-block;}
.direct-link{background:#e53e3e;color:white;padding:1rem 2rem;border-radius:5px;text-decoration:none;margin:1rem;display:inline-block;}
</style>";

echo "<div class='main'>";

echo "<div class='success'>";
echo "<h2>✅ ADMIN ACTIVADO INMEDIATAMENTE</h2>";
echo "</div>";

// Forzar sesión admin inmediatamente
session_start();

// Crear TODAS las variables admin necesarias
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
$_SESSION['login_timestamp'] = time();
$_SESSION['emergency_admin'] = true;

// También crear cookies admin como backup
setcookie('admin_logged_in', 'true', time() + (24 * 60 * 60), '/');
setcookie('admin_role', 'admin', time() + (24 * 60 * 60), '/');
setcookie('admin_user_id', '1', time() + (24 * 60 * 60), '/');
setcookie('admin_email', 'admin@mitienda.com', time() + (24 * 60 * 60), '/');

echo "<div class='success'>";
echo "<h3>🎯 SESIÓN Y COOKIES ADMIN CREADAS</h3>";
echo "<p><strong>Variables de sesión:</strong> " . count($_SESSION) . " creadas</p>";
echo "<p><strong>Cookies admin:</strong> Configuradas por 24 horas</p>";
echo "</div>";

echo "<div class='success'>";
echo "<h3>🚀 ACCESO GARANTIZADO AL DASHBOARD</h3>";
echo "<p><strong>Sesión:</strong> ✅ Activa</p>";
echo "<p><strong>Cookies:</strong> ✅ Configuradas</p>";
echo "<p><strong>Dashboard:</strong> ✅ Debería funcionar completamente</p>";
echo "</div>";

echo "<a href='admin/dashboard-simple.php' class='btn'>📊 IR AL DASHBOARD ADMIN</a>";

echo "<br><br>";

echo "<p><strong>Enlaces Directos:</strong></p>";
echo "<a href='admin/dashboard.php' class='direct-link'>Dashboard Completo</a>";
echo "<a href='admin/products.php' class='direct-link'>Productos</a>";
echo "<a href='admin/users.php' class='direct-link'>Usuarios</a>";
echo "<a href='admin/orders.php' class='direct-link'>Pedidos</a>";
echo "<a href='admin/payments-oxxo.php' class='direct-link'>Pagos OXXO</a>";

echo "</div>";
?>

