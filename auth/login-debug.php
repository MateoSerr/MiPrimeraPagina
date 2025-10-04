<?php
session_start();
require_once "../config/database.php";
require_once "../includes/functions.php";

echo "<h1>🔍 DIAGNÓSTICO DEL LOGIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.success{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.form{background:#f8f9fa;padding:2rem;border-radius:8px;margin:2rem 0;color:#333;}
</style>";

$error = '';
$success = '';
$currentTab = $_GET['tab'] ?? 'customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div class='success'>";
    echo "<h3>📤 FORMULARIO ENVIADO:</h3>";
    echo "<p><strong>Email:</strong> " . ($_POST['email'] ?? 'NO ENVIADO') . "</p>";
    echo "<p><strong>Password:</strong> " . ($_POST['password'] ?? 'NO ENVIADO') . "</p>";
    echo "<p><strong>User Type:</strong> " . ($_POST['user_type'] ?? 'NO ENVIADO') . "</p>";
    echo "<p><strong>Método:</strong> " . $_SERVER['REQUEST_METHOD'] . "</p>";
    echo "</div>";
    
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = sanitizeInput($_POST['user_type'] ?? 'customer');
    
    if (empty($email) || empty($password)) {
        echo "<div class='error'>";
        echo "<h3>❌ ERROR: CAMPOS VACÍOS</h3>";
        echo "<p>Email vacío: " . (empty($email) ? 'SÍ' : 'NO') . "</p>";
        echo "<p>Password vacío: " . (empty($password) ? 'SÍ' : 'NO') . "</p>";
        echo "</div>";
    } else {
        echo "<div class='success'>";
        echo "<h3>✅ PROCESANDO LOGIN...</h3>";
        echo "<p>Intentando autenticar como: {$userType}</p>";
        
        try {
            $db = getDB();
            
            if ($userType === 'admin') {
                if ($email === 'admin@mitienda.com' && $password === '123456') {
                    echo "<p style='color:#28a745;'>✅ Login admin exitoso!</p>";
                    $_SESSION['user_id'] = 1;
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['role'] = 'admin';
                    
                    echo "<a href='../admin/dashboard-simple.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>📊 Ir al Dashboard Admin</a>";
                } else {
                    echo "<p style='color:#dc3545;'>❌ Credenciales admin incorrectas</p>";
                }
            }
            elseif ($userType === 'employee') {
                if ($email === 'empleado@mitienda.com' && $password === '123456') {
                    echo "<p style='color:#28a745;'>✅ Login empleado exitoso!</p>";
                    $_SESSION['user_id'] = 2;
                    $_SESSION['role'] = 'employee';
                    
                    echo "<a href='../employee/dashboard.php' style='background:#ffc107;color:#856404;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>📊 Ir al Dashboard Empleado</a>";
                } else {
                    echo "<p style='color:#dc3545;'>❌ Credenciales empleado incorrectas</p>";
                }
            }
            else {
                // Cliente desde BD
                $stmt = $db->prepare("SELECT id, first_name, last_name, email, password, role FROM users WHERE email = ? AND status = 'active'");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user && password_verify($password, $user['password'])) {
                    echo "<p style='color:#28a745;'>✅ Login cliente exitoso!</p>";
                    echo "<p>Bienvenido: {$user['first_name']} {$user['last_name']}</p>";
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['customer_logged_in'] = true;
                    
                    echo "<a href='../index.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>🏠 Ir al Inicio</a>";
                } else {
                    echo "<p style='color:#dc3545;'>❌ Credenciales cliente incorrectas</p>";
                }
            }
        } catch (Exception $e) {
            echo "<p style='color:#dc3545;'>❌ Error BD: " . $e->getMessage() . "</p>";
        }
        echo "</div>";
    }
}

// Determinar valores por defecto según pestaña
$defaultEmail = '';
$defaultPassword = '';

switch ($currentTab) {
    case 'admin':
        $defaultEmail = 'admin@mitienda.com';
        $defaultPassword = '123456';
        break;
    case 'employee':
        $defaultEmail = 'empleado@mitienda.com';
        $defaultPassword = '123456';
        break;
    default:
        $defaultEmail = '';
        $defaultPassword = '';
}
?>

<div class="info">
    <h3>🚀 LOGIN DE PRUEBA CON DIAGNÓSTICO</h3>
    <p><strong>Esta versión muestra exacta mente qué pasa cuando haces login</strong></p>
    <p><strong>Tab activo:</strong> <?php echo $currentTab; ?></p>
</div>

<div class="form">
    <form method="POST">
        <input type="hidden" name="user_type" value="<?php echo $currentTab; ?>">
        
        <h3>Seleccionar usuario:</h3>
        <a href="?tab=admin" style="background:#dc3545;color:white;padding:0.5rem 1rem;text-decoration:none;border-radius:5px;margin:0.5rem;">Admin</a>
        <a href="?tab=employee" style="background:#ffc107;color:#856404;padding:0.5rem 1rem;text-decoration:none;border-radius:5px;margin:0.5rem;">Empleado</a>
        <a href="?tab=customer" style="background:#28a745;color:white;padding:0.5rem 1rem;text-decoration:none;border-radius:5px;margin:0.5rem;">Cliente</a>
        
        <div style="margin:2rem 0;">
            <label><strong>Email:</strong></label><br>
            <input type="email" name="email" value="<?php echo $defaultEmail; ?>" required style="width:100%;padding:1rem;border-radius:5px;font-size:1.2rem;">
        </div>
        
        <div style="margin:2rem 0;">
            <label><strong>Contraseña:</strong></label><br>
            <input type="password" name="password" value="<?php echo $defaultPassword; ?>" required style="width:100%;padding:1rem;border-radius:5px;font-size:1.2rem;">
        </div>
        
        <button type="submit" style="background:#667eea;color:white;padding:0.5rem 2rem;border:none;border-radius:5px;font-size:1.2rem;cursor:pointer;width:100%;">
            🔑 INICIAR SESIÓN
        </button>
    </form>
</div>

<div class="info">
    <h3>👥 USUARIOS DE PRUEBA DISPONIBLES:</h3>
    <p><strong>Admin:</strong> admin@mitienda.com / 123456</p>
    <p><strong>Empleado:</strong> empleado@mitienda.com / 123456</p>
    <p><strong>Cliente:</strong> juan@cliente.com / 123456 (si existe en BD)</p>
</div>

<script>
console.log('🔍 Debug login cargado');
document.querySelector('form').addEventListener('submit', function(e) {
    console.log('📤 Formulario enviado');
    console.log('Email:', document.querySelector('input[name="email"]').value);
    console.log('Password:', document.querySelector('input[name="password"]').value);
    console.log('User type:', document.querySelector('input[name="user_type"]').value);
});
</script>

