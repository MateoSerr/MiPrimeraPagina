<?php
// Login de Admin SIMPLE - Sin complicaciones
session_start();

define('SITE_URL', 'http://localhost/TiendaEnLinea-main');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<div style='background:#f0f8ff;padding:1rem;margin:1rem 0;border-radius:8px;'>";
    echo "<h3>🔍 PROCESANDO LOGIN...</h3>";
    echo "<p>Email recibido: <strong>{$email}</strong></p>";
    echo "<p>Contraseña recibida: <strong>{$password}</strong></p>";
    
    if ($email === 'admin@mitienda.com' && $password === '123456') {
        echo "<p style='color:green;'>✅ Credenciales correctas</p>";
        
        // Crear sesión directamente
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        $_SESSION['user_id'] = 1;
        $_SESSION['role'] = 'admin';
        
        echo "<p>✅ Sesión creada exitosamente</p>";
        echo "<p style='color:green;'>🎉 LOGIN EXITOSO!</p>";
        echo "<p><a href='admin/dashboard.php' style='background:#007bff;color:white;padding:1rem;text-decoration:none;border-radius:5px;'>📊 Ir al Dashboard</a></p>";
        
    } else {
        echo "<p style='color:red;'>❌ Credenciales incorrectas</p>";
        echo "<p>Usa: admin@mitienda.com / 123456</p>";
        $error = 'Credenciales incorrectas';
    }
    
    echo "</div>";
    
    echo "<hr>";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Simple</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 2rem;
            min-height: 100vh;
        }
        .login-container {
            max-width: 400px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo i {
            font-size: 3rem;
            color: #007bff;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: bold;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
        }
        input[type="email"]:focus, input[type="password"]:focus {
            border-color: #007bff;
            outline: none;
        }
        .btn {
            width: 100%;
            padding: 0.75rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
        }
        .btn:hover {
            background: #0056b3;
        }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            border-left: 4px solid #c62828;
        }
        .info-box {
            background: #e3f2fd;
            color: #1565c0;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            border-left: 4px solid #1565c0;
        }
        .debug-info {
            background: #f5f5f5;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 8px;
            font-family: monospace;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <i class="fas fa-user-shield"></i>
        </div>
        
        <h1>Login Administrador Simple</h1>
        
        <?php if ($error): ?>
            <div class="error">
                <strong>❌ Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="info-box">
            <strong>🧪 Esta es una versión simplificada para testing</strong>
            <p>Credenciales de prueba:</p>
            <ul>
                <li><strong>Email:</strong> admin@mitienda.com</li>
                <li><strong>Contraseña:</strong> 123456</li>
            </ul>
        </div>
        
        <?php if (!empty($_SESSION)): ?>
        <div class="debug-info">
            <strong>Sesión actual:</strong><br>
            <?php foreach ($_SESSION as $key => $value): ?>
                <?php echo htmlspecialchars($key); ?> = <?php echo htmlspecialchars($value); ?><br>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="admin@mitienda.com" required>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" value="" required>
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 2rem;">
            <p>🔗 <a href="admin/login.php">Usar Login Original</a></p>
            <p>🔗 <a href="admin/dashboard.php">Ir Directamente al Dashboard</a></p>
        </div>
    </div>
</body>
</html>

