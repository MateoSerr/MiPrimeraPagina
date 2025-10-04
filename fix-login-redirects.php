<?php
echo "<h1>🔧 CORRIGIENDO REDIRECCIONES DE LOGIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-error{border-color:#dc3545;background:#ffebee;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;}
</style>";

echo "<div class='status-box status-warning'>";
echo "<h3>🔍 VERIFICANDO ARCHIVOS DE REDIRECCIÓN:</h3>";

$files_to_check = [
    'admin/dashboard.php' => 'Dashboard Administrador',
    'admin/products.php' => 'Productos Admin',
    'admin/users.php' => 'Usuarios Admin',
    'admin/orders.php' => 'Pedidos Admin',
    'admin/payments.php' => 'Pagos Admin',
    'admin/payments-oxxo.php' => 'Pagos OXXO Admin',
    'admin/reports.php' => 'Reportes Admin',
    'admin/settings.php' => 'Configuración Admin',
    'employee/dashboard.php' => 'Dashboard Empleado',
    'employee/customers.php' => 'Clientes Empleado',
    'employee/reports.php' => 'Reportes Empleado',
    'dashboard.php' => 'Dashboard Genérico (Root)',
    '403.php' => 'Página de Error 403',
    '404.php' => 'Página de Error 404'
];

echo "<table>";
echo "<thead><tr><th>Archivo</th><th>Descripción</th><th>Estado</th><th>Acción</th></tr></thead>";
echo "<tbody>";

$missing_files = [];

foreach ($files_to_check as $file => $description) {
    $exists = file_exists($file);
    $status = $exists ? '✅ Existe' : '❌ No existe';
    $color = $exists ? '#28a745' : '#dc3545';
    
    echo "<tr>";
    echo "<td>{$file}</td>";
    echo "<td>{$description}</td>";
    echo "<td style='color:{$color};font-weight:bold;'>{$status}</td>";
    
    if (!$exists) {
        $missing_files[] = $file;
        echo "<td><a href='create-missing-" . basename($file, '.php') . ".php' style='color:#dc3545;'>Crear</a></td>";
    } else {
        echo "<td>✅ OK</td>";
    }
    
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";

if (empty($missing_files)) {
    echo "<div class='status-box status-success'>";
    echo "<h3>✅ TODOS LOS ARCHIVOS ESTÁN PRESENTES</h3>";
    echo "<p>No faltan archivos de redirección importantes.</p>";
    echo "<p><strong>¿El problema podría ser otro?</strong></p>";
    echo "<a href='debug-login-redirect.php' class='btn'>🔍 Diagnosticar Más</a>";
    echo "</div>";
} else {
    echo "<div class='status-box status-error'>";
    echo "<h3>❌ ARCHIVOS FALTANTES ENCONTRADOS</h3>";
    echo "<p>Los siguientes archivos están causando error 404:</p>";
    echo "<ul>";
    foreach ($missing_files as $file) {
        echo "<li><strong>{$file}</strong></li>";
    }
    echo "</ul>";
    echo "</div>";
}

echo "</div>";

// Verificar redirecciones específicas en login.php
echo "<div class='status-box status-warning'>";
echo "<h3>📍 ANÁLISIS DE REDIRECCIONES EN LOGIN:</h3>";

$login_files = ['admin/login.php', 'auth/login.php', 'employee/login.php'];

foreach ($login_files as $login_file) {
    if (file_exists($login_file)) {
        echo "<h4><strong>{$login_file}</strong></h4>";
        
        $content = file_get_contents($login_file);
        
        // Buscar todas las redirecciones
        preg_match_all("/header\s*\(\s*[\'\"](Location|Refresh)[\'\"]\s*,\s*[\'\"]([^\'\"]+)[\'\"]\s*\)/i", $content, $matches);
        
        if (!empty($matches[2])) {
            echo "<ul>";
            foreach ($matches[2] as $redirect) {
                $redirectExists = file_exists($redirect);
                $color = $redirectExists ? '#28a745' : '#dc3545';
                echo "<li style='color:{$color};'><strong>Redirige a:</strong> {$redirect} " . ($redirectExists ? "✅ Existe" : "❌ No existe") . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>No se encontraron redirecciones claras en este archivo.</p>";
        }
        
        // Buscar redirecciones relativas que podrían estar mal formadas
        if (strpos($content, 'dashboard.php') !== false) {
            echo "<p><strong>⚠️ Atención:</strong> Encontrado redirección a 'dashboard.php' (sin ruta completa)</p>";
        }
        
        echo "<hr>";
    }
}

echo "</div>";
?>

