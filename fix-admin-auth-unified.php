<?php
echo "<h1>🔧 CORRIGIENDO AUTENTICACIÓN DE ADMINISTRADOR</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.status-error{border-color:#dc3545;background:#ffebee;}
</style>";

// Simular login de admin para verificar qué se está guardando
require_once 'config/session.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login_admin') {
        // Simular login de admin
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = 'admin@mitienda.com';
        
        // Sesiones para el nuevo sistema de autenticación
        $_SESSION['user_id'] = 1;
        $_SESSION['role'] = 'admin';
        $_SESSION['username'] = 'admin';
        $_SESSION['first_name'] = 'Administrador';
        $_SESSION['last_name'] = 'Sistema';
        
        echo "<div class='status-box status-success'>";
        echo "<h3>✅ SESIONES DE ADMIN ESTABLECIDAS</h3>";
        echo "<p>Redirigiendo...</p>";
        echo "<script>setTimeout(() => { window.location.href = 'admin-auth-test.php'; }, 2000);</script>";
        echo "</div>";
        exit;
    }
}

echo "<div class='status-box status-warning'>";
echo "<h3>🔍 ESTADO ACTUAL DE AUTENTICACIÓN:</h3>";

$checks = [
    'admin_logged_in' => isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'],
    'admin_email' => isset($_SESSION['admin_email']) && $_SESSION['admin_email'] === 'admin@mitienda.com',
    'user_id' => isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1,
    'role' => isset($_SESSION['role']) && $_SESSION['role'] === 'admin',
    'first_name' => isset($_SESSION['first_name']) && $_SESSION['first_name'] === 'Administrador'
];

echo "<ul>";
foreach ($checks as $check => $result) {
    echo "<li><strong>\$_SESSION['{$check}']:</strong> " . ($result ? "✅ CORRECTO" : "❌ FALTA/INCORRECTO") . "</li>";
}

$allCorrect = array_reduce($checks, fn($carry, $item) => $carry && $item, true);

echo "</ul>";
echo "<p style='font-weight:bold;font-size:1.2rem;'>Estado General: " . ($allCorrect ? "AUTENTICADO ✅" : "NO AUTENTICADO ❌") . "</p>";

if (!$allCorrect) {
    echo "<div class='status-box status-warning'>";
    echo "<h4>🔧 HACER LOGIN DE ADMINISTRADOR:</h4>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='action' value='login_admin'>";
    echo "<button type='submit' style='background:#007bff;color:white;padding:1rem 2rem;border:none;border-radius:5px;font-size:1.1rem;'>";
    echo "🛡️ Establecer Sesión de Administrador";
    echo "</button>";
    echo "</form>";
    echo "</div>";
}

echo "</div>";

if ($allCorrect) {
    echo "<div class='status-box status-success'>";
    echo "<h3>✅ ¿PROBAR NAVEGACIÓN ADMIN?</h3>";
    echo "<p><a href='admin/dashboard.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>Ir a Dashboard Admin</a></p>";
    echo "<p><a href='admin/products.php' style='background:#17a2b8;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin-left:1rem;'>Ir a Productos</a></p>";
    echo "<p><a href='admin/users.php' style='background:#ffc107;color:#333;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin-left:1rem;'>Ir a Usuarios</a></p>";
    echo "</div>";
}
?>

