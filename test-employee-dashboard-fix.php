<?php
session_start();

echo "<h1>👷 DIAGNÓSTICO ESPECÍFICO EMPLEADO DASHBOARD</h1>";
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
pre{background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;overflow-x:auto;}
</style>";

echo "<div class='error'>";
echo "<h3>🚨 PROBLEMA IDENTIFICADO:</h3>";
echo "<p><strong>Ruta específica que falla:</strong> employee/dashboard.php</p>";
echo "<p><strong>Razón:</strong> requireAuth(['employee']) necesita UserManager::getCurrentUser()</p>";
echo "<p><strong>Causa:</strong> Variables de sesión no están siendo reconocidas correctamente</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📊 ESTADO DE SESIÓN ACTUAL:</h3>";
if (empty($_SESSION)) {
    echo "<p>❌ NO HAY SESIÓN ACTIVA</p>";
} else {
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    
    $userId = $_SESSION['user_id'] ?? 'NO TIENE';
    $role = $_SESSION['role'] ?? 'NO TIENE';
    $userRole = $_SESSION['user_role'] ?? 'NO TIENE';
    
    echo "<h4>🧪 VERIFICACIONES NECESARIAS:</h4>";
    echo "<p><strong>user_id:</strong> {$userId}</p>";
    echo "<p><strong>role:</strong> {$role}</p>";
    echo "<p><strong>user_role:</strong> {$userRole}</p>";
    
    $isEmployee = ($role === 'employee' || $userRole === 'employee');
    echo "<p><strong>¿Es empleado?</strong> " . ($isEmployee ? '✅ SÍ' : '❌ NO') . "</p>";
    
    $hasUserId = isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
    echo "<p><strong>¿Tiene user_id válido?</strong> " . ($hasUserId ? '✅ SÍ' : '❌ NO') . "</p>";
}
echo "</div>";

// Procesar creación de sesión empleado completa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create_employee_session') {
    echo "<div class='ok'>";
    echo "<h3>🔧 CREANDO SESIÓN EMPLEADO COMPLETA...</h3>";
    
    // Destruir sesión anterior
    session_destroy();
    session_start();
    
    // Crear TODAS las variables necesarias para empleado
    $_SESSION['user_id'] = 2;
    $_SESSION['email'] = 'empleado@mitienda.com';
    $_SESSION['role'] = 'employee';
    $_SESSION['user_role'] = 'employee';
    $_SESSION['first_name'] = 'Empleado';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['user_name'] = 'Empleado Sistema';
    $_SESSION['username'] = 'empleado';
    $_SESSION['user_email'] = 'empleado@mitienda.com';
    $_SESSION['user_status'] = 'active';
    $_SESSION['employee_logged_in'] = true;
    
    echo "<p>✅ Sesión empleado creada con TODAS las variables</p>";
    echo "<p>✅ user_id: " . $_SESSION['user_id'] . "</p>";
    echo "<p>✅ role: " . $_SESSION['role'] . "</p>";
    echo "<p>✅ user_role: " . $_SESSION['user_role'] . "</p>";
    echo "<h4>📊 VARIABLES CREADAS:</h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    echo "</div>";
}

// Probar acceso directo a dashboard
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'test_dashboard') {
    echo "<div class='test-box'>";
    echo "<h3>🔗 PROBANDO ACCESO A DASHBOARD EMPLOYEE...</h3>";
    
    if (empty($_SESSION)) {
        echo "<p>❌ No hay sesión activa</p>";
    } else {
        $userId = $_SESSION['user_id'] ?? 'NO TIENE';
        $role = $_SESSION['role'] ?? 'NO TIENE';
        
        echo "<p><strong>user_id:</strong> {$userId}</p>";
        echo "<p><strong>role:</strong> {$role}</p>";
        
        if ($role === 'employee' && $userId == 2) {
            echo "<div class='ok'>";
            echo "<h4>✅ VARIABLES CORRECTAS</h4>";
            echo "<p>La sesión tiene las variables necesarias para employee dashboard</p>";
            echo "<p><a href='employee/dashboard.php' target='_blank' style='color:#28a745;font-size:1.2rem;'>🔗 ABRIR EMPLOYEE DASHBOARD</a></p>";
            echo "</div>";
        } else {
            echo "<div class='error'>";
            echo "<h4>❌ VARIABLES INCORRECTAS</h4>";
            echo "<p>role debe ser 'employee' y user_id debe ser 2</p>";
            echo "<p>Actual: role='{$role}', user_id='{$userId}'</p>";
            echo "</div>";
        }
    }
    echo "</div>";
}

echo "<div class='test-box'>";
echo "<h3>🚀 CREAR SESIÓN EMPLEADO COMPLETA:</h3>";
echo "<form method='POST'>";
echo "<input type='hidden' name='action' value='create_employee_session'>";
echo "<button type='submit'>🔧 CREAR SESIÓN EMPLEADO PERFECTA</button>";
echo "</form>";
echo "</div>";

echo "<div class='test-box'>";
echo "<h3>🧪 PROBAR DASHBOARD EMPLEADO:</h3>";
echo "<form method='POST'>";
echo "<input type='hidden' name='action' value='test_dashboard'>";
echo "<button type'aubmit'>🔗 PROBAR ACCESO A DASHBOARD</button>";
echo "</form>";
echo "</div>";

echo "<div class='warning'>";
echo "<h3>🔍 ANÁLISIS DEL PROBLEMA:</h3>";
echo "<p><strong>employee/dashboard.php espera:</strong></p>";
echo "<pre>requireAuth(['employee']) → UserManager::checkAuthentication()</pre>";
echo "<p><strong>UserManager::checkAuthentication() verifica:</strong></p>";
echo "<pre>isset(\$_SESSION['user_id']) && !empty(\$_SESSION['user_id'])</pre>";
echo "<p><strong>UserManager::getCurrentUser() necesita:</strong></p>";
echo "<pre>\$_SESSION['user_id']
\$_SESSION['user_email']
\$_SESSION['user_name']  
\$_SESSION['user_role']
\$_SESSION['user_status']</pre>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📋 INSTRUCCIONES:</h3>";
echo "<ol>";
echo "<li><strong>CREAR SESIÓN:</strong> Usa el botón 'CREAR SESIÓN EMPLEADO PERFECTA'</li>";
echo "<li><strong>VERIFICAR:</strong> Usa 'PROBAR ACCESO A DASHBOARD'</li>";
echo "<li><strong>PROBAR:</strong> Haz clic en el enlace al dashboard</li>";
echo "<li><strong>REPORTAR:</strong> Dime exactamente qué error aparece</li>";
echo "</ol>";
echo "</div>";
?>

