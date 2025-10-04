<?php
session_start();

echo "<h1>🧪 PRUEBA ACCESO PÁGINAS ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px；margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.btn{background:#667eea;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
</style>";

// Verificar sesión admin
echo "<div class='info'>";
echo "<h3>📊 VERIFICACIÓN SESIÓN ADMIN:</h3>";

$adminChecks = [
    'user_id == 1' => isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1,
    'role === admin' => isset($_SESSION['role']) && $_SESSION['role'] === 'admin',
    'user_role === admin' => isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin', 
    'admin_logged_in = true' => isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'],
];

$totalChecks = count($adminChecks);
$passedChecks = 0;

foreach ($adminChecks as $check => $result) {
    $status = $result ? '✅ SÍ' : '❌ NO';
    $passedChecks += $result ? 1 : 0;
    echo "<p><strong>{$check}:</strong> {$status}</p>";
}

$isAdminComplete = $passedChecks >= 3;
echo "<br><p><strong>Sesión Admin Completa:</strong> " . ($isAdminComplete ? "✅ {$passedChecks}/{$totalChecks}" : "❌ {$passedChecks}/{$totalChecks}") . "</p>";
echo "</div>";

// Lista de páginas admin para probar
$adminPages = [
    'admin/dashboard-minimal.php' => 'Dashboard Minimal (sin verificaciones)',
    'admin/dashboard-simple.php' => 'Dashboard Simple (verificaciones básicas)',  
    'admin/dashboard.php' => 'Dashboard Principal (verificaciones completas)',
    'admin/products.php' => 'Gestión de Productos (verificación estricta)',
    'admin/users.php' => 'Gestión de Usuarios (verificación estricta)',
    'admin/orders.php' => 'Gestión de Pedidos (verificación estricta)',
    'admin/payments-oxxo.php' => 'Pagos OXXO (verificación estricta)'
];

echo "<div class='" . ($isAdminComplete ? 'ok' : 'warning') . "'>";
echo "<h3>" . ($isAdminComplete ? "🎉 PÁGINAS ADMIN DISPONIBLES" : "⚠️ ACCESO LIMITADO") . "</h3>";

if ($isAdminComplete) {
    echo "<p>✅ Todas las páginas admin deberían funcionar sin problemas</p>";
    echo "<p>✅ Ya no deberías ver pantallas de login innecesarias</p>";
} else {
    echo "<p>❌ Algunas páginas pueden pedir login de nuevo</p>";
}

echo "<div style='display:grid;grid-template-columns:repeat(auto-fit,minmax:300px,1fr));gap:1rem;margin-top:2rem;'>";

foreach ($adminPages as $url => $description) {
    $willWork = false;
    
    // Determinar si la página funcionará
    if (strpos($url, 'minimal') !== false) {
        $willWork = true; // Siempre funciona
    } elseif (strpos($url, 'simple') !== false) {
        $willWork = $adminChecks['user_id == 1'] || $adminChecks['role === admin'] || $adminChecks['admin_logged_in = true'];
    } else {
        $willWork = $adminChecks['user_id == 1'] && $adminChecks['role === admin']; // Verificación estricta
    }
    
    $statusIcon = $willWork ? '✅' : '❌';
    $statusClass = $willWork ? 'success' : 'error';
    $statusText = $willWork ? 'FUNCIONARÁ' : 'PEDIRÁ LOGIN';
    
    echo "<div style='background:#4a5568;padding:1rem;border-radius:8px;'>";
    echo "<h4>{$statusIcon} " . basename($url) . "</h4>";
    echo "<p><small>{$description}</small></p>";
    echo "<p><strong>Estado:</strong> <span style='color:" . ($willWork ? '#28a745' : '#dc3545') . ";'>{$statusText}</span></p>";
    
    if ($willWork) {
        echo "<a href='{$url}' target='_blank' style='color:#28a745;text-decoration:none;'>🔗 Probar esta página</a>";
    } else {
        echo "<span style='color:#dc3545;'>❌ Requiere corrección de sesión</span>";
    }
    
    echo "</div>";
}

echo "</div>";
echo "</div>";

// Botones de acción
echo "<div style='text-align:center;margin:2rem 0;'>";
echo "<a href='auth/login.php' class='btn'>🔑 Login Admin Original</a>";
echo "<a href='test-all-logins.php' class='btn'>🔄 Volver a Pruebas</a>";
echo "</div>";
?>

