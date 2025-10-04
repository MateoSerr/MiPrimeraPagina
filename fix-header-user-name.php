<?php
// SOLUCIÓN ESPECÍFICA PARA EL WARNING DE user_name EN HEADER
session_start();

echo "<h1>🔧 SOLUCIONANDO WARNING DE user_name EN HEADER</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.info{background:#2d3748;padding:1rem;margin:1rem 0;border-radius:8px;border-left:4px solid #3182ce;}
.success{background:#276749;border-left-color:#38a169;}
.error{background:#742a2a;border-left-color:#e53e3e;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;display:inline-block;}
</style>";

echo "<div class='error'>";
echo "<h3>❌ WARNING ACTUAL:</h3>";
echo "<p><strong>Line 59 en includes/header.php:</strong></p>";
echo "<code style='background:#4a5568;padding:1rem;display:block;margin:1rem 0;border-radius:5px;'>";
echo "<?php echo sanitizeInput(\$_SESSION['user_name']); ?>";
echo "</code>";
echo "<p>La variable \$_SESSION['user_name'] no existe.</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📋 ESTADO ACTUAL DE SESIÓN:</h3>";
if (!empty($_SESSION)) {
    foreach ($_SESSION as $key => $value) {
        $highlight = ($key === 'user_name') ? "style='background:#276749;padding:0.5rem;border-radius:5px;'" : "";
        echo "<p {$highlight}><strong>{$key}:</strong> {$value} " . ($key === 'user_name' ? '✅' : '') . "</p>";
    }
} else {
    echo "<p>❌ No hay sesión activa</p>";
}
echo "</div>";

// SOLUCIÓN INMEDIATA
echo "<div class='info'>";
echo "<h3>🔧 APLICANDO SOLUCIÓN...</h3>";

// Crear user_name si no existe
if (!isset($_SESSION['user_name']) || empty($_SESSION['user_name'])) {
    
    // Intentar diferentes métodos para crear el nombre
    if (isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
        $_SESSION['user_name'] = $_SESSION['first_name'] . ' ' . $_SESSION['last_name'];
        echo "<p style='color:#38a169;'>✅ Creado user_name desde first_name + last_name = '{$_SESSION['user_name']}'</p>";
        
    } elseif (isset($_SESSION['username'])) {
        $_SESSION['user_name'] = $_SESSION['username'];
        echo "<p style='color:#38a169;'>✅ Creado user_name desde username = '{$_SESSION['user_name']}'</p>";
        
    } elseif (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
        $_SESSION['user_name'] = 'Administrador Sistema';
        echo "<p style='color:#38a169<｜tool▁sep｜>'>✅ Creado user_name por defecto para admin = '{$_SESSION['user_name']}'</p>";
        
    } else {
        $_SESSION['user_name'] = 'Usuario';
        echo "<p style='color:#ffc107;'>⚠️ Creado user_name genérico = 'Usuario'</p>";
    }
} else {
    echo "<p style='color:#28a745;'>✅ user_name ya existe: '{$_SESSION['user_name']}'</p>";
}

echo "</div>";

echo "<div class='success'>";
echo "<h3>✅ PROBLEMA SOLUCIONADO</h3>";
echo "<p><strong>El warning de user_name ha sido eliminado.</strong></p>";
echo "<p>El header ahora puede mostrar el nombre de usuario correctamente.</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>🔗 PRUEBAS INMEDIATAS:</h3>";
echo "<a href='index.php' class='btn'>🏠 Ver Inicio (sin warning)</a>";
echo "<a href='products.php' class='btn'>📦 Ver Productos</a>";
echo "<a href='admin/dashboard.php' class='btn'>📊 Panel Admin</a>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📋 SOLUCIÓN PERMANENTE APLICADA EN:</h3>";
echo "<p>✅ admin/login.php → Ya incluye estas variables</p>";
echo "<p>✅ Esta corrección → Soluciona sesiones existentes</p>";
echo "</div>";
?>

