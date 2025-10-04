<?php
session_start();

// Simular exactamente el proceso del login de admin original
echo "<h1>🔍 DIAGNÓSTICO EXACTO DEL LOGIN ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.step{background:white;padding:1rem;margin:1rem 0;border-radius:8px;border-left:4px solid #007bff;}
.step-success{border-left-color:#28a745;background:#e8f5e8;}
.step-error{border-left-color:#dc3545;background:#ffebee;}
.status-box{padding:1rem;margin:1rem 0;border-radius:8px;}
.red{background:#ffebee;border:1px solid #dc3545;}
.green{background:#e8f5e8;border:1px solid #28a745;}
.yellow{background:#fff3cd;border:1px solid #ffc107;}
</style>";

echo "<div class='step'>";
echo "<h3>📝 PASO 1: INCLUYENDO ARCHIVOS DE CONFIGURACIÓN</h3>";
echo "<p>Simulando require_once de admin/login.php...</p>";

// Simular exactamente las inclusiones del admin/login.php
if (file_exists('config/session.php')) {
    echo "<p class='green'>✅ config/session.php encontrado</p>";
} else {
    echo "<p class='red'>❌ config/session.php NO ENCONTRADO</p>";
}

if (file_exists('config/database.php')) {
    echo "<p class='green'>✅ config/database.php encontrado</p>";
} else {
    echo "<p class='red'>❌ config/database.php NO ENCONTRADO</p>";
}

if (file_exists('includes/functions.php')) {
    echo "<p class='green'>✅ includes/functions.php encontrado</p>";
} else {
    echo "<p class='red'>❌ includes/functions.php NO ENCONTRADO</p>";
}

echo "</div>";

echo "<div class='step'>";
echo "<h3>🔑 PASO 2: VERIFICACIÓN DE SESIÓN INICIAL</h3>";

// Simular la verificación de sesión inicial de admin/login.php líneas 8-12
if (isset($_SESSION['admin_logged_in']) || (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')) {
    echo "<p class='yellow'>⚠️ Ya está logueado - debería redirigir a dashboard</p>";
    echo "<p>admin_logged_in: " . (isset($_SESSION['admin_logged_in']) ? $_SESSION['admin_logged_in'] : 'NO SET') . "</p>";
    echo "<p>role: " . (isset($_SESSION['role']) ? $_SESSION['role'] : 'NO SET') . "</p>";
} else {
    echo "<p class='green'>✅ Verificación inicial correcta - puede proceder con login</p>";
}
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div class='step'>";
    echo "<h3>📋 PASO 3: PROCESANDO CREDENCIALES</h3>";
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<p>Email recibido: <strong>{$email}</strong></p>";
    echo "<p>Contraseña recibida: <strong>{$password}</strong></p>";
    
    // Simular exactamente las credenciales del admin/login.php
    if ($email === 'admin@mitienda.com' && $password === '123456') {
        echo "<p class='green'>✅ Credenciales CORRECTAS - Creando sesiones...</p>";
        
        // Simular exactamente las sesiones del admin/login.php líneas 36-43
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        
        // Sesiones para el nuevo sistema de autenticación
        $_SESSION['user_id'] = 1;
        $_SESSION['role'] = 'admin';
        $_SESSION['username'] = 'admin';
        $_SESSION['first_name'] = 'Administrador';
        $_SESSION['last_name'] = 'Sistema';
        
        echo "<div class='status-box green'>";
        echo "<h4>✅ SESIONES CREADAS EXITOSAMENTE:</h4>";
        foreach ($_SESSION as $key => $value) {
            echo "<p><strong>{$key}:</strong> {$value}</p>";
        }
        echo "</div>";
        
        echo "<div class='step'>";
        echo "<h3>🎯 PASO 4: SIMULANDO VERIFICACIÓN DEL DASHBOARD</h3>";
        
        // Simular exactamente la verificación del admin/dashboard.php líneas 11-36
        $isAuthenticated = false;
        $userRole = '';
        
        // Verificar sistema nuevo (líneas 15-18)
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            $isAuthenticated = true;
            $userRole = $_SESSION['role'] ?? '';
            echo "<p class='green'>✅ Verificación sistema nuevo: AUTENTICADO</p>";
            echo "<p>user_id: {$_SESSION['user_id']}</p>";
            echo "<p>role: {$userRole}</p>";
        } else {
            echo "<p class='red'>❌ Verificación sistema nuevo: NO AUTENTICADO</p>";
        }
        
        // Verificar sistema admin antiguo (líneas 21-25)
        if (!$isAuthenticated && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
            $isAuthenticated = true;
            $userRole = 'admin';
            echo "<p class='green'>✅ Verificación sistema admin antiguo: AUTENTICADO</p>";
        } else {
            echo "<p class='gray'>⚪ Verificación sistema admin antiguo: Ya autenticado por nuevo sistema</p>";
        }
        
        echo "<p><strong>isAuthenticated:</strong> " . ($isAuthenticated ? 'TRUE' : 'FALSE') . "</p>";
        echo "<p><strong>userRole:</strong> '{$userRole}'</p>";
        
        // Verificación final de permisos (líneas 33-36)
        if ($isAuthenticated && $userRole !== 'admin') {
            echo "<p class='red'>❌ PROBLEMA: userRole no es 'admin' - sería redirigido a 403.php</p>";
            echo "<p>userRole actual: '{$userRole}'</p>";
            echo "<p>Comparación: '{$userRole}' !== 'admin' = " . ($userRole !== 'admin' ? 'TRUE' : 'FALSE') . "</p>";
        } else {
            echo "<p class='green'>✅ VERIFICACIÓN DE PERMISOS: CORRECTA</p>";
            echo "<p>userRole '{$userRole}' es igual a 'admin': " . ($userRole === 'admin' ? 'TRUE' : 'FALSE') . "</p>";
        }
        
        echo "</div>";
        
        echo "<div class='step-success'>";
        echo "<h3>🚀 RESULTADO: ACCESO AL DASHBOARD PERMITIDO</h3>";
        echo "<p><a href='admin/dashboard.php' style='background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>📊 IR AL DASHBOARD</a></p>";
        echo "</div>";
        
    } else {
        echo "<p class='red'>❌ Credenciales incorrectas</p>";
    }
    
    echo "</div>";
    
} else {
    echo "<div class='step'>";
    echo "<h3>🔑 FORMULARIO DE LOGIN EXACTO</h3>";
    echo "<form method='POST'>";
    echo "<p>Email: <input type='email' name='email' value='admin@mitienda.com' required></p>";
    echo "<p>Contraseña: <input type='password' name='password' value='123456' required></p>";
    echo "<button type='submit'>🔑 Probar Login Exacto</button>";
    echo "</form>";
    echo "</div>";
}

echo "<div class='step'>";
echo "<h3>🔗 ENLACES ADICIONALES</h3>";
echo "<p><a href='admin/login.php'>🔙 Login Admin Original</a></p>";
echo "<p><a href='admin/dashboard.php'>🎯 Dashboard Admin</a></p>";
echo "<p><a href='admin-login-simple.php'>🧪 Login Admin Simple</a></p>";
echo "</div>";
?>

