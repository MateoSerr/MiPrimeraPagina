<?php
echo "<h1>🔍 TEST SIMPLE DE LOGIN</h1>";
echo "<p>Si ves esto, PHP está funcionando correctamente.</p>";

session_start();
echo "<p>✅ Session iniciada</p>";

require_once "config/database.php";
echo "<p>✅ Database incluido</p>";

require_once "includes/functions.php";
echo "<p>✅ Functions incluido</p>";

echo "<h3>Variables de prueba:</h3>";
$test = 'Prueba de APP_NAME: ' . (defined('APP_NAME') ? APP_NAME : 'NO DEFINIDO');
echo "<p>{$test}</p>";

echo "<h3>Formulario de prueba:</h3>";
echo '<form method="POST" style="padding:2rem;border:2px solid #ccc;margin:2rem;">';
echo '<input type="email" name="email" placeholder="Email" required style="width:100%;padding:1rem;margin:1rem 0;" value="admin@mitienda.com">';
echo '<input type="password" name="password" placeholder="Password" required style="width:100%;padding:1rem;margin:1rem 0;" value="123456">';
echo '<button type="submit" style="background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:5px;cursor:pointer;">🔑 INICIAR SESIÓN</button>';
echo '</form>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>📤 DATOS RECIBIDOS:</h3>";
    echo "<p>Email: " . ($_POST['email'] ?? 'NO ENVIADO') . "</p>";
    echo "<p>Password: " . ($_POST['password'] ?? 'NO ENVIADO') . "</p>";
    
    $email = $_POST['email'] ?? ''; 
    $password = $_POST['password'] ?? '';
    
    if ($email === 'admin@mitienda.com' && $password === '123456') {
        echo "<div style='background:#28a745;color:white;padding:2rem;border-radius:8px;margin:2rem 0;'>";
        echo "<h3>✅ LOGIN ADMIN EXITOSO!</h3>";
        echo "<p>Redirigiendo al dashboard...</p>";
        echo "</div>";
        
        // Redirigir al dashboard minimal
        echo '<meta http-equiv="refresh" content="2;url=admin/dashboard-simple.php">';
        echo '<p>Si no redirige automáticamente: <a href="admin/dashboard-simple.php">Ir al Dashboard Admin</a></p>';
    } else {
        echo "<div style='background:#dc3545;color:white;padding:2rem;border-radius:8px;margin:2rem 0;'>";
        echo "<h3>❌ CREDENCIALES INCORRECTAS</h3>";
        echo "</div>";
    }
}
?>

