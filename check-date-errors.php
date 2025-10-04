<?php
echo "<h1>🔍 VERIFICANDO ERRORES DE DATE() EN TODO EL PROYECTO</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:10px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;}
.red{color:#dc3545;font-weight:bold;}
.green{color:#28a745;font-weight:bold;}
</style>";

// Directorios a verificar
$directories = ['admin', 'employee', '.'];

echo "<div class='status-box status-warning'>";
echo "<h3>🔍 BUSCANDO USOS DE date() CON VARIABLES DE BD:</h3>";

$foundIssues = [];
$filesChecked = 0;

foreach ($directories as $dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $filesChecked++;
            $content = file_get_contents($file->getPathname());
            
            // Buscar patrones problemáticos
            if (preg_match_all('/date\s*\(\s*[\'"]([^\'"]*)[\'"],\s*\$\w+\[[\'"]?(created_at|updated_at)[\'"]?\]\)/', $content, $matches, PREG_OFFSET_CAPTURE)) {
                foreach ($matches[0] as $i => $match) {
                    $foundIssues[] = [
                        'file' => $file->getPathname(),
                        'line' => substr_count(substr($content, 0, $match[1]), "\n") + 1,
                        'code' => $match[0],
                        'format' => $matches[1][$i][0],
                        'column' => $matches[2][$i][0]
                    ];
                }
            }
        }
    }
}

echo "<p><strong>Archivos verificados:</strong> {$filesChecked}</p>";

if (empty($foundIssues)) {
    echo "<p class='green'>✅ ¡No se encontraron errores de date() problemáticos!</p>";
    echo "<p>Todos los usos de date() con campos de BD están usando strtotime() correctamente.</p>";
} else {
    echo "<p class='red'>❌ Se encontraron " . count($foundIssues) . " problemas potenciales:</p>";
    
    echo "<table>";
    echo "<thead><tr><th>Archivo</th><th>Línea</th><th>Código Problemático</th><th>Campo</th><th>Formato</th></tr></thead>";
    echo "<tbody>";
    
    foreach ($foundIssues as $issue) {
        echo "<tr>";
        echo "<td>{$issue['file']}</td>";
        echo "<td>{$issue['line']}</td>";
        echo "<td><code>{$issue['code']}</code></td>";
        echo "<td>{$issue['column']}</td>";
        echo "<td>{$issue['format']}</td>";
        echo "</tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
    
    echo "<div class='status-box status-warning'>";
    echo "<h4>🔧 CORRECCIÓN NECESARIA:</h4>";
    echo "<p>Cada línea problemática debe usar <code>strtotime()</code> así:</p>";
    echo "<code>date('formato', strtotime(\$array['created_at']));</code>";
    echo "</div>";
}

echo "</div>";

echo "<div class='status-box status-success'>";
echo "<h3>✅ VERIFICACIÓN DE ADMIN/DASHBOARD.PHP:</h3>";
$adminDashboardContent = file_get_contents('admin/dashboard.php');
if (strpos($adminDashboardContent, "date('d/m/Y H:i', strtotime(") !== false) {
    echo "<p class='green'>✅ admin/dashboard.php usa strtotime() correctamente</p>";
} else {
    echo "<p class='red'>❌ admin/dashboard.php podría tener problemas</p>";
}
echo "</div>";
?>

