<?php
require_once 'config/session.php';
session_start();

echo "<h1>🔧 ARREGLANDO AUTENTICACIÓN DE ADMIN</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;} .status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;} .status-success{border-color:#28a745;background:#e8f5e8;} .status-error{border-color:#dc3545;background:#ffebee;} .status-warning{border-color:#ffc107;background:#fff3cd;}</style>";

// Verificar qué sesiones están activas
echo "<div class='status-box status-warning'>";
echo "<h2>🔍 ESTADO ACTUAL DE SESIONES</h2>";

echo "<p><strong>Sesión admin_logged_in:</strong> " . (isset($_SESSION['admin_logged_in']) ? '✅ SÍ' : '❌ NO') . "</p>";
echo "<p><strong>Sesión user_id:</strong> " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '❌ NO') . "</p>";
echo "<p><strong>Sesión role:</strong> " . (isset($_SESSION['role']) ? $_SESSION['role'] : '❌ NO') . "</p>";
echo "<p><strong>Sesión username:</strong> " . (isset($_SESSION['username']) ? $_SESSION['username'] : '❌ NO') . "</p>";

echo "</div>";

// Si ya está logueado como admin_logged_in, crear las sesiones faltantes
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    echo "<div class='status-box status-success'>";
    echo "<h2>🔧 CREANDO SESIONES COMPLETAS PARA ADMIN</h2>";
    
    // Crear las sesiones que necesita el nuevo sistema
    $_SESSION['user_id'] = 1; // ID del admin
    $_SESSION['role'] = 'admin';
    $_SESSION['username'] = 'admin';
    $_SESSION['admin_email'] = $_SESSION['admin_email'] ?? 'admin@mitienda.com';
    
    echo "<p>✅ Sesión admin_logged_in detectada</p>";
    echo "<p>✅ Creada sesión user_id = " . $_SESSION['user_id'] . "</p>";
    echo "<p>✅ Creada sesión role = " . $_SESSION['role'] . "</p>";
    echo "<p>✅ Creada sesión username = " . $_SESSION['username'] . "</p>";
    
    echo "</div>";
    
    echo "<div class='status-box status-success'>";
    echo "<h2>🎯 SOLUCIÓN IMPLEMENTADA</h2>";
    echo "<p>Ambos sistemas de autenticación ahora están sincronizados</p>";
    echo "<p>Ya puedes navegar por todas las páginas del panel de admin</p>";
    echo "<p><strong>¡Prueba hacer clic en cualquiera de las opciones del panel!</strong></p>";
    echo "</div>";
    
} else {
    echo "<div class='status-box status-error'>";
    echo "<h2>❌ NO HAY SESIÓN DE ADMIN ACTIVA</h2>";
    echo "<p>Ve primero a <a href='admin/login.php'>admin/login.php</a> para iniciar sesión</p>";
    echo "<p>Email: admin@mitienda.com</p>";
    echo "<p>Contraseña: 123456</p>";
    echo "</div>";
}
?>

<div class="status-box status-success">
<h2>🔧 CÓMO PRUEBAR LA SOLUCIÓN</h2>
<ol>
<li>Ve a <a href="admin/login.php">admin/login.php</a></li>
<li>Inicia sesión con admin@mitienda.com / 123456</li>
<li>Ve al dashboard: <a href="admin/dashboard.php">admin/dashboard.php</a></li>
<li>Haz clic en CUALQUIER opción del panel</li>
<li>Ya NO debería pedir iniciar sesión de nuevo</li>
</ol>
</div>

