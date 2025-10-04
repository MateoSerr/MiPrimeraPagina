<?php
session_start();

// Verificar si ya está logueado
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
$loggedInAs = '';

// PROCESAMIENTO DIRECTO DE LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'login_admin':
            // Login administrador
            $_SESSION['user_id'] = 1;
            $_SESSION['email'] = 'admin@mitienda.com';
            $_SESSION['role'] = 'admin';
            $_SESSION['user_role'] = 'admin';
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_email'] = 'admin@mitienda.com';
            $_SESSION['first_name'] = 'Administrador';
            $_SESSION['last_name'] = 'Sistema';
            $_SESSION['user_name'] = 'Administrador Sistema';
            $_SESSION['username'] = 'admin';
            $_SESSION['user_email'] = 'admin@mitienda.com';
            $_SESSION['user_status'] = 'active';
            
            $loggedInAs = "ADMINISTRADOR";
            break;
            
        case 'login_employee':
            // Login empleado
            $_SESSION['user_id'] = 2;
            $_SESSION['email'] = 'empleado@mitienda.com';
            $_SESSION['role'] = 'employee';
            $_SESSION['user_role'] = 'employee';
            $_SESSION['first_name'] = 'Empleado';
            $_SESSION['last_name'] = 'Sistema';
            $_SESSION['user_name'] = 'Empleado Sistema';
            $_SESSION['user_email'] = 'empleado@mitienda.com';
            $_SESSION['user_status'] = 'active';
            
            $loggedInAs = "EMPLEADO";
            break;
            
        case 'login_customer':
            // Login cliente
            $_SESSION['user_id'] = 100;
            $_SESSION['email'] = 'juan@cliente.com';
            $_SESSION['role'] = 'customer';
            $_SESSION['user_role'] = 'customer';
            $_SESSION['first_name'] = 'Juan';
            $_SESSION['last_name'] = 'Pérez';
            $_SESSION['user_name'] = 'Juan Pérez';
            $_SESSION['user_email'] = 'juan@cliente.com';
            $_SESSION['user_status'] = 'active';
            $_SESSION['customer_logged_in'] = true;
            
            $loggedInAs = "CLIENTE";
            break;
            
        default:
            $error = 'Acción no válida';
    }
    
    if ($loggedInAs) {
        // Redirección después del login exitoso
        switch ($loggedInAs) {
            case 'ADMINISTRADOR':
                header('Location: ../admin/dashboard-simple.php');
                exit;
            case 'EMPLEADO':
                header('Location: ../employee/dashboard-simple.php');
                exit;
            case 'CLIENTE':
                header('Location: ../index.php');
                exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔑 Login DIRECT - Mi Tienda Online</title>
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
            max-width: 600px;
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
        
        .login-buttons {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .login-btn {
            width: 100%;
            padding: 1.5rem;
            border: none;
            border-radius: 15px;
            font-size: 1.3rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        
        .login-btn-admin {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
        }
        .login-btn-admin:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(220, 53, 69, 0.3);
        }
        
        .login-btn-employee {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: #856404;
        }
        .login-btn-employee:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 193, 7, 0.3);
        }
        
        .login-btn-customer {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: white;
        }
        .login-btn-customer:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.3);
        }
        
        .error-message {
            background:#f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 500;
        }
        
        .info-box {
            background:#e3f2fd;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #1976d2;
        }
        .info-box h4 {
            margin: 0 0 0.5rem 0;
            color: #1976d2;
            font-size: 1.1rem;
        }
        .info-box p {
            margin: 0.25rem 0;
            color: #666;
            font-size: 0.95rem;
        }
        
        .logout-btn {
            display: block;
            width: 100%;
            padding: 1rem;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            text-align: center;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-key"></i> Login DIRECT</h1>
            <p>🚀 SIN TABS - Cada botón va DIRECTAMENTE a su destino</p>
        </div>
        
        <div class="info-box">
            <h4><i class="fas fa-info-circle"></i> Cómo funciona:</h4>
            <p>• <strong>Admin:</strong> Va directo a admin/dashboard-simple.php</p>
            <p>• <strong>Empleado:</strong> Va directo a employee/dashboard-simple.php</p>
            <p>• <strong>Cliente:</strong> Va directo a index.php</p>
            <p>• <strong>Sin JavaScript:</strong> Cada botón envía una acción específica</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- BOTONES DE LOGIN DIRECTO -->
        <div class="login-buttons">
            
            <!-- LOGIN ADMIN -->
            <form method="POST" style="margin:0;">
                <input type="hidden" name="action" value="login_admin">
                <button type="submit" class="login-btn login-btn-admin">
                    <i class="fas fa-crown"></i> 👑 ADMINISTRADOR
                </button>
            </form>
            
            <div style="text-align: center; margin: 1rem 0; font-size: 0.9rem; color: #666;">
                admin@mitienda.com / 123456
            </div>
            
            <!-- LOGIN EMPLEADO -->
            <form method="POST" style="margin:0;">
                <input type="hidden" name="action" value="login_employee">
                <button type="submit" class="login-btn login-btn-employee">
                    <i class="fas fa-user-tie"></i> 👷 EMPLEADO
                </button>
            </form>
            
            <div style="text-align: center; margin: 1rem 0; font-size: 0.9rem; color: #666;">
                empleado@mitienda.com / 123456
            </div>
            
            <!-- LOGIN CLIENTE -->
            <form method="POST" style="margin:0;">
                <input type="hidden" name="action" value="login_customer">
                <button type="submit" class="login-btn login-btn-customer">
                    <i class="fas fa-shopping-cart"></i> 🛒 CLIENTE
                </button>
            </form>
            
            <div style="text-align: center; margin: 1rem 0; font-size: 0.9rem; color: #666;">
                juan@cliente.com / 123456
            </div>
            
        </div>
        
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #dee2e6;">
            <a href="../index.php" style="color: #667eea; text-decoration: none; font-weight: 500;">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
        </div>
    </div>
</body>
</html>

