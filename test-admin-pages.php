<?php
session_start();

echo "<h1>🧪 PRUEBA DE PÁGINAS ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.test-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax:300px,1fr));gap:2rem;margin:2rem 0;}
.test-card{background:#4a5568;padding:1rem;border-radius:8px;}
.success-link{color:#28a745;text-decoration:none;display:inline-block;margin:0.5rem 0;}
.error-link{color:#dc3545;text-decoration:none;display:inline-block;margin:0.5rem 0;}
.btn{background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
</style>";

// Verificar todas las condiciones admin
echo "<div class='info'>";
echo "<h3>📊 VERIFICACIÓN ACTUAL DE SESIÓN ADMIN:</h3>";

$checks = [
    'user_id' => isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1,
    'role_admin' => isset($_SESSION['role']) && $_SESSION['role'] === 'admin',  
    'user_role_admin' => isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin',
    'admin_logged_in' => isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'],
];

foreach ($checks as $check => $result) {
    $status = $result ? '✅ SÍ' : '❌ NO';
    echo "<p><strong>{$check}:</strong> {$status}</p>";
}

$isAdminComplete = $checks['user_id'] && $checks['role_admin'];
echo "<br><p><strong>¿Admin Completo (user_id + role)?</strong> " . ($isAdminComplete ? '✅ SÍ' : '❌ NO') . "</p>";
echo "</div>";

// Listar todas las páginas admin para probar
echo "<div class='test-grid'>";

$adminPages = [
    [
        'name' => 'Dashboard Minimal',
        'url' => 'admin/dashboard-minimal.php',
        'description' => 'Sin verificaciones → Siempre funciona',
        'working' => true,
        'reason' => 'Sin verificaciones'
    ],
    [
        'name' => 'Dashboard Simple', 
        'url' => 'admin/dashboard-simple.php',
        'description' => 'Con modo debugging → Casi siempre funciona',
        'working' => $checks['admin_logged_in'] || $checks['user_role_admin'] || $checks['role_admin'],
        'reason' => 'Verificaciones múltiples'
    ],
    [
        'name' => 'Gestión de Productos',
        'url' => 'admin/products.php', 
        'description' => 'Requiere: user_id + role = admin',
        'working' => $isAdminComplete,
        'reason' => 'Verificación estricta'
    ],
    [
        'name' => 'Gestión de Usuarios',
        'url' => 'admin/users.php',
        'description' => 'Requiere: user_id + role = admin', 
        'working' => $isAdminComplete,
        'reason' => 'Verificación estricta'
    ],
    [
        'name' => 'Gestión de Pedidos',
        'url' => 'admin/orders.php',
        'description' => 'Requiere: user_id + role = admin',
        'working' => $isAdminComplete,
        'reason' => 'Verificación estricta'
    ],
    [
        'name' => 'Pagos OXXO',
        'url' => 'admin/payments-oxxo.php',
        'description' => 'Requiere: user_id + role = admin',
        'working' => $isAdminComplete,
        'reason' => 'Verificación estricta'
    ],
    [
        'name' => 'Dashboard Principal',
        'url' => 'admin/dashboard.php',
        'description' => 'Verificación combinada compleja',
        'working' => $checks['user_id'] || $checks['admin_logged_in'],
        'reason' => 'Verificación múltiple'
    ]
];

echo "</div><div class='test-grid'>";

foreach ($adminPages as $page) {
    $statusClass = $page['working'] ? 'ok' : 'error';
    $linkClass = $page['working'] ? 'success-link' : 'error-link';
    $icon = $page['working'] ? '✅' : '❌';
    
    echo "<div class='test-card'>";
    echo "<h4>{$icon} {$page['name']}</h4>";
    echo "<p>{$page['description']}</p>";
    echo "<p><strong>Estado:</strong> " . ($page['working'] ? 'FUNCIONARÁ' : 'PEDIRÁ LOGIN') . "</p>";
    echo "<p><strong>Por qué:</strong> {$page['reason']}</p>";
    
    if ($page['working']) {
        echo "<a href='{$page['url']}' class='{$linkClass}' target='_blank'>🔗 Probar esta página</a>";
    } else {
        echo "<span class='error-link'>❌ Necesita corrección de sesión</span>";
    }
    echo "</div>";
}

echo "</div>";

// Resumen
echo "<div class='" . ($isAdminComplete ? 'ok' : 'warning') . "'>";
echo "<h3>" . ($isAdminComplete ? '🎉 SESIÓN ADMIN COMPLETA' : '⚠️ SESIÓN ADMIN INCOMPLETA') . "</h3>";

if ($isAdminComplete) {
    echo "<p>✅ Todas las páginas admin deberían funcionar correctamente</p>";
    echo "<p>✅ Ya no deberías ver pantallas de login innecesarias</p>";
} else {
    echo "<p>❌ Algunas páginas admin te pedirán login de nuevo</p>";
    echo "<p>⚠️ Necesitas hacer login desde auth/login.php para tener todas las variables</p>";
}

echo "<div style='margin:2rem 0;text-align:center;'>";
echo "<a href='auth/login.php' class='btn'>🔑 Ir al Login Admin</a>";
echo "<a href='debug-admin-session-conflict.php' class='btn'>🔍 Diagnóstico Detallado</a>";
echo "</div>";
echo "</div>";
?>

