<?php
// LOGIN DIRECTO SIN VERIFICACIONES COMPLEJAS
session_start();

echo "<h1>🔑 LOGIN ADMIN DIRECTO</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.form{background:#2d3748;padding:2rem;border-radius:12px;margin:2rem 0;max-width:500px;margin-left:auto;margin-right:auto;}
.success{background:#276749;padding:1rem;border-radius:8px;margin:1rem 0;}
.error{background:#742a2a;padding:1rem;border-radius:8px;margin:1rem 0;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;display:inline-block;}
input{padding:1rem;margin:1rem 0;width:100%;border-radius:5px;border:1px solid #4a5568;background:#4a5568;color:white;}
</style>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($email === 'admin@mitienda.com' && $password === '123456') {
        
        echo "<div class='success'>";
        echo "<h3>✅ LOGIN EXITOSO</h3>";
        echo "<p>Credenciales correctas. Creando sesión...</p>";
        echo "</div>";
        
        // SESIÓN MÁS SIMPLE POSIBLE - SOLO LO ESENCIAL
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['user_id'] = 1;
        $_SESSION['role'] = 'admin';
        $_SESSION['user_name'] = 'Administrador';
        $_SESSION['user_role'] = 'admin';
        
        echo "<div class='success'>";
        echo "<h3>🎉 SESIÓN CREADA CON ÉXITO</h3>";
        echo "<p><a href='admin/dashboard.php' class='btn'>📊 IR AL DASHBOARD</a></p>";
        echo "<p><a href='admin/products.php' class='btn'>📦 IR A PRODUCTOS</a></p>";
        echo "<p><a href='index.php' class='btn'>🏠 IR AL INICIO</a></p>";
        echo "</div>";
        
        exit;
        
    } else {
        echo "<div class='error'>";
        echo "<h3>❌ CREDENCIALES INCORRECTAS</h3>";
        echo "<p>Usa:</p>";
        echo "<ul>";
        echo "<li>Email: admin@mitienda.com</li>";
        echo "<li>Contraseña: 123456</li>";
        echo "</ul>";
        echo "</div>";
    }
}

echo "<div class='form'>";
echo "<h2>🔑 Login Administrador</h2>";
echo "<form method='POST'>";
echo "<input type='email' name='email' placeholder='admin@mitienda.com' value='admin@mitienda.com' required>";
echo "<input type='password' name='password' placeholder='123456' required>";
echo "<button type='submit' style='background:#38a169;color:white;padding:1rem 2rem;border:none;border-radius:5px;width:100%;font-size:1.2rem;'>INICIAR SESIÓN</button>";
echo "</form>";
echo "</div>";

echo "<div style='text-align:center;margin:2rem 0;'>";
echo "<p><strong>Si este método tampoco funciona, el problema está en los archivos admin mismos.</strong></p>";
echo "</div>";
?>

