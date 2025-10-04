<?php
session_start();

echo "<h1>🔍 TEST DIRECTO DE LOGIN EMPLEADO</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.btn{background:#667eea;color:white;padding:1rem 2rem;border-radius:8px;cursor:pointer;border:none;text-decoration:none;display:inline-block;margin:1rem;}
.btn:hover{background:#5a6fd8;}
</style>";

if ($_POST['action'] === 'login_employee') {
    echo "<div class='info'>";
    echo "<h3>🔧 CREANDO SESIÓN EMPLEADO...</h3>";
    
    // Limpiar sesión completamente
    $_SESSION = array();
    
    // Crear sesión empleado completa
    $_SESSION['user_id'] = 2;
    $_SESSION['email'] = 'empreado@mitienda.com';
    $_SESSION['role'] = 'employee';
    $_SESSION['user_role'] = 'employee';
    $_SESSION['first_name'] = 'Empleado';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['user_name'] = 'Empleado Sistema';
    $_SESSION['user_email'] = 'empreado@mitienda.com';
    $_SESSION['user_status'] = 'active';
    
    echo "<p>✅ <strong>Sesión empleado creada:</strong></p>";
    echo "<ul>";
    echo "<li>user_id: " . $_SESSION['user_id'] . "</li>";
    echo "<li>role: " . $_SESSION['role'] . "</li>";
    echo "<li>user_role: " . $_SESSION['user_role'] . "</li>";
    echo "<li>email: " . $_SESSION['email'] . "</li>";
    echo "</ul>";
    echo "</div>";
    
    // Verificar si ahora tiene acceso
    echo "<div class='warning'>";
    echo "<h3>🔍 VERIFICANDO ACCESO AL DASHBOARD EMPLEADO:</h3>";
    
    $isEmployee = (
        (isset($_SESSION['role']) && $_SESSION['role'] === 'employee') ||
        (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'employee') ||
        (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 2)
    );
    
    if ($isEmployee) {
        echo "<p style='color:#28a745;'>✅ <strong>ACCESO PERMITIDO</strong> - Debería seguir correctamente</p>";
        
        echo "<div style='background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;'>";
        echo "<h4>🚀 REDIRIGIENDO EN 3 SEGUNDOS...</h4>";
        echo "<p>Si la página se queda en blanco, hay un error en el archivo employee/dashboard-simple.php</p>";
        echo "</div>";
        
        echo "<script>setTimeout(() => window.location.href = 'employee/dashboard-simple.php', 3000);</script>";
    } else {
        echo "<p style='color:#dc3545;'>❌ <strong>ACCESO DENEGADO</strong> - Hay problema con la verificación</p>";
    }
    echo "</div>";
}

echo "<div class='error'>";
echo "<h3>🚨 PROBLEMA REPORTADO:</h3>";
echo "<p>Cuando haces login como empleado, la página se queda en blanco.</p>";
echo "<p><strong>Posibles causas:</strong></p>";
echo "<ol>";
echo "<li>❌ La sesión empleado no se está creando correctamente</li>";
echo "<li>❌ El archivo employee/dashboard-simple.php tiene errores</li>";
echo "<li>❌ Hay un error PHP que causa página en blanco</li>";
echo "<li>❌ El archivo no existe o no es accesible</li>";
echo "</ol>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📊 ESTADO ACTUAL DE LA SESIÓN:</h3>";
echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;'>";
if (empty($_SESSION)) {
    echo "❌ SESIÓN VACÍA";
} else {
    print_r($_SESSION);
}
echo "</pre>";
echo "</div>";

?>
<div style="text-align:center; margin:3rem 0;">
<h3>🧪 PRUEBA DIRECTA:</h3>
<form method="POST" style="background:#4a5568;padding:2rem;border-radius:8px;margin:2rem;">
<input type="hidden" name="action" value="login_employee">
<button type="submit" style="background:#ffc107; color:#856404; padding:1.5rem 3rem; border:none; border-radius:8px; cursor:pointer; font-size:1.2rem;">
👷 SIMULAR LOGIN EMPLEADO
</button>
</form>
<p style="color:#ccc;">Esto creará una sesión empleado completa y te redirigirá</p>
</div>

<div class="warning">
<h3>🔍 VERIFICACIÓN MANUAL:</h3>
<p><strong>Después de hacer clic en "SIMULAR LOGIN EMPLEADO":</strong></p>
<ol>
<li>✅ <strong>Deberías ver:</strong> "Sesión empleado creada" con todos los datos</li>
<li>✅ <strong>Siguiente:</strong> "ACCESO PERMITIDO" en verde</li>
<li>✅ <strong>Finalmente:</strong> Redirección automática al dashboard de empleado</li>
<li>❌ <strong>Si la página se queda en blanco:</strong> Hay un error en employee/dashboard-simple.php</li>
</ol>
</div>

<div class="info">
<h3>🌐 ENLACES DE VERIFICACIÓN:</h3>
<div style="display:flex;gap:1rem;flex-wrap:wrap;">
<a href="employee/dashboard-simple.php" target="_blank" style="color:#ffc107;">🔍 Ver Dashboard Empleado (vacío)</a>
<a href="../auth/login.php" style="color:#667eea;">🔑 Login Principal</a>
<a href="../index.php" style="color:#28a745;">🏠 Página Principal</a>
</div>
</div>

