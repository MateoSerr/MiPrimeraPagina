<?php
require_once 'config/session.php';
require_once 'includes/user-management-fixed.php';

echo "<h1>🧪 PRUEBA DE AUTENTICACIÓN CORREGIDA</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.status-error{border-color:#dc3545;background:#ffebee;}
.btn{background:#007bff;color:white;padding:0.75rem 1.5rem;text-decoration:none;border-radius:5px;margin:0.5rem;}
</style>";

try {
    // Probar la nueva función de autenticación
    $isAuthenticated = UserManagerFixed::checkAuthentication();
    
    echo "<div class='status-box " . ($isAuthenticated ? "status-success" : "status-error") . "'>";
    echo "<h3>" . ($isAuthenticated ? "✅ USUARIO AUTENTICADO" : "❌ NO AUTENTICADO") . "</h3>";
    
    if ($isAuthenticated) {
        $user = UserManagerFixed::getCurrentUser();
        echo "<p><strong>Usuario:</strong> {$user['name']}</p>";
        echo "<p><strong>Rol:</strong> {$user['role']}</p>";
        echo "<p><strong>Email:</strong> {$user['email']}</p>";
        
        echo "<div style='margin-top:2rem;'>";
        echo "<h4>🔗 ENLACES DE PRUEBA:</h4>";
        echo "<a href='admin/dashboard.php' class='btn'>📊 Dashboard Admin</a>";
        echo "<a href='admin/products.php' class='btn'>📦 Gestión de Productos</a>";
        echo "<a href='admin/users.php' class='btn'>👥 Gestión de Usuarios</a>";
        echo "<a href='admin/orders.php' class='btn'>📋 Gestión de Pedidos</a>";
        echo "<a href='admin/payments-oxxo.php' class='btn'>🏪 Pagos OXXO</a>";
        echo "</div>";
        
    } else {
        echo "<p>El usuario no está autenticado. ¿Quieres hacer login como admin?</p>";
        echo "<a href='fix-admin-auth-unified.php' class='btn'>🛡️ Hacer Login de Admin</a>";
    }
    
    echo "</div>";
    
    // Mostrar estado de sesión
    echo "<div class='status-box status-warning'>";
    echo "<h3>📋 ESTADO DE VARIABLES DE SESIÓN:</h3>";
    echo "<ul>";
    foreach (['admin_logged_in', 'admin_email', 'user_id', 'role', 'first_name', 'last_name'] as $var) {
        $value = $_SESSION[$var] ?? 'NO DEFINIDA';
        echo "<li><strong>\$_SESSION['{$var}']:</strong> {$value}</li>";
    }
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='status-box status-error'>";
    echo "<h3>❌ ERROR</h3>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

