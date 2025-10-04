<?php
// BUSCAR CONFLICTOS EN SISTEMAS DE AUTENTICACIÓN
echo "<h1>🔍 BUSCANDO CONFLICTOS DE AUTENTICACIÓN</h1>";
echo "<style>
body{font:Arial;padding:2rem;background:#1a202c;color:white;}
.file{background:#2d3748;padding:1rem;margin:0.5rem 0;border-radius:8px;border-left:4px solid #3182ce;}
.conflict{background:#742a2a;border-left-color:#e53e3e;}
.clean{background:#276749;border-left-color:#38a169;}
.code{background:#4a5568;padding:1rem;border-radius:5px;font-family:monospace;margin:0.5rem 0;}
</style>";

echo "<div style='background:#744210;padding:2rem;border-radius:12px;margin:2rem 0;border-left:5px solid #ffc107;'>";
echo "<h3>⚠️ DIAGNÓSTICO DE CONFLICTO:</h3>";
echo "<p>Archivos admin que pueden estar causando el 'doble login' y error 403:</p>";
echo "</div>";

$adminFiles = glob('admin/*.php');
$conflictCount = 0;
$cleanCount = 0;

foreach ($adminFiles as $file) {
    $content = file_get_contents($file);
    $conflicts = [];
    
    // Buscar diferentes sistemas de autenticación en el mismo archivo
    $hasUserManager = strpos($content, 'UserManager::') !== false;
    $hasAdminSession = strpos($content, "admin_logged_in") !== false;
    $hasUserSession = strpos($content, "user_id") !== false;
    $hasRoleCheck = strpos($content, "role") !== false || strpos($content, "user_role") !== false;
    
    if ($hasUserManager && $hasAdminSession) {
        $conflicts[] = "UsuarioAdmin HÍBRIDO";
        $conflictCount++;
    }
    
    if ($hasAdminSession && !strpos($content, 'checkAuthentication')) {
        $conflicts[] = "Solo admin_logged_in";
    }
    
    if ($hasUserManager && !$hasAdminSession) {
        $conflicts[] = "Solo UserManager";
    }
    
    // Clasificar archivo
    $isClean = empty($conflicts);
    if ($isClean) $cleanCount++;
    
    $class = $isClean ? 'clean' : 'conflict';
    
    echo "<div class='file {$class}'>";
    echo "<h4>{$file}</h4>";
    
    if (!empty($conflicts)) {
        echo "<p style='color:#e53e3e;'><strong>⚠️ CONFLICTOS DETECTADOS:</strong></p>";
        foreach ($conflicts as $conflict) {
            echo "<span style='background:#e53e3e;padding:0.3rem;margin:0.2rem;border-radius:3px;font-size:0.9rem;'>{$conflict}</span>";
        }
        
        // Mostrar líneas específicas problemáticas
        $lines = explode("\n", $content);
        $lineNumber = 0;
        foreach ($lines as $line) {
            $lineNumber++;
            if (strpos($line, 'admin_logged_in') !== false || 
                strpos($line, 'UserManager::') !== false ||
                strpos($line, 'user_role') !== false ||
                strpos($line, 'checkAuthentication') !== false) {
                echo "<div class='code'>Línea {$lineNumber}: " . htmlspecialchars(trim($line)) . "</div>";
            }
        }
    } else {
        echo "<p style='color:#38a169;'>✅ Sistema limpio y consistente</p>";
    }
    
    echo "</div>";
}

echo "<div style='background:#4a5568;padding:2rem;border-radius:12px;margin:2rem 0;'>";
echo "<h3>📊 RESUMEN DE CONFLICTOS:</h3>";
echo "<p><strong>Archivos con conflictos:</strong> {$conflictCount}</p>";
echo "<p><strong>Archivos limpios:</strong> {$cleanCount}</p>";
echo "<p><strong>Total archivos analizados:</strong> " . ($conflictCount + $cleanCount) . "</p>";
echo "</div>";

echo "<div style='background:#276749;padding:2rem;border-radius:12px;margin:2rem 0;'>";
echo "<h3>🔧 SOLUCIÓN RECOMENDADA:</h3>";
echo "<p><strong>1. Ejecutar reseteo completo:</strong></p>";
echo "<a href='complete-session-reset.php' style='background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0;display:inline-block;'>🔄 Reseteo Completo</a>";
echo "<p><strong>2. Probar autenticación limpia:</strong></p>";
echo "<a href='admin-bypass-403.php' style='background:#3182ce;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0;display:inline-block;'>🚀 Bypass Admin</a>";
echo "</div>";
?>

