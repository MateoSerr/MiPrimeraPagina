<?php
session_start();

echo "<h1>🔍 TEST EXACTO DE REDIRECCIÓN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.btn{background:#667eea;color:white;padding:1rem 2rem;border-radius:8px;cursor:pointer;border:none;text-decoration:none;display:inline-block;margin:1rem;}
.btn:hover{background:#5a6fd8;}
</style>";

echo "<div class='error'>";
echo "<h3>🚨 PROBLEMA REPORTADO:</h3>";
echo "<p><strong>'Cuando pongo iniciar sesión me manda al panel de administrador simplificado'</strong></p>";
echo "<p>Esto significa que INDEPENDIENTEMENTE del tab que selecciones (Admin/Empleado/Cliente), SIEMPRE vas al admin.</p>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div class='info'>";
    echo "<h3>📤 DATOS RECIBIDOS:</h3>";
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;'>";
    echo "POST['user_type'] = '" . ($_POST['user_type'] ?? 'NO ENVIADO') . "'\n";
    echo "POST['email'] = '" . ($_POST['email'] ?? 'NO ENVIADO') . "'\n";
    echo "POST['password'] = '" . ($_POST['password'] ?? 'NO ENVIADO') . "'\n";
    echo "</pre>";
    echo "</div>";
    
    $userType = $_POST['user_type'] ?? 'NO_ENVIADO';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<div class='warning'>";
    echo "<h3>🔍 ANÁLISIS:</h3>";
    
    if ($userType === 'NO_ENVIADO') {
        echo "<p>❌ <strong>PROBLEMA:</strong> user_type no se está enviando</p>";
    } elseif ($userType === 'admin') {
        echo "<p>⚠️ <strong>DETECTADO:</strong> Se está enviando como 'admin'</p>";
        echo "<p>👉 Esto causa que siempre vaya al panel administrativo</p>";
    } else {
        echo "<p>✅ <strong>CORRECTO:</strong> Se está enviando como '$userType'</p>";
    }
    
    if ($userType === 'employee' && $email === 'empleado@mitienda.com' && $password === '123456') {
        echo "<p>✅ Credenciales employee correctas - DEBERÍA ir a employee/dashboard-simple.php</p>";
    } elseif ($userType === 'customer' && $email === 'juan@cliente.com' && $password === '123456') {
        echo "<p>✅ Credenciales customer correctas - DEBERÍA ir a index.php</p>";
    } elseif ($userType === 'admin' && $email === 'admin@mitienda.com' && $password === '123456') {
        echo "<p>✅ Credenciales admin correctas - DEBERÍA ir a admin/dashboard-simple.php</p>";
    } else {
        echo "<p>❌ Credenciales incorrectas para el tipo '$userType'</p>";
    }
    
    echo "</div>";
    
    if ($userType === 'employee' && $email === 'empleado@mitienda.com' && $password === '123456') {
        // Simular login empleado
        $_SESSION['user_id'] = 2;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = 'employee';
        $_SESSION['user_role'] = 'employee';
        $_SESSION['first_name'] = 'Empleado';
        $_SESSION['last_name'] = 'Sistema';
        $_SESSION['user_name'] = 'Empleado Sistema';
        $_SESSION['user_email'] = $email;
        $_SESSION['user_status'] = 'active';
        
        echo "<div class='ok'>";
        echo "<h3>🚀 SIMULANDO REDIRECCIÓN EMPLEADO...</h3>";
        echo "<p>Redirecting to: <a href='employee/dashboard-simple.php' style='color:#28a745;'>employee/dashboard-simple.php</a></p>";
        echo "</div>";
        
        echo "<script>setTimeout(function(){ window.location.href = 'employee/dashboard-simple.php'; }, 2000);</script>";
    } elseif ($userType === 'customer' && $email === 'juan@cliente.com' && $password === '123456') {
        // Simular login cliente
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
        
        echo "<div class='ok'>";
        echo "<h3>🚀 SIMULANDO REDIRECCIÓN CLIENTE...</h3>";
        echo "<p>Redirecting to: <a href='index.php' style='color:#28a745;'>index.php</a></p>";
        echo "</div>";
        
        echo "<script>setTimeout(function(){ window.location.href = 'סex.php'; }, 2000);</script>";
    }
}

echo "<div class='warning'>";
echo "<h3>🧪 FORMULARIO DIRECTO SIN TABS:</h3>";
echo "<p><strong>Este formulario SIMULA el comportamiento sin JavaScript de tabs:</strong></p>";
?>
<form method="POST" style="background:#e3f2fd;padding:2rem;border-radius:8px;color:#000;">
<h4>📋 PRUEBA EMPLEADO:</h4>
<input type="hidden" name="user_type" value="employee">
<input type="email" name="email" value="empreado@mitienda.com" style="width:100%;padding:0.8rem;margin:0.5rem 0;border:1px solid #ccc;border-radius:5px;">
<input type="password" name="password" value="123456" style="width:100%;padding:0.8rem;margin:0.5rem 0;border:1px solid #ccc;border-radius:5px;">
<button type="submit" style="background:#ffc107;color:#856404;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;">
👷 PROBAR EMPLEADO
</button>
</form>

<form method="POST" style="background:#e3f2fd;padding:2rem;border-radius:8px;color:#000;margin-top:1rem;">
<h4>🛒 PRUEBA CLIENTE:</h4>
<input type="hidden" name="user_type" value="customer">
<input type="email" name="email" value="juan@cliente.com" style="width:100%;padding:0.8rem;margin:0.5rem 0;border:1px solid #ccc;border-radius:5px;">
<input type="password" name="password" value="123456" style="width:100%;padding:0.8rem;margin:0.5rem 0;border:1px solid #ccc;border-radius:5px;">
<button type="submit" style="background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;">
🛒 PROBAR CLIENTE
</button>
</form>

</div>

<div class="info">
<h3>📊 DIAGNÓSTICO:</h3>
<ol>
<li><strong>Si los formularios de arriba funcionan:</strong> El problema está en el JavaScript de los tabs</li>
<li><strong>Si los formularios tampoco funcionan:</strong> El problema está en la lógica PHP</li>
<li><strong>Si 'user_type' aparece como 'NO_ENVIADO':</strong> El campo hidden no existe</li>
<li><strong>Si 'user_type' siempre es 'admin':</strong> JavaScript no actualiza el hidden input</li>
</ol>
</div>

