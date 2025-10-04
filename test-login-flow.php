<?php
echo "<h1>🧪 TEST DE FLUJO DE LOGIN DE ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.test-form{background:white;padding:2rem;border-radius:12px;margin:2rem 0;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;display:inline-block;}
.status{background:#28a745;color:white;padding:1rem;border-radius:5px;margin:1rem 0;}
</style>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simular login de admin
    require_once 'config/session.php';
    session_start();
    
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    
    echo "<div class='status'>";
    echo "<h3>✅ SIMULACIÓN DE LOGIN EXITOSA</h3>";
    echo "<p>Sesiones establecidas correctamente.</p>";
    echo "<p><strong>Próximo paso:</strong> Probar redirección al dashboard...</p>";
    echo "</div>";
    
    // Esperar 2 segundos y redirigir
    echo "<script>setTimeout(() => { window.location.href = 'admin/dashboard.php'; }, 2000);</script>";
    echo "<p>🔄 Redirigiendo automáticamente en 2 segundos...</p>";
    echo "<p><a href='admin/dashboard.php' class='btn'>📊 Ir a Dashboard Manualmente</a></p>";
    
} else {
    echo "<div class='test-form'>";
    echo "<h3>🔑 TEST DE LOGIN DE ADMINISTRADOR</h3>";
    echo "<form method='POST'>";
    echo "<p><strong>Credenciales:</strong></p>";
    echo "<ul>";
    echo "<li>Email: admin@mitienda.com</li>";
    echo "<li>Contraseña: 123456</li>";
    echo "</ul>";
    echo "<p>Este test simula el login completo y prueba la redirección.</p>";
    echo "<button type='submit' class='btn'>🚀 Simular Login de Admin</button>";
    echo "</form>";
    echo "</div>";
    
    echo "<div class='test-form'>";
    echo "<h3>🔍 ENLACES DIRECTOS PARA TESTING:</h3>";
    echo "<a href='admin/login.php' class='btn'>🛡️ Login Admin Real</a>";
    echo "<a href='admin/dashboard.php' class='btn'>📊 Dashboard Directo</a>";
    echo "<a href='admin/products.php' class='btn'>📦 Productos Directo</a>";
    echo "<a href='debug-session-issues.php' class='btn'>🔍 Debug Sesiones</a>";
    echo "</div>";
    
    // Mostrar estado actual de sesión
    require_once 'config/session.php';
    session_start();
    
    if (!empty($_SESSION)) {
        echo "<div class='test-form'>";
        echo "<h3>📋 SESIÓN ACTUAL:</h3>";
        echo "<ul>";
        foreach ($_SESSION as $key => $value) {
            echo "<li><strong>{$key}:</strong> {$value}</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
}
?>
