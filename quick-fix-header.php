<?php
// SOLUCIÓN RÁPIDA PARA EL HEADER
session_start();

echo "<h1>🚀 ARREGLANDO HEADER AHORA</h1>";
echo "<style>body{font:Arial;padding:2rem;background:#2d3748;color:white;}</style>";

// Crear user_name directamente
if (!isset($_SESSION['user_name'])) {
    $_SESSION['user_name'] = isset($_SESSION['first_name']) ? 
        $_SESSION['first_name'] . ' ' . ($_SESSION['last_name'] ?? '') : 
        'Administrador Sistema';
    echo "<p style='color:#38a169;'>✅ user_name creado: {$_SESSION['user_name']}</p>";
} else {
    echo "<p style='color:#38a169;'>✅ user_name ya existe: {$_SESSION['user_name']}</p>";
}

echo "<br>";
echo "<a href='index.php' style='background:#38a169;color:white;padding:1rem;text-decoration:none;border-radius:5px;'>🏠 PROBAR INICIO</a>";
?>

