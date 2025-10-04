<?php
session_start();

echo "<h1>🔍 TEST INMEDIATO DE SESIONES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.session-test{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.success{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
.code{background:#4a5568;padding:1rem;border-radius:5px;font-family:monospace;}
</style>";

echo "<div class='session-test'>";
echo "<h3>🎯 SIMULACIÓN DE LOGIN ADMIN:</h3>";

// Simular el mismo proceso que auth/login.php
$_SESSION['user_id'] = 1;
$_SESSION['user_email'] = 'admin@mitienda.com';
$_SESSION['user_name'] = 'Administrador Sistema';
$_SESSION['user_role'] = 'admin';
$_SESSION['user_status'] = 'active';
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_email'] = 'admin@mitienda.com';
$_SESSION['role'] = 'admin';
$_SESSION['first_name'] = 'Administrador';
$_SESSION['last_name'] = 'Sistema';
$_SESSION['username'] = 'admin';
$_SESSION['login_timestamp'] = time();
$_SESSION['session_debug'] = 'Test desde session-immediate.php';

echo "<p>✅ Variables de sesión creadas</p>";
echo "</div>";

echo "<div class='session-test'>";
echo "<h3>📊 CONTENIDO ACTUAL DE \$_SESSION:</h3>";
echo "<pre style='background:#4a5568;padding:1rem;border-radius:5px;overflow-x:auto;'>";
if (empty($_SESSION)) {
    echo "Array ( )";
} else {
    print_r($_SESSION);
}
echo "</pre>";
echo "</div>";

echo "<div class='session-test'>";
echo "<h3>🧪 VERIFICACIÓN DE ADMIN:</h3>";

// Verificación exacta del dashboard simplificado
$verificacion1 = isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"];
$verificacion2 = isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin";
$verificacion3 = isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
$verificacion4 = isset($_SESSION["user_id"]) && $_SESSION["user_id"] == 1;

$isAdmin = $verificacion1 || $verificacion2 || $verificacion3 || $verificacion4;

echo "<div class='code'>";
echo "# Verificación 1: admin_logged_in = $verificacion1<br>";
echo "# Verificación 2: user_role === 'admin' = $verificacion2<br>";
echo "# Verificación 3: role === 'admin' = $verificacion3<br>";
echo "# Verificación 4: user_id == 1 = $verificacion4<br>";
echo "# RESULTADO FINAL: " . ($isAdmin ? "ADMIN ACEPTADO" : "ADMIN RECHAZADO");
echo "</div>";

if ($isAdmin) {
    echo "<div class='success'>";
    echo "<h4>🎉 VERIFICACIÓN EXITOSA!</h4>";
    echo "<p>El dashboard simplificado debería reconocerte como admin</p>";
    echo "<a href='admin/dashboard-simple.php' class='btn'>📊 PROBAR DASHBOARD</a>";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "<h4>❌ VERIFICACIÓN FALLÓ</h4>";
    echo "<p>El dashboard seguirá mostrando acceso denegado</p>";
    echo "</div>";
}

echo "</div>";

echo "<div class='session-test'>";
echo "<h3>📋 PRÓXIMOS PASOS:</h3>";
echo "<p><strong>Si esta página muestra ADMIN ACEPTADO:</strong></p>";
echo "<ol>";
echo "<li>Entra al login: <a href='auth/login.php' class='btn'>🔑 Login Normal</a></li>";
echo "<li>El dashboard debería funcionar después del login</li>";
echo "</ol>";

echo "<p><strong>Si esta página muestra PROBLEMAS:</strong></p>";
echo "<ol>";
echo "<li>Hay un problema con las sesiones de PHP</li>";
echo "<li>Necesitamos verificar configuración de PHP</li>";
echo "</ol>";
echo "</div>";
?>

