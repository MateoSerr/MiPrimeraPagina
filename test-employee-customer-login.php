<?php
session_start();

echo "<h1>👷🛒 DIAGNÓSTICO EMPLEADO Y CLIENTE</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.test-box{background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;}
form{background:#4a5568;padding:2rem;border-radius:8px;margin:1rem 0;}
input,button{padding:0.8rem;margin:0.5rem;border:1px solid #ccc;border-radius:5px;}
button{background:#28a745;color:white;border:none;cursor:pointer;}
select{padding:0.5rem;margin:0.5rem;border:1px solid #ccc;border-radius:5px;}
</style>";

// Función para crear sesión y redirigir
function createSessionAndRedirect($type, $email, $password) {
    // Limpiar sesión anterior
    session_destroy();
    session_start();
    
    echo "<div class='test-box'>";
    echo "<h3>🔧 CREANDO SESIÓN {$type}...</h3>";
    echo "<p><strong>Email:</strong> {$email}</p>";
    echo "<p><strong>Contraseña:</strong> {$password}</p>";
    
    switch ($type) {
        case 'employee':
            $_SESSION['user_id'] = 2;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'employee';
            $_SESSION['user_role'] = 'employee';
            $_SESSION['first_name'] = 'Empleado';
            $_SESSION['last_name'] = 'Sistema';
            $_SESSION['user_name'] = 'Empleado Sistema';
            $_SESSION['user_email'] = $email;
            $_SESSION['user_status'] = 'active';
            echo "<p>✅ Variables de sesión empleado creadas</p>";
            echo "<p><a href='employee/dashboard.php' target='_blank' style='color:#28a745;'>🔗 PROBAR EMPLOYEE DASHBOARD</a></p>";
            break;
            
        case 'customer':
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
            echo "<p>✅ Variables de sesión cliente creadas</p>";
            echo "<p><a href='index.php' target='_blank' style='color:#28a745;'>🔗 PROBAR PÁGINA PRINCIPAL</a></p>";
            break;
    }
    
    echo "<h4>📊 VARIABLES DE SESIÓN CREADAS:</h4>";
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;overflow-x:auto;max-height:200px;'>";
    print_r($_SESSION);
    echo "</pre>";
    echo "</div>";
}

// Verificar estado actual
echo "<div class='info'>";
echo "<h3>📊 ESTADO ACTUAL:</h3>";
if (empty($_SESSION)) {
    echo "<p>❌ NO HAY SESIÓN ACTIVA</p>";
} else {
    echo "<h4>Variables actuales:</h4>";
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;overflow-x:auto;max-height:150px;'>";
    print_r($_SESSION);
    echo "</pre>";
}
echo "</div>";

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $testType = $_POST['test_type'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($action === 'test_employee') {
        createSessionAndRedirect('employee', 'empleado@mitienda.com', '123456');
    } elseif ($action === 'test_customer') {
        createSessionAndRedirect('customer', 'juan@cliente.com', '123456');
    } elseif ($action === 'test_custom') {
        if ($testType === 'employee' && $email === 'empleado@mitienda.com' &&($password === '123456')) {
            createSessionAndRedirect('employee', $email, $password);
        } elseif ($testType === 'customer' && in_array($email, ['juan@cliente.com', 'maria@cliente.com', 'carlos@cliente.com']) && $password === '123456') {
            createSessionAndRedirect('customer', $email, $password);
        } else {
            echo "<div class='error'>";
            echo "<h3>❌ CREDENCIALES INCORRECTAS</h3>";
            echo "<p>Para empleado usa: empleado@mitienda.com / 123456</p>";
            echo "<p>Para cliente usa: juan@cliente.com, maria@cliente.com, carlos@cliente.com / 123456</p>";
            echo "</div>";
        }
    }
}

echo "<div class='test-box'>";
echo "<h3>👷 PROBEMOS EMPLEADO PRIMERO:</h3>";
echo "<p><strong>El problema:</strong> Employee dashboard puede requerir verificaciones específicas</p>";
echo "<form method='POST'>";
echo "<input type='hidden' name='action' value='test_employee'>";
echo "<p><strong>Email empleado:</strong> empleado@mitienda.com</p>";
echo "<p><strong>Contraseña:</strong> 123456</p>";
echo "<button type='send'>🚀 CREAR SESIÓN EMPLEADO Y PROBAR</button>";
echo "</form>";
echo "</div>";

echo "<div class='test-box'>";
echo "<h3>🛒 PROBEMOS CLIENTE DESPUÉS:</h3>";
echo "<p><strong>El problema:</strong> Index.php puede no reconocer las variables de cliente</p>";
echo "<form method='POST'>";
echo "<input type='hidden' name='action' value='test_customer'>";
echo "<p><strong>Email cliente:</strong> juan@cliente.com</p>";
echo "<p><strong>Contraseña:</strong> 123456</p>";
echo "<button type='submit'>🚀 CREAR SESIÓN CLIENTE Y PROBAR</button>";
echo "</form>";
echo "</div>";

echo "<div class='warning'>";
echo "<h3>🗝️ PROBAR CREDENCIALES ESPECÍFICAS:</h3>";
echo "<form method='POST'>";
echo "<input type='hidden' name='action' value='test_custom'>";
echo "<label><strong>Tipo:</strong></label><br>";
echo "<select name='test_type'>";
echo "<option value='employee'>Empleado</option>";
echo "<option value='customer'>Cliente</option>";
echo "</select><br>";
echo "<label><strong>Email:</strong></label><br>";
echo "<input type='text' name='email' placeholder='email@ejemplo.com'><br>";
echo "<label><strong>Contraseña:</strong></label><br>";
echo "<input type='password' name='password'><br>";
echo "<button type='submit'>🚀 PROBAR CON ESTAS CREDENCIALES</button>";
echo "</form>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📋 INSTRUCCIONES:</h3>";
echo "<ol>";
echo "<li><strong>PROBEMOS EMPLEADO:</strong> Usa 'CREAR SESIÓN EMPLEADO Y PROBAR'</li>";
echo "<li>Se abrirá el dashboard empleado → Dime qué pasa</li>";
echo "<li><strong>PROBEMOS CLIENTE:</strong> Usa 'CREAR SESIÓN CLIENTE Y PROBAR'</li>";
echo "<li>Se abrirá página principal → Dime qué pasa</li>";
echo "<li>Si alguna falla, también usa las credenciales específicas</li>";
echo "</ol>";
echo "</div>";
?>

