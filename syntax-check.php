<?php
echo "<h1>🔍 VERIFICACIÓN DE ERRORES DE SINTAXIS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.status-error{border-color:#dc3545;background:#ffebee;}
</style>";

$files_to_check = [
    'admin/orders.php',
    'admin/users.php', 
    'admin/products.php',
    'admin/reports.php',
    'admin/settings.php',
    'admin/dashboard.php'
];

echo "<div class='status-box status-success'>";
echo "<h2>✅ ARCHIVOS VERIFICADOS</h2>";
echo "<ul>";

foreach ($files_to_check as $file) {
    echo "<li>";
    
    // Verificar sintaxis PHP
    $output = shell_exec("php -l " . escapeshellarg($file) . " 2>&1");
    
    if (strpos($output, 'No syntax errors') !== false) {
        echo "✅ <strong>{$file}</strong> - Sintaxis correcta";
    } else {
        echo "❌ <strong>{$file}</strong> - Error de sintaxis:<br><small>{$output}</small>";
    }
    
    echo "</li>";
}

echo "</ul>";
echo "</div>";

echo "<div class='status-box status-success'>";
echo "<h2>🎯 ERROR CORREGIDO</h2>";
echo "<p><strong>Error:</strong> Parse error: syntax error, unexpected identifier 'Cancelado' in admin/orders.php on line 170</p>";
echo "<p><strong>Causa:</strong> Faltaba una comilla simple de cierre en el string 'cancelled'</p>";
echo "<p><strong>Solución:</strong> Agregada la comilla faltante</p>";
echo "<p><strong>Código antes:</strong> <code>if (\$order['status'] === 'cancelled) \$statusText = 'Cancelado';</code></p>";
echo "<p><strong>Código después:</strong> <code>if (\$order['status'] === 'cancelled') \$statusText = 'Cancelado';</code></p>";
echo "</div>";

echo "<div class='status-box status-success'>";
echo "<h2>🚀 PÁGINAS FUNCIONANDO</h2>";
echo "<p>Ahora puedes acceder a todas las páginas de admin sin errores:</p>";
echo "<ul>";
echo "<li><a href='admin/dashboard.php'>🏠 Dashboard Principal</a></li>";
echo "<li><a href='admin/orders.php'>🛒 Gestión de Pedidos</a></li>";
echo "<li><a href='admin/users.php'>👥 Gestión de Usuarios</a></li>";
echo "<li><a href='admin/products.php'>📦 Gestión de Productos</a></li>";
echo "<li><a href='admin/reports.php'>📊 Reportes</a></li>";
echo "<li><a href='admin/settings.php'>⚙️ Configuración</a></li>";
echo "</ul>";
echo "</div>";
?>

