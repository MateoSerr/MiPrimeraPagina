<?php
// DIAGNÓSTICO COMPLETO DE CONFIGURACIÓN DE SESIONES
echo "<h1>🔍 DIAGNÓSTICO DE CONFIGURACIÓN DE SESIONES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.warning{background:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.success{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
.code{background:#4a5568;padding:1rem;border-radius:5px;font-family:monospace;overflow-x:auto;}
</style>";

echo "<div class='warning'>";
echo "<h3>🚨 PROBLEMA CONFIRMADO:</h3>";
echo "<p><strong>Array \$_SESSION completamente vacío después del登录 exitoso</strong></p>";
echo "<p>Esto indica un problema con la configuración de PHP sessions</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📊 ESTADO ACTUAL DE SESIONES:</h3>";

echo "<div class='code'>";
echo "<strong>session_status():</strong> ";
switch (session_status()) {
    case PHP_SESSION_DISABLED:
        echo "<span style='color:#dc3545;'>DISABLED</span> ⚠️ Sesiones deshabilitadas";
        break;
    case PHP_SESSION_NONE:
        echo "<span style='color:#ffc107;'>NONE</span> ⚠️ Sesión no iniciada";
        break;
    case PHP_SESSION_ACTIVE:
        echo "<span style='color:#28a745;'>ACTIVE</span> ✅ Sesión activa";
        break;
    default:
        echo "<span style='color:#dc3545;'>DESCONOCIDO</span>";
}
echo "</div>";

echo "<div class='code'>";
echo "<strong>session_id():</strong> " . (session_id() ?: 'NINGUNO');
echo "</div>";

echo "<div class='code'>";
echo "<strong>session_name():</strong> " . session_name();
echo "</div>";

echo "<div class='code'>";
echo "<strong>Contenido actual de \$_SESSION:</strong> ";
if (empty($_SESSION)) {
    echo "<span style='color:#dc3545;'>COMPLETAMENTE VACÍO</span>";
} else {
    echo "<br>";
    print_r($_SESSION);
}
echo "</div>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>⚙️ CONFIGURACIÓN DE SESIONES PHP:</h3>";

$sessionConfigs = [
    'session.save_handler' => 'files',
    'session.save_path' => '',
    'session.use_cookies' => '1',
    'session.use_only_cookies' => '1',
    'session.cookie_lifetime' => '0',
    'session.cookie_path' => '/',
    'session.cookie_domain' => '',
    'session.cookie_secure' => '0',
    'session.cookie_httponly' => '1',
    'session.name' => 'PHPSESSID',
    'session.auto_start' => '0',
    'session.gc_maxlifetime' => '1440',
    'session.gc_probability' => '1',
    'session.gc_divisor' => '1000'
];

echo "<table style='width:100%;border-collapse:collapse;margin:1rem 0;'>";
echo "<tr><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Directiva</th><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Valor Predeterminado</th><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Valor Actual</th><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Estado</th></tr>";

foreach ($sessionConfigs as $directiva => $valorEsperado) {
    $valorActual = ini_get($directiva);
    $estado = ($valorActual == $valorEsperado) ? '✅ OK' : '⚠️ DIFERENTE';
    $colorEstado = ($valorActual == $valorEsperado) ? '#28a745' : '#856404';
    
    echo "<tr>";
    echo "<td style='padding:12px;border:1px solid #4a5568;'>{$directiva}</td>";
    echo "<td style='padding:12px;border:1px solid #4a5568;'>{$valorEsperado}</td>";
    echo "<td style='padding:12px;border:1px solid #4a5568;'>{$valorActual}</td>";
    echo "<td style='padding:12px;border:1px solid #4a5568;color:{$colorEstado};'>{$estado}</td>";
    echo "</tr>";
}
echo "</table>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fix_session_config'])) {
    
    echo "<div class='success'>";
    echo "<h3>🔧 APLICANDO CORRECCIONES DE SESIÓN...</h3>";
    
    // Forzar configuración correcta de sesiones
    ini_set('session.use_cookies', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_lifetime', '0');
    ini_set('session.cookie_path', '/');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_maxlifetime', '1440');
    
    // Destruir sesión actual y crear una nueva
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    
    // Iniciar nueva sesión con configuración limpia
    session_start();
    
    // Forzar parámetros de cookie
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true
    ]);
    
    echo "<p>✅ Configuración de sesiones corregida</p>";
    echo "<p>✅ Sesión destruida y recreada</p>";
    
    // Verificar nueva sesión
    echo "<div class='code'>";
    echo "<strong>Nueva session_status():</strong> ";
    switch (session_status()) {
        case PHP_SESSION_ACTIVE:
            echo "<span style='color:#28a745;'>ACTIVE</span> ✅";
            break;
        default:
            echo "<span style='color:#dc3545;'>INACTIVE</span> ❌";
    }
    echo "<br>";
    echo "<strong>Nueva session_id():</strong> " . session_id();
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h4>🎯 PRÓXIMO PASO:</h4>";
    echo "<p>Ahora prueba el login nuevamente:</p>";
    echo "<a href='auth/login.php' class='btn'>🔑 PROBAR LOGIN</a>";
    echo "</div>";
    
} else {
    
    echo "<div class='warning'>";
    echo "<h3>🔧 CORRECCIÓN DE CONFIGURACIÓN DE SESIONES:</h3>";
    echo "<p><strong>El problema:</strong> Configuración de sesiones PHP puede estar alterada</p>";
    echo "<p><strong>La solución:</strong> Restablecer configuración y crear nueva sesión limpia</p>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='fix_session_config' value='1'>";
    echo "<button type='submit' style='background:#28a745;color:white;padding:1.5rem 3rem;border:none;border-radius:8px;cursor:pointer;font-size:1.2rem;'>";
    echo "🔧 CORREGIR CONFIGURACIÓN DE SESIONES";
    echo "</button>";
    echo "</form>";
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>📋 POSIBLES CAUSAS DEL PROBLEMA:</h3>";
echo "<ul>";
echo "<li><strong>Sesiones deshabilitadas:</strong> ini_set('session.save_handler', '')</li>";
echo "<li><strong>Problema de cookies:</strong> Navegador bloquea cookies o JavaScript</li>";
echo "<li><strong>XAMPP mal configurado:</strong> php.ini con configuración errónea</li>";
echo "<li><strong>Sesiones multiplus:</strong> Conflicto entre múltiples session_start()</li>";
echo "</ul>";
echo "</div>";
?>

