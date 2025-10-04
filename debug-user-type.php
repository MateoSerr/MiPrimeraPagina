<?php
session_start();

echo "<h1>🔍 DEBUG DEL TIPO DE USUARIO</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
</style>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div class='info'>";
    echo "<h3>🔍 DATOS RECIBIDOS DEL FORMULARIO:</h3>";
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;'>";
    print_r($_POST);
    echo "</pre>";
    echo "</div>";
    
    $userType = $_POST['user_type'] ?? 'NO ENVIADO';
    $email = $_POST['email'] ?? 'NO ENVIADO';
    $password = $_POST['password'] ?? 'NO ENVIADO';
    
    echo "<div class='warning'>";
    echo "<h3>📋 VALORES CLAVE:</h3>";
    echo "<ul>";
    echo "<li><strong>user_type:</strong> '" . htmlspecialchars($userType) . "'</li>";
    echo "<li><strong>email:</strong> '" . htmlspecialchars($email) . "'</li>";
    echo "<li><strong>password:</strong> '" . htmlspecialchars($password) . "'</li>";
    echo "</ul>";
    echo "</div>";
    
    // Procesar según el tipo
    switch ($userType) {
        case 'admin':
            if ($email === 'admin@mitienda.com' && $password === '123456') {
                echo "<div class='ok'>";
                echo "<h3>✅ LOGIN ADMIN CORRECTO</h3>";
                echo "<p>Debería ir a: admin/dashboard-simple.php</p>";
                echo "</div>";
            } else {
                echo "<div class='error'>";
                echo "<h3>❌ CREDENCIALES ADMIN INCORRECTAS</h3>";
                echo "<p>Email recibido: " . htmlspecialchars($email) . "</p>";
                echo "<p>Password recibido: " . htmlspecialchars($password) . "</p>";
                echo "</div>";
            }
            break;
            
        case 'employee':
            if ($email === 'empleado@mitienda.com' && $password === '123456') {
                echo "<div class='ok'>";
                echo "<h3>✅ LOGIN EMPLEADO CORRECTO</h3>";
                echo "<p>Debería ir a: employee/dashboard-simple.php</p>";
                echo "</div>";
            } else {
                echo "<div class='error'>";
                echo "<h3>❌ CREDENCIALES EMPLEADO INCORRECTAS</h3>";
                echo "<p>Email recibido: " . htmlspecialchars($email) . "</p>";
                echo "<p>Password recibido: " . htmlspecialchars($password) . "</p>";
                echo "</div>";
            }
            break;
            
        case 'customer':
            if (in_array($email, ['juan@cliente.com', 'maria@cliente.com', 'carlos@cliente.com']) && $password === '123456') {
                echo "<div class='ok'>";
                echo "<h3>✅ LOGIN CLIENTE CORRECTO</h3>";
                echo "<p>Debería ir a: index.php</p>";
                echo "</div>";
            } else {
                echo "<div class='error'>";
                echo "<h3>❌ CREDENCIALES CLIENTE INCORRECTAS</h3>";
                echo "<p>Email recibido: " . htmlspecialchars($email) . "</p>";
                echo "<p>Password recibido: " . htmlspecialchars($password) . "</p>";
                echo "</div>";
            }
            break;
            
        default:
            echo "<div class='error'>";
            echo "<h3>❌ TIPO DE USUARIO DESCONOCIDO</h3>";
            echo "<p>Tipo recibido: '" . htmlspecialchars($userType) . "'</p>";
            echo "</div>";
    }
} else {
    echo "<div class='warning'>";
    echo "<h3>🚨 PROBLEMA IDENTIFICADO:</h3>";
    echo "<p><strong>Siempre va al administrador independientemente del tab seleccionado</strong></p>";
    echo "<p>Esto indica que:</p>";
    echo "<ul>";
    echo "<li>❌ El campo 'user_type' no se está enviando correctamente</li>";
    echo "<li>❌ Siempre llega como 'admin' por defecto</li>";
    echo "<li>❌ El JavaScript no está cambiando el valor del hidden input</li>";
    echo "</ul>";
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>🧪 FORMULARIO DE PRUEBA:</h3>";

?>

<form method="POST" style="background:#e3f2fd;padding:2rem;border-radius:8px;color:#000;">
<h4>Selecciona tipo de usuario:</h4>
<div style="display:flex;gap:1rem;margin:1rem 0;">
<button type="button" onclick="changeType('admin')" style="background:#667eea;color:white;padding:1rem;border:none;border-radius:8px;cursor:pointer;">👑 Admin</button>
<button type="button" onclick="changeType('employee')" style="background:#ffc107;color:#856404;padding:1rem;border:none;border-radius:8px;cursor:pointer;">👷 Empleado</button>
<button type="button" onclick="changeType('customer')" style="background:#28a745;color:white;padding:1rem;border:none;border-radius:8px;cursor:pointer;">🛒 Cliente</button>
</div>

<input type="hidden" name="user_type" id="user_type_input" value="admin">
<div style="margin:1rem 0;">
<label><strong>📧 Email:</strong></label>
<input type="email" name="email" id="email_input" value="admin@mitienda.com" style="width:100%;padding:0.8rem;margin:0.5rem 0;border:1px solid #ccc;border-radius:5px;">
</div>

<div style="margin:1rem 0;">
<label><strong>🔒 Password:</strong></label>
<input type="password" name="password" id="password_input" value="123456" style="width:100%;padding:0.8rem;margin:0.5rem 0;border:1px solid #ccc;border-radius:5px;">
</div>

<button type="submit" style="background:#dc3545;color:white;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;">
🔍 DEBUGGAR TIPO SELECCIONADO
</button>

</form>

</div>

<script>
function changeType(type) {
    console.log('🔧 Cambiando tipo a:', type);
    
    const userTypeInput = document.getElementById('user_type_input');
    const emailInput = document.getElementById('email_input');
    const passwordInput = document.getElementById('password_input');
    
    userTypeInput.value = type;
    
    if (type === 'admin') {
        emailInput.value = 'admin@mitienda.com';
        passwordInput.value = '123456';
    } else if (type === 'employee') {
        emailInput.value = 'empleado@mitienda.com';
        passwordInput.value = '123456';
    } else if (type === 'customer') {
        emailInput.value = 'juan@cliente.com';
        passwordInput.value = '123456';
    }
    
    console.log('📊 Valores actualizados:');
    console.log('User Type:', userTypeInput.value);
    console.log('Email:', emailInput.value);
    console.log('Password:', passwordInput.value);
}

// Al cargar
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Debug cargado');
    console.log('Campo user_type:', document.getElementById('user_type_input'));
    console.log('Valor inicial:', document.getElementById('user_type_input').value);
});
</script>

<div class="warning">
<h3>📋 INSTRUCCIONES:</h3>
<ol>
<li><strong>Probar tabs:</strong> Haz clic en Admin/Empleado/Cliente arriba</li>
<li><strong>Verificar cambios:</strong> Los campos deben cambiar automáticamente</li>
<li><strong>Enviar formulario:</strong> Click "DEBUGGAR TIPO SELECCIONADO"</li>
<li><strong>Ver resultados:</strong> Debe mostrar qué tipo se envió realmente</li>
</ol>
</div>

<?php
}
?>

