<?php
session_start();

echo "<h1>🔍 PRUEBA DE TODOS LOS ROLES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 解決;}
.btn{background:#667eea;color:white;padding:1rem 2rem;border-radius:8px;cursor:pointer;border:none;text-decoration:none;display:inline-block;margin:1rem;}
.btn:hover{background:#5a6fd8;}
table{border-collapse:collapse;width:100%;margin:2rem 0;}
th,td{background:#2d3748;padding:1rem;border:1px solid #4a5568;}
th{background:#4a5568;font-weight:600;}
</style>";

echo "<div class='ok'>";
echo "<h3>✅ ADMINISTRADOR FUNCIONANDO:</h3>";
echo "<p><strong>El login de administrador SÍ está funcionando correctamente</strong></p>";
echo "<p>Viste el panel: 🛡️ Panel de Administrador Simplificado</p>";
echo "<p>Esto confirma que el fix funcionó 🎉</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>🔗 PROBAR OTROS ROLES:</h3>";
echo "<a href='auth/login.php' class='btn'>🔑 Probar Login Empleado</a>";
echo "<a href='auth/login.php' class='btn'>🛒 Probar Login Cliente</a>";
echo "</div>";

echo "<table>";
echo "<thead>";
echo "<tr><th>ROL</th><th>EMAIL</th><th>PASSWORD</th><th>DESTINO ESPERADO</th><th>STATUS</th></tr>";
echo "</thead>";
echo "<tbody>";
echo "<tr><td><strong>👑 ADMINISTRADOR</strong></td><td>admin@mitienda.com</td><td>123456</td><td>admin/dashboard-simple.php</td><td style='color:#28a745;'>✅ FUNCIONANDO</td></tr>";
echo "<tr><td><strong>👷 EMPLEADO</strong></td><td>empleado@mitienda.com</td><td>123456</td><td>employee/dashboard-simple.php</td><td style='color:#ffc107;'>🔍 POR PROBAR</td></tr>";
echo "<tr><td><strong>🛒 CLIENTE</strong></td><td>juan@cliente.com</td><td>123456</td><td>index.php (con sesión activa)</td><td style='color:#ffc107;'>🔍 POR PROBAR</td></tr>";
echo "</tbody>";
echo "</table>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div style='background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;'>";
    echo "<h4>📤 RESULTADO DEL TEST:</h4>";
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;'>";
    
    $email = $_POST['test_email'] ?? 'No especificado';
    $password = $_POST['test_password'] ?? 'No especificado';
    $role = $_POST['test_role'] ?? 'No especificado';
    
    echo "Email: " . htmlspecialchars($email) . "\n";
    echo "Password: " . htmlspecialchars($password) . "\n";
    echo "Rol: " . htmlspecialchars($role) . "\n";
    
    // Verificar credenciales
    $loginSuccess = false;
    if ($role === 'admin' && $email === 'admin@mitienda.com' && $password === '123456') {
        echo "✅ CREDENCIALES CORRECTAS PARA ADMIN\n";
        $loginSuccess = true;
    } elseif ($role === 'employee' && $email === 'empleado@mitienda.com' && $password === '123456') {
        echo "✅ CREDENCIALES CORRECTAS PARA EMPLEADO\n";
        $loginSuccess = true;
    } elseif ($role === 'customer' && in_array($email, ['juan@cliente.com', 'maria@cliente.com', 'carlos@cliente.com']) && $password === '123456') {
        echo "✅ CREDENCIALES CORRECTAS PARA CLIENTE\n";
        $loginSuccess = true;
    } else {
        echo "❌ CREDENCIALES INCORRECTAS\n";
    }
    
    echo "</pre>";
    echo "</div>";
}

echo "<div class='warning'>";
echo "<h3>📋 INSTRUCCIONES PARA PROBAR:</h3>";
echo "<ol>";
echo "<li><strong>Login Admin:</strong> ✅ YA FUNCIONA (lo confirmaste)</li>";
echo "<li><strong>Login Empleado:</strong>";
echo "<ul>";
echo "<li>Ve a auth/login.php</li>";
echo "<li>Haz clic en 'Empleado'</li>";
echo "<li>Verifica que los campos cambien a empleado@mitienda.com</li>";
echo "<li>Presiona 'INICIAR SESIÓN'</li>";
echo "<li>Deberías ver el panel de empleado</li>";
echo "</ul>";
echo "</li>";
echo "<li><strong>Login Cliente:</strong>";
echo "<ul>";
echo "<li>Ve a auth/login.php</li>";
echo "<li>Haz clic en 'Cliente'</li>";
echo "<li>Verifica que los campos cambien a juan@cliente.com</li>";
echo "<li>Presiona 'INICIAR SESIÓN'</li>";
echo "<li>Deberías volver al inicio con sesión activa</li>";
echo "</ul>";
echo "</li>";
echo "</ol>";
echo "</div>";

echo "<div style='background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;'>";
echo "<h3>🧪 FORMULARIO DE TEST SIMULTÁNEO:</h3>";
echo "<form method='POST'>";
echo "<div style='display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin:2rem 0;'>";
echo "<div>";
echo "<label>📧 Email: <input type='email' name='test_email' value='admin@mitienda.com'></label>";
echo "</div>";
echo "<div>";
echo "<label>🔒 Password: <input type='password' name='test_password' value='123456'></label>";
echo "</div>";
echo "<div>";
echo "<label>👤 Rol: <select name='test_role'>";
echo "<option value='admin'>Admin</option>";
echo "<option value='employee'>Empleado</option>";
echo "<option value='customer'>Cliente</option>";
echo "</select></label>";
echo "</div>";
echo "</div>";
echo "<button type='submit' style='background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;'>🧪 PROBAR CREDENCIALES</button>";
echo "</form>";
echo "</div>";
?>

