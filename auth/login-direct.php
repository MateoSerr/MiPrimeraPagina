<?php
session_start();

// Verificar si ya está logueado - REDIRECCIÓN DIRECTA SIN MENSAJES
if (isset($_SESSION['user_id']) || isset($_SESSION['admin_logged_in'])) {
    $userType = $_SESSION['role'] ?? $_SESSION['user_role'] ?? 'admin';
    
    switch ($userType) {
        case 'admin':
            header('Location: ../admin/dashboard-simple.php');
            exit;
        case 'employee':
            header('Location: ../employee/dashboard.php');
            exit;
        case 'customer':
            header('Location: ../index.php');
            exit;
        default:
            header('Location: ../index.php');
            exit;
    }
}

$error = '';

// Procesar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = $_POST['user_type'] ?? 'admin';
    
    if (empty($email) || empty($password)) {
        $error = 'Todos los campos son obligatorios';
    } else {
        $loginSuccess = false;
        
        switch ($userType) {
            case 'admin':
                if ($email === 'admin@mitienda.com' && $password === '123456') {
                    $_SESSION['user_id'] = 1;
                    $_SESSION['email'] = $email;
                    $_SESSION['role'] = 'admin';
                    $_SESSION['user_role'] = 'admin';
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_email'] = $email;
                    $_SESSION['first_name'] = 'Administrador';
                    $_SESSION['last_name'] = 'Sistema';
                    $_SESSION['user_name'] = 'Administrador Sistema';
                    $_SESSION['username'] = 'admin';
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_status'] = 'active';
                    
                    // REDIRECCIÓN DIRECTA SIN MENSAJE
                    header('Location: ../admin/dashboard-simple.php');
                    exit;
                } else {
                    $error = 'Credenciales de admin incorrectas';
                }
                break;
                
            case 'employee':
                if ($email === 'empleado@mitienda.com' && $password === '123456') {
                    $_SESSION['user_id'] = 2;
                    $_SESSION['email'] = $email;
                    $_SESSION['role'] = 'employee';
                    $_SESSION['user_role'] = 'employee';
                    $_SESSION['first_name'] = 'Empleado';
                    $_SESSION['last_name'] = 'Sistema';
                    $_SESSION['user_name'] = 'Empleado Sistema';
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_status'] = 'active';
                    
                    // REDIRECCIÓN DIRECTA SIN MENSAJE
                    header('Location: ../employee/dashboard.php');
                    exit;
                } else {
                    $error = 'Credenciales de empleado incorrectas';
                }
                break;
                
            case 'customer':
                if ($email === 'juan@cliente.com' && $password === '123456') {
                    $_SESSION['user_id'] = 100;
                    $_SESSION['email'] = $email;
                    $_SESSION['role'] = 'customer';
                    $_SESSION['user_role'] = 'customer';
                    $_SESSION['first_name'] = 'Juan';
                    $_SESSION['last_name'] = 'Pérez';
                    $_SESSION['user_name'] = 'Juan Pérez';
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_status'] = 'active';
                    $_SESSION['customer_logged_in'] = true;
                    
                    // REDIRECCIÓN DIRECTA SIN MENSAJE
                    header('Location: ../index.php');
                    exit;
                } elseif ($email === 'maria@cliente.com' && $password === '123456') {
                    $_SESSION['user_id'] = 101;
                    $_SESSION['email'] = $email;
                    $_SESSION['role'] = 'customer';
                    $_SESSION['user_role'] = 'customer';
                    $_SESSION['first_name'] = 'María';
                    $_SESSION['last_name'] = 'González';
                    $_SESSION['user_name'] = 'María González';
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_status'] = 'active';
                    $_SESSION['customer_logged_in'] = true;
                    
                    header('Location: ../index.php');
                    exit;
                } elseif ($email === 'carlos@cliente.com' && $password === '123456') {
                    $_SESSION['user_id'] = 102;
                    $_SESSION['email'] = $email;
                    $_SESSION['role'] = 'customer';
                    $_SESSION['user_role'] = 'customer';
                    $_SESSION['first_name'] = 'Carlos';
                    $_SESSION['last_name'] = 'Rodríguez';
                    $_SESSION['user_name'] = 'Carlos Rodríguez';
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_status'] = 'active';
                    $_SESSION['customer_logged_in'] = true;
                    
                    header('Location: ../index.php');
                    exit;
                } else {
                    $error = 'Credenciales de cliente incorrectas';
                }
                break;
        }
    }
}

// HTML limpio - Solo formulario, sin mensajes molestos
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            margin: 1rem;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header h1 {
            color: #333;
            font-size: 2rem;
            margin: 0 0 0.5rem 0;
        }
        .login-header p {
            color: #666;
            margin: 0;
        }
        .tab-buttons {
            display: flex;
            margin-bottom: 2rem;
            border-radius: 10px;
            overflow: hidden;
            background: #f8f9fa;
        }
        .tab-btn {
            flex: 1;
            padding: 1rem;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .tab-btn.active {
            background: #667eea;
            color: white;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        .login-btn {
            width: 100%;
            padding: 1rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .login-btn:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .credentials-info {
            background: #e3f2fd;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        .credentials-info h4 {
            margin: 0 0 0.5rem 0;
            color: #1976d2;
        }
        .credentials-info p {
            margin: 0.25rem 0;
            font-family: monospace;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-lock"></i> Login</h1>
            <p>Acceso al sistema de la tienda</p>
        </div>
        
        <div class="tab-buttons">
            <button class="tab-btn active" onclick="selectUser('admin')">
                <i class="fas fa-crown"></i> Admin
            </button>
            <button class="tab-btn" onclick="selectUser('employee')">
                <i class="fas fa-user-tie"></i> Empleado
            </button>
            <button class="tab-btn" onclick="selectUser('customer')">
                <i class="fas fa-shopping-cart"></i> Cliente
            </button>
        </div>
        
        <div id="credentials-info" class="credentials-info">
            <h4><i class="fas fa-key"></i> Credenciales de prueba:</h4>
            <p id="credentials-text">admin@mitienda.com / 123456</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="user_type" value="admin">
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email:</label>
                <input type="email" id="email" name="email" value="admin@mitienda.com" required>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña:</label>
                <input type="password" id="password" name="password" value="123456" required>
            </div>
            
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="../index.php" style="color: #667eea; text-decoration: none;">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
        </div>
    </div>
    
    <script>
        function selectUser(type) {
            // Remover active de todos los botones
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            // Agregar active al botón clickeado
            event.target.classList.add('active');
            
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const userTypeInput = document.querySelector('input[name="user_type"]');
            const credentialsText = document.getElementById('credentials-text');
            
            if (type === 'admin') {
                emailInput.value = 'admin@mitienda.com';
                passwordInput.value = '123456';
                userTypeInput.value = 'admin';
                credentialsText.textContent = 'admin@mitienda.com / 123456';
            } else if (type === 'employee') {
                emailInput.value = 'empleado@mitienda.com';
                passwordInput.value = '123456';
                userTypeInput.value = 'employee';
                credentialsText.textContent = 'empleado@mitienda.com / 123456';
            } else if (type === 'customer') {
                emailInput.value = 'juan@cliente.com';
                passwordInput.value = '123456';
                userTypeInput.value = 'customer';
                credentialsText.textContent = 'juan@cliente.com / 123456 (o maria@cliente.com / carlos@cliente.com)';
            }
        }
    </script>
</body>
</html>
