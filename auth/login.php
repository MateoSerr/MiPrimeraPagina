<?php
require_once '../config/database.php';
require_once '../config/session-manager.php';

$error = '';
$defaultEmail = '';
$defaultPassword = '';
$defaultUserType = 'admin';

// PROCESAR LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = $_POST['user_type'] ?? 'admin';
    
    if (empty($email) || empty($password)) {
        $error = 'Todos los campos son obligatorios';
        $defaultEmail = $email;
        $defaultPassword = $password;
        $defaultUserType = $userType;
    } else {
        try {
            $db = Database::getInstance();
            $connection = $db->getConnection();
            
            // Buscar usuario en la base de datos
            $stmt = $connection->prepare("
                SELECT * FROM usuarios 
                WHERE email = ? AND activo = 1
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Verificar que el rol coincide
                if ($user['role'] === $userType) {
                    // Crear sesión usando el nuevo sistema
                    SessionManager::createUserSession($user);
                    
                    // Redirigir según el rol
                    SessionManager::redirectByRole();
                } else {
                    $error = 'El tipo de usuario no coincide con el rol del usuario';
                }
            } else {
                $error = 'Credenciales incorrectas';
            }
            
            $defaultEmail = $email;
            $defaultPassword = $password;
            $defaultUserType = $userType;
            
        } catch (PDOException $e) {
            $error = 'Error de conexión: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔐 Login - Impresión 3D GDL</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-header h1 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .role-tabs {
            display: flex;
            margin-bottom: 2rem;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .role-tab {
            flex: 1;
            padding: 1rem;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .role-tab.active {
            background: #667eea;
            color: white;
        }
        
        .role-tab:hover {
            background: #5a6fd8;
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
            transition: border-color 0.3s;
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
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .login-btn:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .credentials-info {
            background: #e3f2fd;
            color: #1976d2;
            padding: 1rem;
            border-radius: 10px;
            margin-top: 2rem;
            font-size: 0.9rem;
        }
        
        .credentials-info h4 {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        
        .credentials-list {
            list-style: none;
            padding: 0;
        }
        
        .credentials-list li {
            margin-bottom: 0.3rem;
            font-family: monospace;
        }
        
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #eee;
        }
        
        .register-link p {
            color: #666;
            margin-bottom: 0;
        }
        
        .register-link a {
            color: #ffd700;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        
        .register-link a:hover {
            color: #ffed4e;
            text-decoration: underline;
        }

        .back-link {
            text-align: center;
            margin-top: 1rem;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .role-tabs {
                flex-direction: column;
            }
            
            .role-tab {
                border-radius: 0;
            }
            
            .role-tab:first-child {
                border-radius: 10px 10px 0 0;
            }
            
            .role-tab:last-child {
                border-radius: 0 0 10px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-lock"></i> Login</h1>
            <p>Accede a tu cuenta - Impresión 3D GDL</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <!-- Role Selection -->
            <div class="role-tabs">
                <button type="button" class="role-tab <?php echo $defaultUserType === 'admin' ? 'active' : ''; ?>" data-role="admin">
                    <i class="fas fa-crown"></i> Admin
                </button>
                <button type="button" class="role-tab <?php echo $defaultUserType === 'impresor' ? 'active' : ''; ?>" data-role="impresor">
                    <i class="fas fa-print"></i> Impresor
                </button>
                <button type="button" class="role-tab <?php echo $defaultUserType === 'repartidor' ? 'active' : ''; ?>" data-role="repartidor">
                    <i class="fas fa-truck"></i> Repartidor
                </button>
                <button type="button" class="role-tab <?php echo $defaultUserType === 'cliente' ? 'active' : ''; ?>" data-role="cliente">
                    <i class="fas fa-user"></i> Cliente
                </button>
            </div>
            
            <input type="hidden" name="user_type" id="user_type" value="<?php echo $defaultUserType; ?>">
            
            <!-- Email -->
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($defaultEmail); ?>" required>
            </div>
            
            <!-- Password -->
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
                <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($defaultPassword); ?>" required>
            </div>
            
            <!-- Login Button -->
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </button>
        </form>
        
        <!-- User Info -->
        <div class="credentials-info">
            <h4><i class="fas fa-users"></i> Usuarios Disponibles:</h4>
            <ul class="credentials-list">
                <li><strong>Admin:</strong> admin@impresion3dgdl.com</li>
                <li><strong>Impresor:</strong> impresor@impresion3dgdl.com</li>
                <li><strong>Repartidor:</strong> repartidor@impresion3dgdl.com</li>
                <li><strong>Cliente:</strong> cliente@impresion3dgdl.com</li>
            </ul>
            <p style="margin-top: 1rem; font-size: 0.9rem; color: #666;">
                <i class="fas fa-info-circle"></i> Ingresa tu email y contraseña reales para acceder
            </p>
        </div>
        
        <div class="register-link">
            <p>¿No tienes cuenta? <a href="register.php"><i class="fas fa-user-plus"></i> Crear Cuenta</a></p>
        </div>
        
        <div class="back-link">
            <a href="../index.php"><i class="fas fa-home"></i> Volver al Sitio</a>
        </div>
    </div>
    
    <script>
        // Role tab functionality
        document.querySelectorAll('.role-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Update hidden input
                document.getElementById('user_type').value = this.dataset.role;
                
                // Clear fields when switching roles
                const emailField = document.getElementById('email');
                const passwordField = document.getElementById('password');
                emailField.value = '';
                passwordField.value = '';
            });
        });
    </script>
</body>
</html>