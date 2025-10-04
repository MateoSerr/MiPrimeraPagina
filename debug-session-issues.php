<?php
echo "<h1>🔍 DEBUGGING DE SESIONES DE ADMINISTRADOR</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.debug-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.debug-info{border-color:#007bff;background:#e7f3ff;}
.debug-success{border-color:#28a745;background:#e8f5e8;}
.debug-error{border-color:#dc3545;background:#ffebee;}
.debug-warning{border-color:#ffc107;background:#fff3cd;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;font-weight:bold;}
.red{color:#dc3545;font-weight:bold;}
.green{color:#28a745;font-weight:bold;}
.yellow{color:#856404;font-weight:bold;}
</style>";

session_start();

echo "<div class='debug-box debug-info'>";
echo "<h3>🔧 CONFIGURACIÓN ACTUAL DE SESIONES PHP:</h3>";

echo "<table>";
echo "<thead><tr><th>Configuración</th><th>Valor Actual</th></tr></thead>";
echo "<tbody>";

$sessionConfigs = [
    'session.name' => ini_get('session.name'),
    'session.cookie_lifetime' => ini_get('session.cookie_lifetime'),
    'session.cookie_path' => ini_get('session.cookie_path'),
    'session.cookie_domain' => ini_get('session.cookie_domain'),
    'session.use_cookies' => ini_get('session.use_cookies'),
    'session.use_only_cookies' => ini_get('session.use_only_cookies'),
    'session.gc_maxlifetime' => ini_get('session.gc_maxlifetime'),
    'session.auto_start' => ini_get('session.auto_start'),
];

foreach ($sessionConfigs as $config => $value) {
    $status = 'good';
    if ($config === 'session.cookie_lifetime' && $value == 0) {
        $status = 'warning';
    } elseif ($config === 'session.gc_maxlifetime' && $value < 3600) {
        $status = 'warning';
    }
    
    echo "<tr>";
    echo "<td>{$config}</td>";
    echo "<td class='" . ($status === 'good' ? 'green' : 'yellow') . "'>" . ($value === '' ? 'Vacío' : $value) . "</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";
echo "</div>";

echo "<div class='debug-box debug-info'>";
echo "<h3>📋 ESTADO ACTUAL DE LA SESIÓN:</h3>";

if (empty($_SESSION)) {
    echo "<p class='yellow'>❌ SESIÓN VACÍA - No hay datos en \$_SESSION</p>";
} else {
    echo "<p class='green'>✅ SESIÓN ACTIVA - Datos encontrados:</p>";
    
    echo "<table>";
    echo "<thead><tr><th>Variable</th><th>Valor</th><th>Tipo</th></tr></thead>";
    echo "<tbody>";
    
    foreach ($_SESSION as $key => $value) {
        $valueStr = is_string($value) ? $value : (is_array($value) ? implode(', ', $value) : var_export($value, true));
        echo "<tr>";
        echo "<td>\$_SESSION['{$key}']</td>";
        echo "<td>{$valueStr}</td>";
        echo "<td>" . gettype($value) . "</td>";
        echo "</tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
}

echo "</div>";

echo "<div class='debug-box debug-warning'>";
echo "<h3>🕵️ VERIFICACIÓN DE AUTENTICACIÓN ADMIN:</h3>";

// Verificar todas las formas posibles de verificar admin
$isAdminLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
$hasAdminRole = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$hasAdminEmail = isset($_SESSION['admin_email']) && $_SESSION['admin_email'] === 'admin@mitienda.com';

echo "<p><strong>Verificaciones:</strong></p>";
echo "<ul>";
echo "<li>\$_SESSION['admin_logged_in'] = " . ($isAdminLoggedIn ? 'TRUE ✅' : 'FALSE ❌') . "</li>";
echo "<li>\$_SESSION['role'] = " . ($hasAdminRole ? 'admin ✅' : ($_SESSION['role'] ?? 'NO_SET ❌')) . "</li>";
echo "<li>\$_SESSION['admin_email'] = " . ($hasAdminEmail ? 'admin@mitienda.com ✅' : ($_SESSION['admin_email'] ?? 'NO_SET ❌')) . "</li>";
echo "</ul>";

$overallStatus = $isAdminLoggedIn && $hasAdminRole && $hasAdminEmail;
echo "<p style='font-weight:bold;font-size:1.2rem;'>Estado General: " . ($overallStatus ? 'ADMIN AUTENTICADO ✅' : 'NO AUTENTICADO ❌') . "</p>";

echo "</div>";

echo "<div class='debug-box debug-warning'>";
echo "<h3>🍪 INFORMACIÓN DE COOKIES:</h3>";

if (empty($_COOKIE)) {
    echo "<p class='yellow'>❌ No hay cookies establecidas</p>";
} else {
    echo "<table>";
    echo "<thead><tr><th>Nombre Cookie</th><th>Valor</th></tr></thead>";
    echo "<tbody>";
    
    foreach $_COOKIE as $name => $value) {
        echo "<tr>";
        echo "<td>{$name}</td>";
        echo "<td>" . (strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value) . "</td>";
        echo "</tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
    
    // Verificar cookie de sesión específica
    $sessionName = ini_get('session.name');
    $hasSessionCookie = isset($_COOKIE[$sessionName]);
    echo "<p><strong>Cookie de Sesión:</strong> " . ($hasSessionCookie ? 'PRESENTE ✅' : 'AUSENTE ❌') . "</p>";
}

echo "</div>";
?>

