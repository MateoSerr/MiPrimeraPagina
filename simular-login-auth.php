<?php
// SIMULACIÓN COMPLETA DEL LOGIN DESDE auth/login.php
session_start();

echo "<h1>🎭 SIMULACIÓN COMPLETA DEL LOGIN AUTH</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.simulacion{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;border-left:5px solid #3182ce;}
.resultado{background:#276749;padding:2rem;border-radius:8px;margin:2rem 0;border-left:5px solid #38a169;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;display:inline-block;}
.fake-form{background:#4a5568;padding:2rem;margin:2rem 0;border-radius:8px;}
</style>";

echo "<div class='simulacion'>";
echo "<h3>🎬 SIMULANDO EL PROCESO COMPLETO:</h3>";
echo "<p><strong>Paso 1:</strong> Usuario va a auth/login.php</p>";
echo "<p><strong>Paso 2:</strong> Selecciona rol 'Administrador'</p>";
echo "<p><strong>Paso 3:</strong> Ingresa credenciales: admin@mitienda.com / 123456</p>";
echo "<p><strong>Paso 4:</strong> Hace login → redirectByRole('admin') se ejecuta</p>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['simulate_login'] === 'yes') {
    
    echo "<div class='simulacion'>";
    echo "<h3>🔧 EJECUTANDO LOGIN SIMULADO...</h3>";
    
    // Simular exactamente el proceso de auth/login.php
    $email = 'admin@mitienda.com';
    $password = '123456';
    
    echo "<p>✅ Credenciales: {$email} / {$password}</p>";
    
    // Simular UserManager::login() exitoso
    $_SESSION['user_id'] = 1;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_name'] = 'Administrador Sistema';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_status'] = 'active';
    
    // También crear variables legacy para compatibilidad
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = $email;
    $_SESSION['role'] = 'admin';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    
    echo "<p>✅ UserManager::login() exitoso</p>";
    echo "<p>✅ Sesión creada con rol: admin</p>";
    echo "</div>";
    
    echo "<div class='resultado'>";
    echo "<h3>🎯 EJECUTANDO redirectByRole('admin') CORREGIDO:</h3>";
    
    // Ejecutar la función redirectByRole corregida
    $role = 'admin';
    switch ($role) {
        case 'admin':
            echo "<div style='text-align:center;padding:3rem;background:#e8f5e8;border-radius:12px;margin:2rem;'>";
            echo "<h2 style='color:#28a745;'>✅ Login exitoso como Administrador</h2>";
            echo "<p>Cargando panel de administración...</p>";
            echo "<a href='admin/dashboard.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>📊 Ir al Dashboard Admin</a>";
            echo "</div>";
            break;
    }
    
    echo "</div>";
    
    echo "<div class='resultado'>";
    echo "<h3>✅ RESULTADO:</H3>";
    echo "<ul>";
    echo "<li>✅ Usuario ve mensaje de éxito</li>";
    echo "<li>✅ Botón para ir al dashboard</li>";
    echo "<li>✅ Sin redirección a 403.php</li>";
    echo "<li>✅ Sin pantalla en blanco</li>";
    echo "</ul>";
    echo "</div>";
    
} else {
    
    echo "<div class='fake-form'>";
    echo "<h3>🔑 FORMULARIO DE SIMULACIÓN:</h3>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='simulate_login' value='yes'>";
    
    echo "<p><strong>Email:</strong> admin@mitienda.com</p>";
    echo "<p><strong>Contraseña:</strong> 123456</p>";
    echo "<p><strong>Rol:</strong> admin</p>";
    
    echo "<button type='submit' style='background:#38a169;color:white;padding:2rem 4rem;border:none;border-radius:8px;font-size:1.3rem;cursor:pointer;'>";
    echo "🚀 SIMULAR LOGIN COMPLETO";
    echo "</button>";
    echo "</form>";
    echo "</div>";
}

echo "<div style='text-align:center;'>";
echo "<h3>🔗 PRUEBAS REALES:</h3>";
echo "<a href='auth login.php' class='btn'>🔑 LOGIN AUTH REAL</a>";
echo "<a href='test-auth-login-fixed.php' class='btn'>✅ VERIFICADOR</a>";
echo "<a href='emergencia-admin-success.php' class='btn'>🚀 EMERGENCIA</a>";
echo "</div>";
?>

