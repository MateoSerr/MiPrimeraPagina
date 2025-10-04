<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['admin_logged_in']) || (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')) {
    header('Location: ' . SITE_URL . '/admin/dashboard.php');
    exit;
}

$error = '';

// Procesar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Todos los campos son requeridos';
    } else {
        try {
            // Verificar credenciales simples (en producción usar hash)
            if ($email === 'admin@mitienda.com' && $password === '123456') {
                // Crear todas las sesiones necesarias para ambos sistemas
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_email'] = $email;
                
                // Sesiones para el nuevo sistema de autenticación
                $_SESSION['user_id'] = 1;
                $_SESSION['role'] = 'admin';
                $_SESSION['username'] = 'admin';
                $_SESSION['first_name'] = 'Administrador';
                $_SESSION['last_name'] = 'Sistema';
                
                // Variables compatibles con UserManager y header.php
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = 'Administrador Sistema';
                $_SESSION['user_role'] = 'admin';
                $_SESSION['user_status'] = 'active';
                
                // Redirección exitosa directa (sin header complejo)
                echo '<meta http-equiv="refresh" content="0;url=dashboard.php">';
                echo '<div style="text-align:center;padding:3rem;background:#e8f5e8;border-radius:12px;margin:2rem;">';
                echo '<h2 style="color:#28a745;">✅ Login exitoso</h2>';
                echo '<p>Cargando panel de administración...</p>';
                echo '<a href="dashboard.php" style="background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;">📊 Ir al Dashboard</a>';
                echo '</div>';
                exit;
            } else {
                $error = 'Credenciales incorrectas';
            }
        } catch (Exception $e) {
            $error = 'Error al verificar credenciales';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: 'Arial', sans-serif;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            margin: 2rem;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .login-icon {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
        }
        
        .login-title {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        
        .login-subtitle {
            color: #6c757d;
            font-size: 1rem;
        }
        
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .form-group {
            position: relative;
        }
        
        .form-group input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
            background: #f8f9fa;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
            background: white;
        }
        
        .form-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1.1rem;
        }
        
        .login-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.3);
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #f5c6cb;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .credentials-info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #bee5eb;
            margin-top: 2rem;
            text-align: center;
        }
        
        .credentials-info h4 {
            margin-bottom: 1rem;
            color: #0c5460;
        }
        
        .credentials-info p {
            margin: 0.5rem 0;
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }
        
        .back-link {
            text-align: center;
            margin-top: 2rem;
        }
        
        .back-link a {
            color: #007bff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s;
        }
        
        .back-link a:hover {
            color: #0056b3;
        }
        
        @media (max-width: 480px) {
            .login-container {
                margin: 1rem;
                padding: 2rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
            
            .login-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1 class="login-title">Administrador</h1>
            <p class="login-subtitle">Acceso al panel de gestión de pagos</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="login-form">
            <div class="form-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email del administrador" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>
            
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i>
                Iniciar Sesión
            </button>
        </form>
        
        <div class="credentials-info">
            <h4><i class="fas fa-info-circle"></i> Credenciales de Acceso</h4>
            <p>Email: admin@mitienda.com</p>
            <p>Contraseña: 123456</p>
            <small>* Estas credenciales deben ser cambiadas en producción</small>
        </div>
        
        <div class="back-link">
            <a href="../index.php">
                <i class="fas fa-arrow-left"></i>
                Volver al sitio principal
            </a>
        </div>
    </div>
</body>
</html>
