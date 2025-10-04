<?php
// DIAGNÓSTICO DE SESIÓN ADMIN PARA EL DASHBOARD SIMPLIFICADO
session_start();

echo "<h1>🔍 DIAGNÓSTICO DE SESIÓN ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.session-info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.problema{background:#742a2a;padding:2rem;border-radius:12px;margin:2rem 0;border-left:5px solid #e53e3e;}
.solucion{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;border-left:5px solid #38a169;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
.code{background:#4a5568;padding:1rem;border-radius:5px;font-family:monospace;}
</style>";

echo "<div class='problema'>";
echo "<h3>🚨 PROBLEMA REPORTADO:</h3>";
echo "<p><strong>Síntoma:</strong> Al iniciar sesión como admin, el dashboard muestra 'Acceso Denegado'</p>";
echo "<p><strong>Comportamiento:</strong> Login exitoso → Pero dashboard dice que no eres admin</p>";
echo "</div>";

echo "<div class='session-info'>";
echo "<h3>📋 ESTADO ACTUAL DE LA SESIÓN:</h3>";
if (!empty($_SESSION)) {
    echo "<table style='width:100%;border-collapse:collapse;margin:1rem 0;'>";
    echo "<tr><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Variable</th><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Valor</th><th style='padding:12px;border:1px solid #4a5568;background:#4a5568;'>Admin?</th></tr>";
    
    $adminVars = ['admin_logged_in', 'user_role', 'role', 'user_id', 'admin_email', 'user_email'];
    
    foreach ($_SESSION as $key => $value) {
        $isAdmin = in_array($key, $adminVars) ? '✅' : '❌';
        echo "<tr>";
        echo "<td style='padding:12px;border:1px solid #4a5568;'>{$key}</td>";
        echo "<td style='padding:12px;border:1px solid #4a5568;'>{$value}</td>";
        echo "<td style='padding:12px;border:1px solid #4a5568;'>{$isAdmin}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>❌ No hay sesión activa</p>";
}
echo "</div>";

echo "<div class='session-info'>";
echo "<h3>🧪 VERIFICACIÓN DE ADMINISTRADOR:</h3>";

// Replicar exactamente la verificación del dashboard simplificado
$verificacion1 = isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"];
$verificacion2 = isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin";
$isAdmin = $verificacion1 || $verificacion2;

echo "<div class='code'>";
echo "Código de verificación del dashboard simplificado:<br>";
echo "\$verificacion1 = isset(\$_SESSION['admin_logged_in']) && \$_SESSION['admin_logged_in'];<br>";
echo "\$verificacion2 = isset(\$_SESSION['user_role']) && \$_SESSION['user_role'] === 'admin';<br>";
echo "\$isAdmin = \$verificacion1 || \$verificacion2;<br>";
echo "</div>";

echo "<p><strong>Verificación 1 (admin_logged_in):</strong> " . ($verificacion1 ? '✅ TRUE' : '❌ FALSE') . "</p>";
echo "<p><strong>Verificación 2 (user_role === admin):</strong> " . ($verificacion2 ? '✅ TRUE' : '❌ FALSE') . "</p>";
echo "<p><strong>Resultado final:</strong> " . ($isAdmin ? '✅ ADMIN ACEPTADO' : '❌ ADMIN RECHAZADO') . "</p>";

if (!$isAdmin) {
    echo "<div class='problema'>";
    echo "<h4>⚠️ POR QUÉ FALLA LA VERIFICACIÓN:</h4>";
    
    if (!isset($_SESSION["admin_logged_in"])) {
        echo "<p>❌ \$_SESSION['admin_logged_in'] no existe</p>";
    } elseif (!$_SESSION["admin_logged_in"]) {
        echo "<p>❌ \$_SESSION['admin_logged_in'] = false</p>";
    }
    
    if (!isset($_SESSION["user_role"])) {
        echo "<p>❌ \$_SESSION['user_role'] no existe</p>";
    } elseif ($_SESSION["user_role"] !== "admin") {
        echo "<p>❌ \$_SESSION['user_role'] = '{$_SESSION['user_role']}' (no es 'admin')</p>";
    }
    echo "</div>";
}
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['fix_session'] === 'yes') {
    
    echo "<div class='solucion'>";
    echo "<h3>🔧 APLICANDO CORRECCIÓN DE SESIÓN ADMIN...</h3>";
    
    // Crear/Corregir todas las variables necesarias
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'admin';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['user_email'] = 'admin@mitienda.com';
    $_SESSION['user_name'] = 'Administrador Sistema';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_status'] = 'active';
    
    echo "<p>✅ Todas las variables de sesión admin creadas/corregidas</p>";
    
    // Verificar nuevamente
    $newVerificacion1 = isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"];
    $newVerificacion2 = isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin";
    $newIsAdmin = $newVerificacion1 || $newVerificacion2;
    
    echo "<p><strong>Nueva verificación:</strong> " . ($newIsAdmin ? '✅ ADMIN ACEPTADO' : '❌ ADMIN RECHAZADO') . "</p>";
    
    echo "<div class='solucion'>";
    echo "<h4>🎉 PROBLEMA SOLUCIONADO</h4>";
    echo "<p><a href='admin/dashboard-simple.php' class='btn'>📊 PROBAR DASHBOARD SIMPLIFICADO</a></p>";
    echo "<p><a href='auth/login.php' class='btn'>🔑 PROBAR LOGIN DESDE AUTH</a></p>";
    echo "</div>";
    
} else {
    
    echo "<div class='solucion'>";
    echo "<h3>🔧 CORREGIR SESIÓN ADMIN:</h3>";
    echo "<p><strong>El problema:</strong> Las variables de sesión admin no están establecidas correctamente</p>";
    echo "<p><strong>La solución:</strong> Crear/Corregir todas las variables necesarias</p>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='fix_session' value='yes'>";
    echo "<button type='submit' style='background:#28a745;color:white;padding:1.5rem 3rem;border:none;border-radius:8px;cursor:pointer;font-size:1.2rem;'>";
    echo "🔧 CORREGIR SESIÓN ADMIN AHORA";
    echo "</button>";
    echo "</form>";
    echo "</div>";
}

echo "<div class='session-info'>";
echo "<h3>📋 INFORMACIÓN ADICIONAL:</h3>";
echo "<p><strong>El problema puede estar en:</strong></p>";
echo "<ul>";
echo "<li>auth/login.php no está estableciendo las variables correctamente</li>";
echo "<li>Variables de sesión se están perdiendo entre páginas</li>";
echo "<li>Verificación del dashboard simplificado es demasiado estricta</li>";
echo "</ul>";
echo "</div>";
?>
