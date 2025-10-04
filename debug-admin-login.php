<?php
echo "<h1>🔍 DEBUGGING LOGIN DE ADMINISTRADOR</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-info{border-color:#007bff;background:#e7f3ff;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-error{border-color:#dc3545;background:#ffebee;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.test-form{background:white;padding:2rem;border-radius:12px;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;}
input{padding:0.5rem;margin:0.5rem;border:1px solid #ddd;border-radius:5px;width:200px;}
</style>";

require_once 'config/session.php';
session_start();

echo "<div class='status-box status-error'>";
echo "<h3>🚨 PROBLEMA ESPECÍFICO:</h3>";
echo "<p><strong>Otros usuarios:</strong> ✅ Pueden iniciar sesión</p>";
echo "<p><strong>Administrador:</strong> ❌ No puede iniciar sesión</p>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'test_admin_login') {
    echo "<div class='status-box status-info'>";
    echo "<h3>🧪 PROBANDO LOGIN DE ADMINISTRADOR</h3>";
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<p><strong>Credenciales ingresadas:</strong></p>";
    echo "<p>Email: {$email}</p>";
    echo "<p>Contraseña: {$password}</p>";
    
    // Simular exactamente el proceso del login de admin
    if ($email === 'admin@mitienda.com' && $password === '123456') {
        echo "<p>✅ Credenciales correctas - Estableciendo sesiones...</p>";
        
        // Establecer sesiones como lo hace admin/login.php
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        $_SESSION['user_id'] = 1;
        $_SESSION['role'] = 'admin';
        $_SESSION['username'] = 'admin';
        $_SESSION['first_name'] = 'Administrador';
        $_SESSION['last_name'] = 'Sistema';
        
        echo "<p>✅ Todas las sesiones establecidas</p>";
        echo "<div style='background:#f0f0f0;padding:1rem;margin:1rem 0;border-radius:5px;'>";
        echo "<h4>Sesiones creadas:</h4>";
        echo "<ul>";
        foreach ($_SESSION as $key => $value) {
            echo "<li>\$_SESSION['{$key}'] = '{$value}'</li>";
        }
        echo "</ul>";
        echo "</div>";
        
        echo "<p><strong>Ahora probemos si el dashboard reconoce estas sesiones:</strong></p>";
        echo "<a href='admin/dashboard.php' class='btn'>📊 Probar Dashboard Admin</a>";
        
    } else {
        echo "<p>❌ Credenciales incorrectas</p>";
        echo "<p><strong>Credenciales correctas:</strong></p>";
        echo "<p>Email: admin@mitienda.com</p>";
        echo "<p>Contraseña: 123456</p>";
    }
    
    echo "</div>";
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'check_current_session') {
    echo "<div class='status-box status-warning'>";
    echo "<h3>📋 ESTADO ACTUAL DE SESIÓN</h3>";
    
    if (!empty($_SESSION)) {
        echo "<table style='width:100%;border-collapse:collapse;'>";
        echo "<tr style='background:#f8f9fa;'><th style='padding:12px;border:1px solid #ddd;'>Variable</th><th style='padding:12px;border:1px solid #ddd;'>Valor</th></tr>";
        foreach ($_SESSION as $key => $value) {
            echo "<tr><td style='padding:12px;border:1px solid #ddd;'>\$_SESSION['{$key}']</td><td style='padding:12px;border:1px solid #ddd;'>{$value}</td></tr>";
        }
        echo "</table>";
        
        // Evaluar autenticación
        $isAdminLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
        $hasUserId = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
        $hasAdminRole = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
        
        echo "<div style='margin-top:1rem;padding:1rem;background:#e7f3ff;border-radius:5px;'>";
        echo "<h4>Verificaciones:</h4>";
        echo "<p>✅ admin_logged_in: " . ($isAdminLoggedIn ? 'TRUE' : 'FALSE') . "</p>";
        echo "<p>✅ user_id: " . ($hasUserId ? 'TRUE' : 'FALSE') . "</p>";
        echo "<p>✅ role=admin: " . ($hasAdminRole ? 'TRUE' : 'FALSE') . "</p>";
        echo "</div>";
        
    } else {
        echo "<p>❌ No hay sesión activa</p>";
    }
    
    echo "</div>";
    
} else {
    echo "<div class='test-form'>";
    echo "<h3>🔑 TEST ESPECÍFICO DE LOGIN ADMINISTRADOR</h3>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='action' value='test_admin_login'>";
    echo "<p>Email: <input type='email' name='email' value='admin@mitienda.com' required></p>";
    echo "<p>Contraseña: <input type='password' name='password' value='123456' required></p>";
    echo "<button type='submit' class='btn'>🔑 Probar Login Admin</button>";
    echo "</form>";
    echo "</div>";
    
    echo "<div class='test-form'>";
    echo "<h3>🔍 VERIFICAR SESIÓN ACTUAL</h3>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='action' value='check_current_session'>";
    echo "<button type='submit' class='btn'>📋 Ver Sesión Actual</button>";
    echo "</form>";
    echo "</div>";
    
    echo "<div class='status-box status-warning'>";
    echo "<h3>🔗 COMPARAR CON OTROS LOGINS:</h3>";
    echo "<p>Si otros usuarios funcionan, comparemos sus sistemas de login:</p>";
    echo "<a href='auth/login.php' class='btn'>👤 Login de Usuarios</a>";
    echo "<a href='employee/login.php' class='btn'>💼 Login de Empleados</a>";
    echo "<a href='admin/login.php' class='btn'>🛡️ Login de Administradores</a>";
    echo "</div>";
}
?>

