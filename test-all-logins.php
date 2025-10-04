<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO COMPLETO DE LOGIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.test-section{background:#4a5568;padding:2rem;border-radius:12px;margin:2rem 0;}
.btn{background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
</style>";

echo "<div class='info'>";
echo "<h3>📊 ESTADO ACTUAL DE SESIÓN:</h3>";
if (empty($_SESSION)) {
    echo "<p>❌ NO HAY SESIÓN ACTIVA</p>";
} else {
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;overflow-x:auto;'>";
    print_r($_SESSION);
    echo "</pre>";
}
echo "</div>";

// Detectar tipo de usuario actual
$currentUserType = 'NONE';
$userInfo = [];

if (isset($_SESSION['role']) || isset($_SESSION['user_role'])) {
    $role = $_SESSION['role'] ?? $_SESSION['user_role'] ?? '';
    
    switch ($role) {
        case 'admin':
            $currentUserType = 'ADMIN';
            $userInfo = [
                'email' => $_SESSION['email'] ?? $_SESSION['user_email'] ?? 'No definido',
                'name' => $_SESSION['user_name'] ?? ($_SESSION['first_name'] ?? 'Admin') . ' ' . ($_SESSION['last_name'] ?? ''),
                'id' => $_SESSION['user_id'] ?? 'No definido'
            ];
            break;
        case 'employee':
            $currentUserType = 'EMPLEADO';
            $userInfo = [
                'email' => $_SESSION['email'] ?? $_SESSION['user_email'] ?? 'No definido', 
                'name' => $_SESSION['user_name'] ?? ($_SESSION['first_name'] ?? 'Empleado') . ' ' . ($_SESSION['last_name'] ?? ''),
                'id' => $_SESSION['user_id'] ?? 'No definido'
            ];
            break;
        case 'customer':
            $currentUserType = 'CLIENTE';
            $userInfo = [
                'email' => $_SESSION['email'] ?? $_SESSION['user_email'] ?? 'No definido',
                'name' => $_SESSION['user_name'] ?? ($_SESSION['first_name'] ?? 'Cliente') . ' ' . ($_SESSION['last_name'] ?? ''),
                'id' => $_SESSION['user_id'] ?? 'No definido'
            ];
            break;
    }
}

echo "<div class='" . ($currentUserType !== 'NONE' ? 'ok' : 'warning') . "'>";
echo "<h3>👤 USUARIO ACTUAL: {$currentUserType}</h3>";
if ($currentUserType !== 'NONE') {
    echo "<p><strong>Nombre:</strong> {$userInfo['name']}</p>";
    echo "<p><strong>Email:</strong> {$userInfo['email']}</p>";
    echo "<p><strong>ID:</strong> {$userInfo['id']}</p>";
} else {
    echo "<p>❌ Ningún usuario logueado actualmente</p>";
}
echo "</div>";

// Procesar logins de prueba
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'test_admin') {
        echo "<div class='test-section'>";
        echo "<h3>🧪 PROBANDO LOGIN ADMIN...</h3>";
        
        // Limpiar sesión anterior
        session_destroy();
        session_start();
        
        // Crear sesión admin completa PERO CORRECTA
        $_SESSION['user_id'] = 1;
        $_SESSION['email'] = 'admin@mitienda.com';
        $_SESSION['role'] = 'admin';
        $_SESSION['user_role'] = 'admin';
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = 'admin@mitienda.com';
        $_SESSION['first_name'] = 'Administrador';
        $_SESSION['last_name'] = 'Sistema';
        $_SESSION['user_name'] = 'Administrador Sistema';
        $_SESSION['username'] = 'admin';
        $_SESSION['user_email'] = 'admin@mitienda.com';
        $_SESSION['user_status'] = 'active';
        
        echo "<p>✅ Sesión admin creada correctamente</p>";
        echo "<p>🔗 <a href='test-admin-access.php' target='_blank' style='color:#28a745;'>Probar páginas admin</a></p>";
        echo "</div>";
        
    } elseif ($action === 'test_employee') {
        echo "<div class='test-section'>";
        echo "<h3>🧪 PROBANDO LOGIN EMPLEADO...</h3>";
        
        // Limpiar sesión anterior  
        session_destroy();
        session_start();
        
        // Crear sesión empleado completa
        $_SESSION['user_id'] = 2;
        $_SESSION['email'] = 'empleado@mitienda.com';
        $_SESSION['role'] = 'employee';
        $_SESSION['user_role'] = 'employee';
        $_SESSION['first_name'] = 'Empleado';
        $_SESSION['last_name'] = 'Sistema';
        $_SESSION['user_name'] = 'Empleado Sistema';
        $_SESSION['user_email'] = 'empleado@mitienda.com';
        $_SESSION['user_status'] = 'active';
        
        echo "<p>✅ Sesión empleado creada correctamente</p>";
        echo "<p>🔗 <a href='employee/dashboard.php' target='_blank' style='color:#28a745;'>Probar dashboard empleado</a></p>";
        echo "</div>";
        
    } elseif ($action === 'test_customer') {
        echo "<div class='test-section'>";
        echo "<h3>🧪 PROBANDO LOGIN CLIENTE...</h3>";
        
        // Limpiar sesión anterior
        session_destroy(); 
        session_start();
        
        // Crear sesión cliente completa
        $_SESSION['user_id'] = 100;
        $_SESSION['email'] = 'juan@cliente.com';
        $_SESSION['role'] = 'customer';
        $_SESSION['user_role'] = 'customer';
        $_SESSION['first_name'] = 'Juan';
        $_SESSION['last_name'] = 'Pérez';
        $_SESSION['user_name'] = 'Juan Pérez';
        $_SESSION['user_email'] = 'juan@cliente.com';
        $_SESSION['user_status'] = 'active';
        $_SESSION['customer_logged_in'] = true;
        
        echo "<p>✅ Sesión cliente creada correctamente</p>";
        echo "<p>🔗 <a href='index.php' target='_blank' style='color:#28a745;'>Probar página principal</a></p>";
        echo "</div>";
    }
}

