<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO DEL PANEL ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.green{border-color:#28a745;background:#e8f5e8;}
.red{border-color:#dc3545;background:#ffebee;}
.yellow{border-color:#ffc107;background:#fff3cd;}
.info{border-color:#007bff;background:#e7f3ff;}
.link-test{padding:1rem;margin:1rem 0;background:white;border-radius:8px;border:1px solid #ddd;}
</style>";

// Verificar estado de sesión actual
echo "<div class='status info'>";
echo "<h3>📋 ESTADO DE SESIÓN ACTUAL:</h3>";
if (!empty($_SESSION)) {
    foreach ($_SESSION as $key => $value) {
        echo "<p><strong>{$key}:</strong> {$value}</p>";
    }
} else {
    echo "<p>❌ No hay sesión activa</p>";
}
echo "</div>";

// Verificar existencia de archivos del panel admin
echo "<div class='status'>";
echo "<h3>📁 VERIFICACIÓN DE ARCHIVOS DEL PANEL ADMIN:</h3>";

$adminFiles = [
    'admin/dashboard.php' => '📊 Dashboard Principal',
    'admin/login.php' => '🔑 Login',
    'admin/logout.php' => '🚪 Logout',
    'admin/products.php' => '📦 Gestión de Productos',
    'admin/orders.php' => '📋 Gestión de Pedidos',
    'admin/users.php' => '👥 Gestión de Usuarios',
    'admin/reports.php' => '📈 Reportes',
    'admin/payments-oxxo.php' => '💰 Pagos OXXO'
];

echo "<table style='width:100%;border-collapse:collapse;'>";
echo "<tr><th style='padding:12px;border:1px solid #ddd;background:#f8f9fa;'>Archivo</th><th style='padding:12px;border:1px solid #ddd;background:#f8f9fa;'>Descripción</th><th style='padding:12px;border:1px solid #ddd;background:#f8f9fa;'>Estado</th></tr>";

foreach ($adminFiles as $file => $description) {
    $exists = file_exists($file);
    $status = $exists ? '✅ EXISTE' : '❌ NO EXISTE';
    $color = $exists ? '#28a745' : '#dc3545';
    
    echo "<tr>";
    echo "<td style='padding:12px;border:1px solid #ddd;'>{$file}</td>";
    echo "<td style='padding:12px;border:1px solid #ddd;'>{$description}</td>";
    echo "<td style='padding:12px;border:1px solid #ddd;color:{$color};font-weight:bold;'>{$status}</td>";
    echo "</tr>";
}
echo "</table>";
echo "</div>";

// Probar cada enlace del panel
echo "<div class='status yellow'>";
echo "<h3>🔗 PRUEBA DE ENLACES DEL PANEL:</h3>";
echo "<p><strong>Haz clic en cada enlace y dime cuál te da pantalla en blanco:</strong></p>";

foreach ($adminFiles as $file => $description) {
    if (file_exists($file)) {
        echo "<div class='link-test'>";
        echo "<strong>{$description}</strong><br>";
        echo "<a href='{$file}' target='_blank' style='color:#007bff;margin-right:1rem;'>🔗 Abrir {$file}</a>";
        echo "<span style='color:#666;'>→ Reporta si da pantalla en blanco o error</span>";
        echo "</div>";
    }
}
echo "</div>";

// Diagnóstico específico de logout
echo "<div class='status'>";
echo "<h3>🚪 DIAGNÓSTICO DE LOGOUT:</h3>";

if (file_exists('admin/logout.php')) {
    echo "<p>✅ admin/logout.php existe</p>";
    
    // Leer el contenido del logout
    $logoutContent = file_get_contents('admin/logout.php');
    
    if (strpos($logoutContent, 'unset') !== false) {
        echo "<p>✅ Contiene comandos unset() para limpiar sesión</p>";
    } else {
        echo "<p>❌ NO contiene comandos unset()</p>";
    }
    
    if (strpos($logoutContent, 'session_destroy') !== false) {
        echo "<p>✅ Contiene session_destroy()</p>";
    } else {
        echo "<p>❌ NO contiene session_destroy()</p>";
    }
    
    if (strpos($logoutContent, 'Location:') !== false) {
        echo "<p>✅ Contiene redirección después del logout</p>";
    } else {
        echo "<p>❌ NO contiene redirección</p>";
    }
    
    echo "<p><a href='admin/logout.php' target='_blank' style='background:#dc3545;color:white;padding:1rem;text-decoration:none;border-radius:5px;'>🚪 PRUEBA LOGOUT AQUÍ</a></p>";
    
} else {
    echo "<p>❌ admin/logout.php NO EXISTE - Este es el problema del logout!</p>";
}

echo "</div>";

// Formulario para crear sesión de admin de prueba
echo "<div class='status green'>";
echo "<h3>🧪 CREAR SESIÓN DE ADMIN PARA PRUEBAS:</h3>";
echo "<form method='POST'>";
echo "<input type='hidden' name='action' value='create_admin_session'>";
echo "<button type='submit' style='background:#28a745;color:white;padding:1rem;border:none;border-radius:5px;cursor:pointer;'>🔧 Crear Sesión Admin Completa</button>";
echo "</form>";
echo "</div>";

// Detectar sesión de debug existente
if (isset($_SESSION['admin_debug'])) {
    echo "<div class='status'>";
    echo "<h3>📊 SESIÓN DE DEBUG ACTIVA:</h3>";
    echo "<p>Sesión admin creada para pruebas el " . date('H:i:s') . "</p>";
    echo "</div>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create_admin_session') {
    
    // Crear sesión completa de admin
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'admin';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    
    // Variables compatibles con UserManager
    $_SESSION['user_email'] = 'admin@mitienda.com';
    $_SESSION['user_name'] = 'Administrador Sistema';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_status'] = 'active';
    
    // Marcar como sesión de debug
    $_SESSION['admin_debug'] = date('H:i:s');
    
    echo "<div class='status green'>";
    echo "<h3>✅ SESIÓN DE ADMIN CREADA EXITOSAMENTE</h3>";
    echo "<p>Ahora prueba los enlaces del panel de arriba para identificar cuáles causan pantalla en blanco.</p>";
    echo "</div>";
}
?>

