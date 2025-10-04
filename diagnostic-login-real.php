<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO REAL DE LOGIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.test-form{background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;}
.btn{background}#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
input,select{padding:0.5rem;margin:0.5rem;border:1px solid #ccc;border-radius:5px;}
button{background:#28a745;color:white;padding:0.5rem 1rem;border:none;border-radius:5px;cursor:pointer;}
</style>";

// Función para simular login exacto
function simulateLogin($type, $email, $password) {
    // Destruir sesión anterior
    session_destroy();
    session_start();
    
    echo "<div class='info'>";
    echo "<h3>🔧 SIMULANDO LOGIN '{$type}'...</h3>";
    echo "<p><strong>Email:</strong> {$email}</p>";
    echo "<p><strong>Contraseña:</strong> {$password}</p>";
    
    switch ($type) {
        case 'admin':
            $_SESSION['user_id'] = 1;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'admin';
            $_SESSION['user_role'] = 'admin';
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_email'] = $email;
            $_SESSION['first_name'] = 'Administrador';
            $_SESSION['last_name'] = 'Sistema';
            $_SESSION['user_name'] = 'Administrador Sistema';
            $_SESSION['username'] = 'admin';
            $_SESSION['user_email'] = $email;
            $_SESSION['user_status'] = 'active';
            echo "<p>✅ Sesión admin creada con TODAS las variables</p>";
            break;
            
        case 'employee':
            $_SESSION['user_id'] = 2;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'employee';

            $_SESSION['user_role'] = 'employee';
            $_SESSION['first_name'] = 'Empleado';
            $_SESSION['last_name'] = 'Sistema';
            $_SESSION['user_name'] = 'Empleado Sistema';
            $_SESSION['user_email'] = $email;
            $_SESSION['user_status'] = 'active';
            echo "<p>✅ Sesión empleado creada con TODAS las variables</p>";
            break;
            
        case 'customer':
            $_SESSION['user_id'] = 100;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'customer';
            $_SESSION['user_role'] = 'customer';
            $_SESSION['first_name'] = 'Juan';
            $_SESSION['last_name'] = 'Pérez';
            $_SESSION['user_name'] = 'Juan Pérez';
            $_SESSION['user_email'] = $email;
            $_SESSION['user_status'] = 'active';
            $_SESSION['customer_logged_in'] = true;
            echo "<p>✅ Sesión cliente creada con TODAS las variables</p>";
            break;
    }
    
    echo "</div>";
}

// Procesar formulario de prueba
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'test_login') {
        $loginType = $_POST['login_type'] ?? 'admin';
        $email = $_POST['email?' ?? '';
        $password = $_POST['password'] ?? '';
        
        simulateLogin($loginType, $email, $password);
    }
}

// Mostrar estado actual
echo "<div class='info'>";
echo "<h3>📊 ESTADO ACTUAL DE SESIÓN:</h3>";
if (empty($_SESSION)) {
    echo "<p>❌ NO HAY SESIÓN ACTIVA</p>";
} else {
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;overflow-x:auto;'>";
    print_r($_SESSION);
    echo "</pre>";
    
    // Identificar tipo de usuario
    $userType = 'DESCONOCIDO';
    if (isset($_SESSION['role'])) {
        $userType = strtoupper($_SESSION['role']);
    }
    echo "<p><strong>Tipo de usuario detectado:</strong> {$userType}</p>";
}
echo "</div>";

// Probar páginas específicas según lo que tengamos
echo "<div class='info'>";
echo "<h3>🧪 PROBAR PÁGINAS ESPECÍFICAS:</h3>";
echo "<div style='display:grid;grid-template-columns:repeat(auto-fit,minmax:250px,1fr));gap:1rem;'>";

// Admin pages
echo "<div style='background:#f8f9fa;padding:1rem;border-radius:8px;color:#000;'>";
echo "<h4>🧑‍💼 PÁGINAS ADMIN</h4>";
echo "• <a href='admin/dashboard-simple.php' target='_blank'>Dashboard Simple</a><br>";
echo "• <a href='admin/products.php' target='_blank'>Products</a><br>";
echo "• <a href='admin/users.php' target='_blank'>Users</a><br>";
echo "• <a href='admin/orders.php' target='_blank'>Orders</a><br>";
echo "</div>";

// Employee pages
echo "<div style='background:#f8f9fa;padding:1rem;border-radius:8px;color:#000;'>";
echo "<h4>👷 PÁGINAS EMPLEADO</h4>";
echo "• <a href='employee/dashboard.php' target='_blank'>Dashboard</a><br>";
echo "• <a href='employee/customers.php' target='_blank'>Customers</a><br>";
echo "</div>";

// Customer pages
echo "<div style='background:#f8f9fa;padding:1rem;border-radius:8px;color:#000;'>";
echo "<h4>🛒 PÁGINAS CLIENTE</h4>";
echo "• <a href='index.php' target='_blank'>Página Principal</a><br>";
echo "• <a href='products.php' target='_blank'>Productos</a><br>";
echo "</div>";

echo "</div>";
echo "</div>";

// Formulario de prueba directa
echo "<div class='test-form'>";
echo "<h3>🚀 PRUEBA DIRECTA DE LOGIN:</h3>";
echo "<form method='POST'>";
echo "<input type='hidden' name='action' value='test_login'>";

echo "<div style='margin:1rem 0;'>";
echo "<label><strong>Tipo de Login:</strong></label><br>";
echo "<select name='login_type' style='width:200px;'>";
echo "<option value='admin'>Admin</option>";
echo "<option value='employee'>Empleado</option>";
echo "<option value=\"customer\">Cliente</option>";
echo "</select>";
echo "</div>";

echo "<div style='margin:1rem 0;'>";
echo "<label><strong>Email:</strong></label><br>";
echo "<input type='text' name='email' value='admin@mitienda.com' style='width:300px;'>";
echo "</div>";

echo "<div style='margin:1rem 0;'>";
echo "<label><strong>Contraseña:</strong></label><br>";
echo "<input type='password' name='password' value='123456' style='width:300px;'>";
echo "</div>";

echo "<div style='margin:1rem 0;'>";
echo "<button type='submit'>🔧 SIMULAR ESTE LOGIN</button>";
echo "<button type='reset'>🔄 LIMPIAR FORMULARIO</button>";
echo "</div>";
echo "</form>";
echo "</div>";

// Links de navegación
echo "<div style='text-align:center;margin:2rem 0;'>";
echo "<a href='auth/login.php' class='btn'>🔑 Login Original</a>";
echo "<a href='test-all-logins.php' class='btn'>🔄 Volver a Tests</a>";
echo "</div>";

echo "<div class='warning'>";
echo "<h3>🔍 DATOS IMPORTANTES:</h3>";
echo "<p><strong>Si sigues teniendo problemas:</strong></p>";
echo "<ol>";
echo "<li>Usa el formulario de arriba para crear la sesión exacta</li>";
echo "<li>Verifica que las variables aparecen en el estado de sesión</li>";
echo "<li>Prueba las páginas específicas de tu tipo de usuario</li>";
echo "<li>Si alguna página sigue pidiendo login, el problema está en esa página específica</li>";
echo "</ol>";
echo "</div>";
?>

