<?php
echo "<h1>🔍 DEBUGGING DE REDIRECCIÓN DESPUÉS DEL LOGIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-info{border-color:#007bff;background:#e7f3ff;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-error{border-color:#dc3545;background:#ffebee;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;display:inline-block;}
</style>";

echo "<div class='status-box status-info'>";
echo "<h3>🎯 PROBLEMA REPORTADO:</h3>";
echo "<p><strong>❌ Error:</strong> The requested URL was not found on this server (404)</p>";
echo "<p><strong>🔍 Causa posible:</strong> El login redirige a una URL inexistente</p>";
echo "</div>";

echo "<div class='status-box status-warning'>";
echo "<h3>🔧 DIAGNÓSTICO DE LOGIN:</h3>";

// Verificar URLs de login disponibles
$loginUrls = [
    'admin/login.php' => 'Login de Administrador',
    'auth/login.php' => 'Login de Usuarios',
    'employee/login.php' => 'Login de Empleado'
];

echo "<p><strong>URLs de Login Disponibles:</strong></p>";
echo "<ul>";
foreach ($loginUrls as $url => $description) {
    $exists = file_exists($url);
    $color = $exists ? '#28a745' : '#dc3545';
    echo "<li style='color:{$color};'><strong>{$url}:</strong> {$description} " . ($exists ? "✅ Existe" : "❌ No existe") . "</li>";
}
echo "</ul>";

// Verificar dónde están las redirecciones después del login
echo "<h4>🔍 ANÁLISIS DE REDIRECCIONES POST-LOGIN:</h4>";

$files = [
    'admin/login.php',
    'auth/login.php', 
    'employee/login.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<details><summary><strong>{$file}</strong></summary>";
        $content = file_get_contents($file);
        
        // Buscar redirecciones (header Location)
        if (preg_match_all("/header.*Location.*\(['\"]([^'\"]+)['\"].*\)/i", $content, $matches)) {
            echo "<p><strong>Redirecciones encontradas:</strong></p>";
            echo "<ul>";
            foreach ($matches[1] as $redirect) {
                $fileExists = file_exists($redirect);
                $color = $fileExists ? '#28a745' : '#dc3545';
                echo "<li style='color:{$color};'><strong>{$redirect}</strong> " . ($fileExists ? "✅ Existe" : "❌ No existe") . "</li>";
            }
            echo "</ul>";
        }
        
        // Buscar redirecciones relativas
        if (preg_match_all("/['\"]dashboard\.php['\"]/", $content)) {
            echo "<p><strong>Redirige a dashboard.php:</strong> ✅ Sí</p>";
            
            // Verificar si dashboard.php existe en el directorio correcto
            $dir = dirname($file);
            $dashboardPath = $dir . '/dashboard.php';
            $dashboardExists = file_exists($dashboardPath);
            $color = $dashboardExists ? '#28a745' : '#dc3545';
            echo "<p style='color:{$color};'>Dashboard esperado: <strong>{$dashboardPath}</strong> " . ($dashboardExists ? "✅ Existe" : "❌ No existe") . "</p>";
        }
        
        echo "</details>";
    }
}

echo "</div>";

echo "<div class='status-box status-info'>";
echo "<h3>🔍 TESTING DE LOGIN:</h3>";
echo "<p>Haz click en uno de estos enlaces para probar el login:</p>";
echo "<a href='admin/login.php' class='btn'>🛡️ Login Admin</a>";
echo "<a href='auth/login.php' class='btn'>👤 Login Usuario</a>";
echo "<a href='employee/login.php' class='btn'>💼 Login Empleado</a>";
echo "</div>";

echo "<div class='status-box status-success'>";
echo "<h3>✅ SOLUCIONES PREPARADAS:</h3>";
echo "<p>Si alguna URL de redirección no existe, se crearán automáticamente.</p>";
echo "<a href='create-missing-files.php' class='btn'>🔧 Crear Archivos Faltantes</a>";
echo "</div>";
?>
