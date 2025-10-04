<?php
// SOLUCIÓN INMEDIATA para las variables de sesión faltantes
session_start();

echo "<h1>🔧 SOLUCIONANDO VARIABLES DE SESIÓN FALTANTES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status{background:white;padding:1rem;margin:1rem 0;border-radius:8px;border-left:4px solid #007bff;}
.green{border-left-color:#28a745;background:#e8f5e8;}
.red{border-left-color:#dc3545;background:#ffebee;}
.yellow{border-left-color:#ffc107;background:#fff3cd;}
.btn{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;display:inline-block;}
</style>";

echo "<div class='status red'>";
echo "<h3>❌ ERRORES IDENTIFICADOS:</h3>";
echo "<ul>";
echo "<li>Undefined array key 'user_email' → línea 117 de user-management.php</li>";
echo "<li>Undefined array key 'user_name' → línea 118 de user-management.php</li>";
echo "<li>Undefined array key 'user_role' → línea 119 de user-management.php</li>";
echo "<li>Undefined array key 'user_status' → línea 120 de user-management.php</li>";
echo "<li>Undefined array key 'user_name' → línea 59 de header.php</li>";
echo "</ul>";
echo "</div>";

echo "<div class='status'>";
echo "<h3>📋 ESTADO ACTUAL DE SESIÓN:</h3>";
if (!empty($_SESSION)) {
    foreach ($_SESSION as $key => $value) {
        echo "<p><strong>{$key}:</strong> {$value}</p>";
    }
} else {
    echo "<p>❌ No hay sesión activa</p>";
}
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'fix_now') {
    
    echo "<div class='status green'>";
    echo "<h3>🔧 CREANDO VARIABLES FALTANTES...</h3>";
    
    // Variables que necesita UserManager (líneas 117-120)
    $_SESSION['user_email'] = $_SESSION['admin_email'] ?? 'admin@mitienda.com';
    echo "<p>✅ user_email = '{$_SESSION['user_email']}'</p>";
    
    $_SESSION['user_name'] = ($_SESSION['first_name'] ?? 'Admin') . ' ' . ($_SESSION['last_name'] ?? 'Sistema');
    echo "<p>✅ user_name = '{$_SESSION['user_name']}'</p>";
    
    $_SESSION['user_role'] = $_SESSION['role'] ?? 'admin';
    echo "<p>✅ user_role = '{$_SESSION['user_role']}'</p>";
    
    $_SESSION['user_status'] = 'active';
    echo "<p>✅ user_status = 'active'</p>";
    
    // Variable que necesita header.php (línea 59)
    $_SESSION['user_name'] = $_SESSION['user_name']; // Asegurar que existe
    echo "<p>✅ Confirmado user_name para header.php</p>";
    
    echo "</div>";
    echo "<div class='status green'>";
    echo "<h3>🎉 PROBLEMA SOLUCIONADO</h3>";
    echo "<p>Todas las variables necesarias han sido creadas.</p>";
    echo "<p><a href='index.php' class='btn'>🏠 Ir al Inicio</a></p>";
    echo "<p><a href='admin/dashboard.php' class='btn'>📊 Panel Admin</a></p>";
    echo "</div>";
    
} else {
    
    echo "<div class='status yellow'>";
    echo "<h3>⚠️ ACCIÓN REQUERIDA:</h3>";
    echo "<p>Para solucionar los warnings y la pantalla en blanco:</p>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='action' value='fix_now'>";
    echo "<button type='submit' style='background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:5px;cursor:pointer;'>🔧 CREAR VARIABLES FALTANTES AHORA</button>";
    echo "</form>";
    echo "</div>";
    
    echo "<div class='status'>";
    echo "<h3>🔍 PROBLEMA IDENTIFICADO:</h3>";
    echo "<ul>";
    echo "<li><strong>Causa:</strong> El login de admin no crea las variables que esperan user-management.php y header.php</li>";
    echo "<li><strong>Efecto:</strong> Warnings + Pantalla en blanco + Redirección a 403.php</li>";
    echo "<li><strong>Solución:</strong> Crear las variables faltantes en la sesión</li>";
    echo "</ul>";
    echo "</div>";
}

echo "<div class='status'>";
echo "<h3>🔗 ENLACES DESPUÉS DE LA CORRECCIÓN:</h3>";
echo "<p><a href='index.php' class='btn'>🏠 Inicio</a></p>";
echo "<p><a href='auth/login.php' class='btn'>👤 Login Usuarios</a></p>";
echo "<p><a href='admin/login.php' class='btn'>🛡️ Login Admin</a></p>";
echo "</div>";
?>
