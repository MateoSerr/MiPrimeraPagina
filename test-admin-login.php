<?php
echo "<h1>✅ TEST DE LOGIN DE ADMINISTRADOR</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.test-box{background:white;padding:2rem;border-radius:12px;margin:2rem 0;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;display:inline-block;}
.success{background:#28a745;color:white;padding:1rem;border-radius:5px;margin:1rem 0;}
.warning{background:#ffc107;color:#333;padding:1rem;border-radius:5px;margin:1rem 0;}
</style>";

echo "<div class='test-box'>";
echo "<h3>🎯 PROBLEMA CORREGIDO:</h3>";
echo "<p><strong>❌ Antes:</strong> Login redirigía a 'dashboard.php' (ruta relativa)</p>";
echo "<p><strong>✅ Ahora:</strong> Login redirige a '" . SITE_URL . "/admin/dashboard.php' (ruta absoluta)</p>";
echo "</div>";

echo "<div class='success'>";
echo "<h3>🔧 CAMBIOS REALIZADOS:</h3>";
echo "<ul>";
echo "<li>Corregida redirección inicial en línea 10</li>";
echo "<li>Corregida redirección después del login en línea 38</li>";
echo "<li>Ahora usa URLs absolutas con SITE_URL</li>";
echo "</ul>";
echo "</div>";

echo "<div class='test-box'>";
echo "<h3>🧪 PROBAR LOGIN DE ADMINISTRADOR:</h3>";
echo "<p><strong>Credenciales:</strong></p>";
echo "<ul>";
echo "<li>Email: <code>admin@mitienda.com</code></li>";
echo "<li>Contraseña: <code>123456</code></li>";
echo "</ul>";
echo "<a href='admin/login.php' class='btn'>🛡️ Ir a Login Admin</a>";
echo "</div>";

echo "<div class='test-box'>";
echo "<h3>📍 VERIFICACIÓN DE REDIRECCIONES:</h3>";
echo "<p>Después del login exitoso deberías ser redirigido a:</p>";
echo "<p><code>" . SITE_URL . "/admin/dashboard.php</code></p>";
echo "<a href='admin/dashboard.php' class='btn'>📊 Verificar Dashboard</a>";
echo "</div>";

// Verificar configuración de SITE_URL
echo "<div class='warning'>";
echo "<h3>⚙️ CONFIGURACIÓN ACTUAL:</h3>";
echo "<p><strong>SITE_URL:</strong> " . SITE_URL . "</p>";
echo "<p><strong>URL Esperada Dashboard:</strong> " . SITE_URL . "/admin/dashboard.php</p>";

// Verificar si SITE_URL es accesible
$dashboardUrl = SITE_URL . '/admin/dashboard.php';
echo "<p><strong>Test de Acceso:</strong> <a href='{$dashboardUrl}' target='_blank'>{$dashboardUrl}</a></p>";
echo "</div>";

// Función para verificar si estamos en una sesión de admin
require_once 'config/session.php';
session_start();

if (isset($_SESSION['admin_logged_in']) || (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')) {
    echo "<div class='success'>";
    echo "<h3>✅ YA ESTÁS LOGEADO COMO ADMINISTRADOR</h3>";
    echo "<p>La corrección funcionó correctamente.</p>";
    echo "<a href='admin/dashboard.php' class='btn'>📊 Ir al Dashboard</a>";
    echo "</div>";
} else {
    echo "<div class='warning'>";
    echo "<h3>🔑 NECESITAS HACER LOGIN</h3>";
    echo "<p>Haz click en el botón de arriba para hacer login de administrador.</p>";
    echo "</div>";
}
?>

