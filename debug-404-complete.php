<?php
echo "<h1>🔍 DIAGNÓSTICO COMPLETO DEL ERROR 404</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-info{border-color:#007bff;background:#e7f3ff;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-error{border-color:#dc3545;background:#ffebee;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;display:inline-block;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;}
</style>";

echo "<div class='status-box status-error'>";
echo "<h3>❌ ERROR 404 REPORTADO</h3>";
echo "<p><strong>Problema:</strong> 'The requested URL was not found on this server'</p>";
echo "<p><strong>Necesito saber:</strong> ¿Qué URL específica estás usando?</p>";
echo "</div>";

echo "<div class='status-box status-info'>";
echo "<h3>📍 URLs IMPORTANTES PARA VERIFICAR:</h3>";

$urls_to_test = [
    'http://localhost/TiendaEnLinea-main/admin/login.php' => 'Login Administrador',
    'http://localhost/TiendaEnLinea-main/admin/dashboard.php' => 'Dashboard Admin',
    'http://localhost/TiendaEnLinea-main/admin/products.php' => 'Productos Admin',
    'http://localhost/TiendaEnLinea-main/auth/login.php' => 'Login Usuarios',
    'http://localhost/TiendaEnLinea-main/employee/login.php' => 'Login Empleados',
    'http://localhost/TiendaEnLinea-main/index.php' => 'Página Principal'
];

echo "<table>";
echo "<thead><tr><th>URL</th><th>Descripción</th><th>Acción</th></tr></thead>";
echo "<tbody>";

foreach ($urls_to_test as $url => $description) {
    echo "<tr>";
    echo "<td><code>{$url}</code></td>";
    echo "<td>{$description}</td>";
    echo "<td><a href='{$url}' target='_blank' class='btn'>Probar</a></td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";
echo "</div>";

echo "<div class='status-box status-warning'>";
echo "<h3>🔍 ARCHIVOS EXISTENTES:</h3>";

$directories = ['admin', 'auth', 'employee', ''];
foreach ($directories as $dir) {
    echo "<pre>";
    echo "<strong>" . ($dir ?: 'ROOT') . ":</strong>\n";
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..' && strpos($file, '.php') !== false) {
            echo "  {$file}\n";
        }
    }
    echo "</pre>";
}

echo "</div>";

echo "<div class='status-box status-success'>";
echo "<h3>🔧 SOLUCIÓN RÁPIDA:</h3>";
echo "<p><strong>Si el problema es específico al hacer login:</strong></p>";
echo "<ul>";
echo "<li>Verifica que uses la URL completa: <code>http://localhost/TiendaEnLinea-main/admin/login.php</code></li>";
echo "<li>No uses solo: <code>admin/login.php</code></li>";
echo "<li>Asegúrate de que XAMPP esté corriendo en el puerto 80</li>";
echo "</ul>";
echo "</div>";

echo "<div class='status-box status-info'>";
echo "<h3>📝 REPORTE:</h3>";
echo "<p><strong>Para ayudar mejor, necesito que me digas:</strong></p>";
echo "<ol>";
echo "<li>¿Qué URL EXACTA estás escribiendo en el navegador?</li>";
echo "<li>¿Cuándo aparece el error? (al cargar login, al enviar formulario, etc.)</li>";
echo "<li>¿XAMPP está corriendo correctamente?</li>";
echo "</ol>";
echo "</div>";
?>

