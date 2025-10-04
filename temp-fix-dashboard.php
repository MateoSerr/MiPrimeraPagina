<?php
// Parche temporal para el dashboard admin
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/user-management.php';

session_start();

echo "<h1>🔧 PARCHE TEMPORAL PARA DASHBOARD ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status{background:white;padding:1rem;margin:1rem 0;border-radius:8px;border-left:4px solid #007bff;}
.green{border-left-color:#28a745;background:#e8f5e8;}
.red{border-left-color:#dc3545;background:#ffebee;}
.yellow{border-left-color:#ffc107;background:#fff3cd;}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;}
</style>";

// Mostrar estado actual
echo "<div class='status'>";
echo "<h3>📋 ESTADO ACTUAL DE SESIÓN:</h3>";
if (!empty($_SESSION)) {
    echo "<table style='width:100%;border-collapse:collapse;'>";
    echo "<tr style='background:#f8f9fa;'><th style='padding:12px;border:1px solid #ddd;'>Variable</th><th style='padding:12px;border:1px solid #ddd;'>Valor</th></tr>";
    foreach ($_SESSION as $key => $value) {
        echo "<tr><td style='padding:12px;border:1px solid #ddd;'>\$_SESSION['{$key}']</td><td style='padding:12px;border:1px solid #ddd;'>{$value}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>❌ No hay sesión activa</p>";
}
echo "</div>";

// Aplicar parche de verificación más permisivo
echo "<div class='status green'>";
echo "<h3>🔧 APLICANDO PARCHE DE VERIFICACIÓN...</h3>";

// Forzar establecimiento de variables necesarias si no están
if (!isset($_SESSION['role']) && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    $_SESSION['role'] = 'admin';
    $_SESSION['user_id'] = 1;
    echo "<p>✅ Establecido role = 'admin'</p>";
}

if (!isset($_SESSION['user_id']) && isset($_SESSION['admin_logged_in'])) {
    $_SESSION['user_id'] = 1;
    echo "<p>✅ Establecido user_id = 1</p>";
}

// Verificar permisos después del parche
echo "<div class='status'>";
echo "<h3>✅ VERIFICACIÓN DESPUÉS DEL PARCHE:</h3>";

$isAuthenticated = false;
$userRole = '';

// Verificar sistema nuevo
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    $isAuthenticated = true;
    $userRole = $_SESSION['role'] ?? '';
    echo "<p>✅ Sistema nuevo: Autenticado (user_id = {$_SESSION['user_id']})</p>";
}

// Verificar sistema admin antiguo
if (!$isAuthenticated && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    $isAuthenticated = true;
    $userRole = 'admin';
    echo "<p>✅ Sistema admin antiguo: Autenticado</p>";
}

echo "<p><strong>isAuthenticated:</strong> " . ($isAuthenticated ? 'TRUE' : 'FALSE') . "</p>";
echo "<p><strong>userRole:</strong> '{$userRole}'</p>";

if ($userRole === 'admin') {
    echo "<p class='green' style='color:#28a745;'><strong>✅ ACCESO PERMITIDO - userRole es 'admin'</strong></p>";
    echo "<p><a href='admin/dashboard-fixed.php' class='btn'>📊 Acceder al Dashboard</a></p>";
} else {
    echo "<p class='red' style='color:#dc3545;'><strong>❌ ACCESO DENEGADO - userRole no es 'admin'</strong></p>";
}
echo "</div>";

echo "</div>";

echo "<div class='status yellow'>";
echo "<h3>🔗 OPCIONES DISPONIBLES:</h3>";
echo "<p><a href='admin/login.php' class='btn'>🔙 Login Admin Original</a></p>";
echo "<p><a href='admin-login-simple.php' class='btn'>🧪 Login Admin Simple</a></p>";
echo "<p><a href='admin-bypass.php' class='btn'>⚡ Bypass Admin</a></p>";
echo "</div>";
?>