// Formularios de prueba
echo "<div class='test-section'>";
echo "<h3>🚀 PRUEBAS DE LOGIN DIRECTAS:</h3>";

echo "<div style='display:grid;grid-template-columns:repeat(auto-fit,minmax:300px,1fr));gap:1rem;'>";

echo "<div style='background:#f8f9fa;padding:1rem;border-radius:8px;color:#000;'>";
echo "<h4>🧑‍💼 ADMIN</h4>";
echo "<p><strong>Credenciales:</strong><br>admin@mitienda.com<br>123456</p>";
echo "<form method='POST'><input type='hidden' name='action' value='test_admin'><button type='submit' style='background:#28a745;color:white;padding:0.5rem 1rem;border:none;border-radius:5px;cursor:pointer;'>Crear Sesión Admin</button></form>";
echo "</div>";

echo "<div style='background:#f8f9fa;padding:1rem;border-radius:8px;color:#000;'>";
echo "<h4>👷 EMPLEADO</h4>";
echo "<p><strong>Credenciales:</strong><br>empleado@mitienda.com<br>123456</p>";
echo "<form method='POST'><input type='hidden' name='action' value='test_employee'><button type='submit' style='background:#ffc107;color:#856404;padding:0.5rem 1rem;border:none;border-radius:5px;cursor:pointer;'>Crear Sesión Empleado</button></form>";
echo "</div>";

echo "<div style='background:#f8f9fa;padding:1rem;border-radius:8px;color:#000;'>";
echo "<h4>🛒 CLIENTE</h4>";
echo "<p><strong>Credenciales:</strong><br>juan@cliente.com<br>123456</p>";
echo "<form method='POST'><input type='hidden' name='action' value='test_customer'><button type='submit' style='background:#667eea;color:white;padding:0.5rem 1rem;border:none;border-radius:5px;cursor:pointer;'>Crear Sesión Cliente</button></form>";
echo "</div>";

echo "</div>";
echo "</div>";

// Links a páginas específicas para probar
echo "<div class='info'>";
echo "<h3>🔗 ENLACES DIRECTOS PARA PROBAR:</h3>";
echo "<p><strong>Si ya tienes sesión creada:</strong></p>";
echo "<div style='display:flex;gap:1rem;flex-wrap:wrap;'>";
echo "<a href='auth/login.php' class='btn'>🔑 Login Original</a>";
echo "<a href='admin/dashboard-simple.php' class='btn'>🧑‍💼 Dashboard Admin</a>";
echo "<a href='employee/dashboard.php' class='btn'>👷 Dashboard Empleado</a>";
echo "<a href='index.php' class='btn'>🛒 Pagina Principal</a>";
echo "</div>";
echo "</div>";
?>

