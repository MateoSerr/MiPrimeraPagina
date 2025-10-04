<?php
echo "<h1>🔍 DEBUGGING DEL FLUJO DE LOGIN ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.debug-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.debug-success{border-color:#28a745;background:#e8f5e8;}
.debug-warning{border-color:#ffc107;background:#fff3cd;}
.debug-error{border-color:#dc3545;background:#ffebee;}
.test-form{background:white;padding:2rem;border-radius:12px;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;}
</style>";

require_once 'config/session.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<div class='debug-box debug-success'>";
    echo "<h3>🔑 SIMULANDO LOGIN ADMIN</h3>";
    
    if ($email === 'admin@mitienda.com' && $password === '123456') {
        // Establecer todas las sesiones necesarias
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        $_SESSION['user_id'] = 1;
        $_SESSION['role'] = 'admin';
        $_SESSION['username'] = 'admin';
        $_SESSION['first_name'] = 'Administrador';
        $_SESSION['last_name'] = 'Sistema';
        
        echo "<p>✅ Login exitoso con credenciales correctas</p>";
        echo "<p>Sesiones establecidas:</p>";
        echo "<ul>";
        echo "<li>\$_SESSION['admin_logged_in'] = " . ($_SESSION['admin_logged_in'] ? 'true' : 'false') . "</li>";
        echo "<li>\$_SESSION['user_id'] = " . $_SESSION['user_id'] . "</li>";
        echo "<li>\$_SESSION['role'] = " . $_SESSION['role'] . "</li>";
        echo "</ul>";
        
        echo "<div style='margin-top:2rem;'>";
        echo "<h4>🔗 PRÓXIMO PASO:</h4>";
        echo "<p>Probemos si el dashboard detecta correctamente las sesiones:</p>";
        echo "<a href='admin/dashboard.php' class='btn'>📊 Ir al Dashboard</a>";
        echo "</div>";
        
    } else {
        echo "<p>❌ Credenciales incorrectas</p>";
        echo "<p>Usa: admin@mitienda.com / 123456</p>";
    }
    
    echo "</div>";
} else {
    echo "<div class='test-form'>";
    echo "<h3>🧪 TEST SIMULADO DE LOGIN ADMIN</h3>";
    echo "<form method='POST'>";
    echo "<p><strong>Introduce las credenciales del admin:</strong></p>";
    echo "<p>Email: <input type='email' name='email' value='admin@mitienda.com' required></p>";
    echo "<p>Contraseña: <input type='password' name='password' value='123456' required></p>";
    echo "<button type='submit' class='btn'>🔑 Simular Login</button>";
    echo "</form>";
    echo "</div>";
    
    // Mostrar estado actual de sesión
    echo "<div class='debug-box debug-warning'>";
    echo "<h3>📋 ESTADO ACTUAL DE SESIÓN:</h3>";
    if (!empty($_SESSION)) {
        echo "<ul>";
        foreach ($_SESSION as $key => $value) {
            echo "<li><strong>\$_SESSION['{$key}']:</strong> {$value}</li>";
        }
        echo "</ul>";
        
        // Verificar qué tipo de autenticación tenemos
        $isNewSystem = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
        $isOldSystem = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
        
        echo "<p><strong>Tipo de autenticación:</strong> ";
        if ($isNewSystem && $isOldSystem) {
            echo "AMBOS SISTEMAS ✅</p>";
        } elseif ($isNewSystem) {
            echo "SISTEMA NUEVO ✅</p>";
        } elseif ($isOldSystem) {
            echo "SISTEMA ANTIGUO ✅</p>";
        } else {
            echo "NINGUNO ❌</p>";
        }
        
    } else {
        echo "<p>❌ No hay sesión activa</p>";
    }
    echo "</div>";
    
    echo "<div class='debug-box debug-success'>";
    echo "<h3>🔗 ENLACES DIRECTOR</h3>";
    echo "<a href='admin/login.php' class='btn'>🛡️ Login Admin Real</a>";
    echo "<a href='admin/dashboard.php' class='btn'>📊 Dashboard Directo</a>";
    echo "<a href='admin/products.php' class='btn'>📦 Productos Directo</a>";
    echo "</div>";
}
?>

