<?php
echo "<h1>🔍 COMPARACIÓN DE SISTEMAS DE LOGIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.comparison-table{width:100%;border-collapse:collapse;margin:1rem 0;}
.comparison-table th,.comparison-table td{padding:12px;border:1px solid #ddd;text-align:left;}
.comparison-table th{background:#f8f9fa;font-weight:bold;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-error{border-color:#dc3545;background:#ffebee;}
.status-info{border-color:#007bff;background:#e7f3ff;}
.green{color:#28a745;font-weight:bold;}
.red{color:#dc3545;font-weight:bold;}
</style>";

echo "<div class='status-box status-info'>";
echo "<h3>📊 COMPARACIÓN DE ARCHIVOS DE LOGIN:</h3>";

$loginFiles = [
    'admin/login.php' => ['Admin', 'admin@mitienda.com', '123456'],
    'auth/login.php' => ['Usuario', 'email@email.com', 'password'],
    'employee/login.php' => ['Empleado', 'empleado@email.com', 'password']
];

echo "<table class='comparison-table'>";
echo "<thead>";
echo "<tr><th>Sistema</th><th>Tipo</th><th>Credenciales</th><th>Estado</th><th>Redirección</th></tr>";
echo "</thead>";
echo "<tbody>";

foreach ($loginFiles as $file => $info) {
    $exists = file_exists($file);
    $color = $exists ? 'green' : 'red';
    $status = $exists ? 'EXISTE' : 'NO EXISTE';
    
    echo "<tr>";
    echo "<td>{$file}</td>";
    echo "<td>{$info[0]}</td>";
    echo "<td>{$info[1]} / {$info[2]}</td>";
    echo "<td class='{$color}'>{$status}</td>";
    
    if ($exists) {
        $content = file_get_contents($file);
        
        // Buscar redirección
        preg_match("/header.*Location.*\([\'\"]([^\'\"]+)[\'\"]/i", $content, $matches);
        $redirect = isset($matches[1]) ? $matches[1] : 'No encontrada';
        
        echo "<td>{$redirect}</td>";
    } else {
        echo "<td>-</td>";
    }
    
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";
echo "</div>";

echo "<div class='status-box status-info'>";
echo "<h3>🔍 ANÁLISIS DE DIFERENCIAS:</h3>";

// Analizar el login de admin específicamente
if (file_exists('admin/login.php')) {
    $adminContent = file_get_contents('admin/login.php');
    
    echo "<h4>📝 LOGIN DE ADMINISTRADOR:</h4>";
    
    // Buscar problema con SITE_URL
    if (strpos($adminContent, 'SITE_URL') !== false) {
        echo "<p class='green'>✅ Usa SITE_URL para redirección</p>";
    } else {
        echo "<p class='red'>❌ No usa SITE_URL</p>";
    }
    
    // Verificar si está definido SITE_URL
    echo "<p><strong>Valor actual de SITE_URL:</strong> ";
    if (defined('SITE_URL')) {
        echo SITE_URL . "</p>";
    } else {
        echo "<span class='red'>NO DEFINIDO</span></p>";
        echo "<p class='red'>⚠️ Esto podría estar causando el problema de redirección</p>";
    }
    
    // Verificar verificación de sesión
    if (strpos($adminContent, '$_SESSION[\'admin_logged_in\']') !== false) {
        echo "<p class='green'>✅ Verifica admin_logged_in</p>";
    }
    
    if (strpos($adminContent, 'session_start()') !== false) {
        echo "<p class='green'>✅ Llama session_start()</p>";
    }
    
    echo "<h4>🧪 PROBLEMA POTENCIAL:</h4>";
    echo "<p>Si SITE_URL no está definido, la redirección falla y causa el error.</p>";
    
} else {
    echo "<p class='red'>❌ admin/login.php no existe</p>";
}

echo "</div>";

echo "<div class='status-box status-success'>");
echo "<h3>🔧 SOLUCIÓN PROPUESTA:</h3>";
echo "<p>Si SITE_URL no está definido en el contexto del login, necesitamos:</p>";
echo "<ol>";
echo "<li>Definir SITE_URL explícitamente</li>";
echo "<li>O usar una URL absoluta fija</li>";
echo "<li>O usar una ruta relativa que funcione</li>";
echo "</ol>";
echo "<a href='fix-site-url.php' class='btn'>🔧 Corregir SITE_URL</a>";
echo "</div>';
?>

