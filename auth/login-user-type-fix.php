<?php
session_start();

// Verificar si ya está logueado - REDIRECCIÓN DIRECTA
if (isset($_SESSION['user_id']) || isset($_SESSION['admin_logged_in'])) {
    $userType = $_SESSION['role'] ?? $_SESSION['user_role'] ?? 'admin';
    
    switch ($userType) {
        case 'admin':
            header('Location: ../admin/dashboard-simple.php');
            exit;
        case 'employee':
            header('Location: ../employee/dashboard-simple.php');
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
$defaultEmail = 'admin@mitienda.com';
$defaultPassword = '123456';
$defaultUserType = 'admin';

// PROCESAR LOGIN CON DEBUG
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = $_POST['user_type'] ?? 'admin';
    
    // DEBUGG EN CONSOLA DEL NAVEGADOR CON PHP
    echo "<script>console.log('🔍 TIPO RECIBIDO:', '" . $userType . "');</script>";
    echo "<script>console.log('🔍 EMAIL RECIBIDO:', '" . $email . "');</script>";
    
    if (empty($email) || empty($password)) {
        $error = 'Todos los Campos son obligatorios';
        $defaultEmail = $email;
        $defaultPassword = $password;
        $defaultUserType = $userType; // Mantener el tipo que se envió
    } else {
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
                    
                    echo "<script>console.log('✅ REDIRIGIENDO A ADMIN');</script>";
                    header('Location: ../admin/dashboard-simple.php');
                    exit;
                } else {
                    $error = 'Credenciales de admin incorrectas';
                    $defaultEmail = $email;
                    $defaultPassword = $password;
                    $defaultUserType = 'admin';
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
                    
                    echo "<script>console.log('✅ REDIRIGIENDO A EMPLEADO');</script>";
                    header('Location: ../employee/dashboard-simple.php');
                    exit;
                } else {
                    $error = 'Credenciales de empleado incorrectas';
                    $defaultEmail = $email;
                    $defaultPassword = $password;
                    $defaultUserType = 'employee'; // Mantener employee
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
                    
                    echo "<script>console.log('✅ REDIRIGIENDO A CLIENTE');</script>";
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
                    
                    echo "<script>console.log('✅ REDIRIGIENDO A CLIENTE');</script>";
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
                    
                    echo "<script>console.log('✅ REDIRIGIENDO A CLIENTE');</script>";
                    header('Location: ../index.php');
                    exit;
                } else {
                    $error = 'Credenciales de cliente incorrectas';
                    $defaultEmail = $email;
                    $defaultPassword = $password;
                    $defaultUserType = 'customer'; // Mantener customer
                }
                break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔑 Login CORREGIDO - Mi Tienda Online</title>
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
            max-width: 500px;
            margin: 1rem;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header h1 {
            color: #333;
            font-size: 2.5rem;
            margin: 0 0 0.5rem 0;
        }
        .login-header p {
            color: #666;
            margin: 0;
            font-size: 1.1rem;
        }
        
        /* TABS VISUALES */
        .tab-buttons {
            display: flex;
            margin-bottom: 2rem;
            border-radius: 10px;
            overflow: hidden;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
        }
        .tab-btn {
            flex: 1;
            padding: 1rem;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.9rem;
            color: #6c757d;
        }
        .tab-btn.active {
            background: #667eea;
            color: white;
            transform: scale(1.05);
        }
        .tab-btn:hover:not(.active) {
            background: #e9ecef;
            color: #495057;
        }
        
        /* FORMULARIO VISIBLE CON VALORES */
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
            font-size: 1.1rem;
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
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .login-btn {
            width: 100%;
            padding: 1.2rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        .login-btn:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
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
            font-weight: 500;
        }
        
        /* INFORMACIÓN DE CREDENCIALES */
        .credentials-info {
            background: #e3f2fd;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #1976d2;
        }
        .credentials-info h4 {
            margin: 0 0 0.5rem 0;
            color: #1976d2;
            font-size: 1.1rem;
        }
        .credentials-info p {
            margin: 0.25rem 0;
            font-family: monospace;
            color: #666;
            font-size: 1rem;
        }
        
        /* INDICADOR VISUAL */
        .user-type-indicator {
            background: #fff3cd;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 600;
            color: #856404;
        }
        
        /* DEBUG INFO */
        .debug-info {
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            color: #495057;
            font-family: monospace;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-lock"></i> Login CORREGIDO</h1>
            <p>🔐 Con debug de tipo de usuario</p>
        </div>
        
        <!-- DEBUG INFO -->
        <div class="debug-info">
            <strong>🔍 DEBUG:</strong> Tipo actual: <span id="debug_curent_type"><?php echo $defaultUserType; ?></span> | 
            Email: <span id="debug_current_email"><?php echo $defaultEmail; ?></span>
        </div>
        
        <!-- TABS VISIBLES -->
        <div class="tab-buttons">
            <button class="tab-btn active" onclick="selectUser('admin')" data-type="admin">
                <i class="fas fa-crown"></i> Admin
            </button>
            <button class="tab-btn" onclick="selectUser('employee')" data-type="employee">
                <i class="fas fa-user-tie"></i> Empleado
            </button>
            <button class="tab-btn" onclick="selectUser('customer')" data-type="customer">
                <i class="fas fa-shopping-cart"></i> Cliente
            </button>
        </div>
        
        <!-- INDICADOR VISUAL -->
        <div id="user-type-indicator" class="user-type-indicator">
            👑 ADMINISTRADOR SELECCIONADO
        </div>
        
        <!-- INFORMACIÓN DE CREDENCIALES -->
        <div id="credentials-info" class="credentials-info">
            <h4><i class="fas fa-key"></i> Credenciales:</h4>
            <p id="credentials-text">admin@mitienda.com / 123456</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- FORMULARIO CON VALORES MANTENIDOS -->
        <form method="POST" id="login-form">
            <input type="hidden" name="user_type" id="user_type_hidden" value="<?php echo htmlspecialchars($defaultUserType); ?>">
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> 📧 Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($defaultEmail); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> 🔒 Password:</label>
                <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($defaultPassword); ?>" required>
            </div>
            
            <button type="submit" class="login-btn" onclick="validateBeforeSubmit()">
                <i class="fas fa-sign-in-alt"></i> 🚀 INICIAR SESIÓN
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #dee2e6;">
            <a href="../index.php" style="color: #667eea; text-decoration: none; font-weight: 500;">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
        </div>
    </div>
    
    <script>
        function selectUser(type) {
            console.log('🔧 Cambiando tipo a:', type);
            
            // Remover active de todos los botones
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Agregar active al botón clickeado
            const clickedBtn = event.target;
            clickedBtn.classList.add('active');
            
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const userTypeInput = document.getElementById('user_type_hidden');
            const credentialsText = document.getElementById('credentials-text');
            const indicator = document.getElementById('user-type-indicator');
            const debugType = document.getElementById('debug_current_type');
            const debugEmail = document.getElementById('debug_current_email');
            
            if (type === 'admin') {
                emailInput.value = 'admin@mitienda.com';
                passwordInput.value = '123456';
                userTypeInput.value = 'admin';
                credentialsText.textContent = 'admin@mitienda.com / 123456';
                indicator.textContent = '👑 ADMINISTRADOR SELECCIONADO';
                indicator.style.background = '#fff3cd';
                debugType.textContent = 'admin';
                debugEmail.textContent = 'admin@mitienda.com';
            } else if (type === 'employee') {
                emailInput.value = 'empleado@mitienda.com';
                passwordInput.value = '123456';
                userTypeInput.value = 'employee';
                credentialsText.textContent = 'empleado@mitienda.com / 123456';
                indicator.textContent = '👷 EMPLEADO SELECCIONADO';
                indicator.style.background = '#d1ecf1';
                debugType.textContent = 'employee';
                debugEmail.textContent = 'empleado@mitienda.com';
            } else if (type === 'customer') {
                emailInput.value = 'juan@cliente.com';
                passwordInput.value = '123456';
                userTypeInput.value = 'customer';
                credentialsText.textContent = 'juan@cliente.com / 123456';
                indicator.textContent = '🛒 CLIENTE SELECCIONADO';
                indicator.style.background = '#d4edda';
                debugType.textContent = 'customer';
                debugEmail.textContent = 'juan@cliente.com';
            }
            
            console.log('✅ Tipo actualizado:', userTypeInput.value);
            console.log('✅ Email actualizado:', emailInput.value);
        }
        
        function validateBeforeSubmit() {
            const userType = document.getElementById('user_type_hidden').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            console.log('🚀 ANTES DE ENVIAR:');
            console.log('- Tipo:', userType);
            console.log('- Email:', email);
            console.log('- Password:', password);
            
            // Confirmación visual
            alert(`Enviando login como: ${userType.toUpperCase()}\nEmail: ${email}`);
        }
        
        // Al cargar mantener el tipo correcto activo
        document.addEventListener('DOMContentLoaded', function() {
            const currentType = '<?php echo $defaultUserType; ?>';
            console.log('🚀 CARGANDO LOGIN - Tipo actual:', currentType);
            
            if (currentType !== 'admin') {
                // Simular clic en el tab correcto
                const correctTab = document.querySelector(`[data-type="${currentType}"]`);
                if (correctTab) {
                    correctTab.click();
                }
            }
        });
    </script>
</body>
</html>
