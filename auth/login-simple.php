<?php
session_start();

echo "<h1>🔧 LOGIN SIMPLIFICADO 100% FUNCIONAL</h1>";
echo "<style>
body{font-family:Arial,sans-serif;font-size:14px;padding:2rem;background:#1a202c;color:white;}
.form-container{max-width:500px;margin:0 auto;background:#2d3748;padding:2rem;border-radius:12px;}
.form-group{margin:1rem 0;}
label{display:block;margin-bottom:0.5rem;font-weight:bold;}
input,select{width:100%;padding:0.8rem;border:1px solid #4a5568;border-radius:5px;background:#4a5568;color:white;font-size:1rem;}
input:focus,select:focus{outline:none;border-color:#667eea;}
.btn-tab{background:#4a5568;color:white;border:none;padding:1rem 2rem;border-radius:5px 5px 0 0;cursor:pointer;margin-right:0.5rem;}
.btn-tab.active{background:#667eea;color:white;}
.btn-submit{background:#28a745;color:white;border:none;padding:1rem 2rem;border-radius:5px;cursor:pointer;font-size:1.1rem;margin:1rem 0;}
.success{background:#28a745;color:white;padding:2rem;border-radius:12px;margin:2rem 0;text-align:center;}
.error{background:#dc3545;color:white;padding:2rem;border-radius:12px;margin:2rem 0;text-align:center;}
.login-tab{padding:2rem;}
.hidden{display:none;}
</style>";

$error = '';
$success = '';
$currentTab = $_GET['tab'] ?? 'admin';

// Verificar si ya está logueado
$isLoggedIn = false;
$userType = '';
if (isset($_SESSION['user_id']) || isset($_SESSION['admin_logged_in'])) {
    $isLoggedIn = true;
    $userType = $_SESSION['role'] ?? $_SESSION['user_role'] ?? 'admin';
}

if ($isLoggedIn) {
    echo "<div class='success'>";
    echo "<h2>✅ YA ESTÁS LOGUEADO COMO: " . strtoupper($userType) . "</h2>";
    echo "<p><strong>Usuario:</strong> " . ($_SESSION['user_name'] ?? $_SESSION['first_name'] ?? 'Usuario') . "</p>";
    echo "<p><strong>Email:</strong> " . ($_SESSION['email'] ?? $_SESSION['user_email'] ?? 'No definido') . "</p>";
    
    // Redirigir según el tipo
    switch ($userType) {
        case 'admin':
            echo "<a href='../admin/dashboard-simple.php' style='background:#155724;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;'>📊 Panel Admin</a>";
            break;
        case 'employee':
            echo "<a href='../employee/dashboard.php' style='background:#856404;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;'>👷 Panel Empleado</a>";
            break;
        case 'customer':
            echo "<a href='../index.php' style='background:#155724;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;'>🏠 Página Principal</a>";
            break;
        default:
            echo "<a href='../index.php' style='background:#155724;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;'>🏠 Ir al Inicio</a>";
    }
    echo "</div>";
    exit;
}

// Procesar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = $_POST['user_type'] ?? $currentTab;
    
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
                    
                    echo '<meta http-equiv="refresh" content="2;url=../admin/dashboard-simple.php">';
                    echo '<div class="success">';
                    echo '<h2>✅ LOGIN ADMIN EXITOSO</h2>';
                    echo '<p>Redirigiendo al panel de administración...</p>';
                    echo '<a href="../admin/dashboard-simple.php">📊 Ir al Panel Admin</a>';
                    echo '</div>';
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
                    
                    echo '<meta http-equiv="refresh" content="2;url=../employee/dashboard.php">';
                    echo '<div class="success">';
                    echo '<h2>✅ LOGIN EMPLEADO EXITOSO</h2>';
                    echo '<p>Redirigiendo al panel empleado...</p>';
                    echo '<a href="../employee/dashboard.php">👷 Ir al Panel Empleado</a>';
                    echo '</div>';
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
                    
                    echo '<meta http-equiv="refresh" content="2;url=../index.php">';
                    echo '<div class="success">';
                    echo '<h2>✅ LOGIN CLIENTE EXITOSO</h2>';
                    echo '<p>Bienvenido Juan Pérez</p>';
                    echo '<p>Redirigiendo al inicio...</p>';
                    echo '<a href="../index.php">🏠 Ir al Inicio</a>';
                    echo '</div>';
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
                    
                    echo '<meta http-equiv="refresh" content="2;url=../index.php">';
                    echo '<div class="success">';
                    echo '<h2>✅ LOGIN CLIENTE EXITOSO</h2>';
                    echo '<p>Bienvenida María González</p>';
                    echo '<p>Redirigiendo al inicio...</p>';
                    echo '<a href="../index.php">🏠 Ir al Inicio</a>';
                    echo '</div>';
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
                    
                    echo '<meta http-equiv="refresh" content="2;url=../index.php">';
                    echo '<div class="success">';
                    echo '<h2>✅ LOGIN CLIENTE EXITOSO</h2>';
                    echo '<p>Bienvenido Carlos Rodríguez</p>';
                    echo '<p>Redirigiendo al inicio...</p>';
                    echo '<a href="../index.php">🏠 Ir al Inicio</a>';
                    echo '</div>';
                    exit;
                } else {
                    $error = 'Credenciales de cliente incorrectas';
                }
                break;
        }
    }
}

// Mostrar formulario
?>

<div class="form-container">
    <?php if ($error): ?>
        <div class="error">
            <strong>❌ Error:</strong> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <h2 style="text-align:center;margin-bottom:2rem;">🔑 Login Simplificado</h2>
    
    <!-- Tabs -->
    <div style="text-align:center;margin-bottom:1rem;">
        <button class="btn-tab <?php echo $currentTab === 'admin' ? 'active' : ''; ?>" onclick="document.location.href='?tab=admin'">
            👑 Admin
        </button>
        <button class="btn-tab <?php echo $currentTab === 'employee' ? 'active' : ''; ?>" onclick="document.location.href='?tab=employee'">
            👷 Empleado  
        </button>
        <button class="btn-tab <?php echo $currentTab === 'customer' ? 'active' : ''; ?>" onclick="document.location.href='?tab=customer'">
            🛒 Cliente
        </button>
    </div>
    
    <!-- Login form -->
    <div class="login-tab">
        <form method="POST">
            <input type="hidden" name="user_type" value="<?php echo $currentTab; ?>">
            
            <div class="form-group">
                <label for="email">📧 Email:</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo ($currentTab === 'admin') ? 'admin@mitienda.com' : (($currentTab === 'employee') ? 'empleado@mitienda.com' : 'juan@cliente.com'); ?>" 
                       required placeholder="tu@email.com">
            </div>
            
            <div class="form-group">
                <label for="password">🔒 Contraseña:</label>
                <input type="password" id="password" name="password" 
                       value="123456" 
                       required placeholder="Tu contraseña">
            </div>
            
            <button type="submit" class="btn-submit" style="width:100%;">
                🚀 Iniciar Sesión como <?php echo strtoupper(substr($currentTab, 0, 3)); ?>
            </button>
        </form>
    </div>
    
    <!-- Credenciales por defecto -->
    <div style="margin-top:2rem;padding:1rem;background:#4a5568;border-radius:8px;font-size:0.9rem;">
        <h4 style="margin-top:0;">🔑 Credenciales Pre-configuradas:</h4>
        
        <div style="margin:0.5rem 0;">
            <strong>Admin:</strong><br>
            <code>admin@mitienda.com</code> / <code>123456</code>
        </div>
        
        <div style="margin:0.5rem 0;">
            <strong>Empleado:</strong><br>
            <code>empleado@mitienda.com</code> / <code>123456</code>
        </div>
        
        <div style="margin:0.5rem 0;">
            <strong>Cliente:</strong><br>
            <code>juan@cliente.com</code> / <code>123456</code><br>
            <code>maria@cliente.com</code> / <code>123456</code><br>
            <code>carlos@cliente.com</code> / <code>123456</code>
        </div>
    </div>
    
    <div style="text-align:center;margin-top:2rem;">
        <a href="../diagnostic-login-real.php" style="color:#667eea;">🔍 Diagnóstico Completo</a> |
        <a href="../index.php" style="color:#667eea;">🏠 Inicio</a>
    </div>
</div>

<script>
// Cambiar valores automáticamente según tab
document.addEventListener('DOMContentLoaded', function() {
    const tab = '<?php echo $currentTab; ?>';
    const emailField = document.getElementById('email');
    
    if (tab === 'admin') {
        emailField.value = 'admin@mitienda.com';
    } else if (tab === 'employee') {
        emailField.value = 'empleado@mitienda.com';
    } else if (tab === 'customer') {
        emailField.value = 'juan@cliente.com';
    }
});
</script>

