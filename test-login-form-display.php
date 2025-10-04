<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO VISUAL DEL FORMULARIO</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.test-form{background:#4a5568;padding:2rem;border-radius:8px;margin:2rem 0;}
btn{background:#28a745;color:white;padding:1rem 2rem;border-radius:5px;cursor:pointer;border:none;font-size:1rem;}
input{padding:0.8rem;margin:0.5rem;border:1px solid #ccc;border-radius:5px;width:100%;box-sizing:border-box;}
label{display:block;margin-bottom:0.5rem;color:#333;font-weight:500;}
</style>";

echo "<div class='error'>";
echo "<h3>🚨 PROBLEMA IDENTIFICADO:</h3>";
echo "<p><strong>Al hacer clic en 'Iniciar Sesión' no aparece:</strong></p>";
echo "<ul>";
echo "<li>❌ Campos de email</li>";
echo "<li>❌ Campo de contraseña</li>";
echo "<li>❌ Opciones de rol (Admin/Empleado/Cliente)</li>";
echo "</ul>";
echo "<p><strong>Posible causa:</strong> JavaScript malo o HTML roto</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>🔍 VERIFICANDO AUTH/LOGIN.PHP:</h3>";
if (file_exists('auth/login.php')) {
    $content = file_get_contents('auth/login.php');
    
    // Verificar elementos clave
    $hasForm = strpos($content, '<form') !== false;
    $hasEmailInput = strpos($content, 'name=\"email\"') !== false;
    $hasPasswordInput = strpos($content, 'name=\"password\"') !== false;
    $hasUserType = strpos($content, 'name=\"user_type\"') !== false;
    $hasTabs = strpos($content, 'tab-btn') !== false;
    $hasJavaScript = strpos($content, 'selectUser(') !== false;
    
    echo "<p><strong>Formulario&lt;form&gt;:</strong> " . ($hasForm ? '✅ SÍ' : '❌ NO') . "</p>";
    echo "<p><strong>Input email:</strong> " . ($hasEmailInput ? '✅ SÍ' : '❌ NO') . "</p>";
    echo "<p><strong>Input password:</strong> " . ($hasPasswordInput ? '✅ SÍ' : '❌ NO') . "</p>";
    echo "<p><strong>Campo user_type:</strong> " . ($hasUserType ? '✅ SÍ' : '❌ NO') . "</p>";
    echo "<p><strong>Tabs (tab-btn):</strong> " . ($hasTabs ? '✅ SÍ' : '❌ NO') . "</p>";
    echo "<p><strong>JavaScript selectUser:</strong> " . ($hasJavaScript ? '✅ SÍ' : '❌ NO') . "</p>";
    
    if ($hasForm && $hasEmailInput && $hasPasswordInput && $hasUserType && $hasTabs && $hasJavaScript) {
        echo "<p style='color:#28a745;'>✅ TODOS LOS ELEMENTOS ESTÁN PRESENTES</p>";
    } else {
        echo "<p style='color:#dc3545;'>❌ FALTAN ELEMENTOS CRÍTICOS</p>";
    }
} else {
    echo "<p>❌ El archivo auth/login.php NO existe</p>";
}
echo "</div>";

// Mostrar el contenido del formulario visible actual
echo "<div class='test-form'>";
echo "<h3>🧪 FORMULARIO DE PRUEBA VISIBLE:</h3>";
echo "<p><strong>Este formulario SÍ debería mostrar todos los campos:</strong></p>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div class='info'>";
    echo "<h4>📤 DATOS ENVIADOS:</h4>";
    echo "<pre style='background:#f8f9fa;color:#000;padding:1rem;border-radius:5px;'>";
    print_r($_POST);
    echo "</pre>";
    echo "</div>";
}

echo "<form method='POST' style='background:#e3f2fd;padding:2rem;border-radius:8px;color:#000;'>";

echo "<div style='display:flex;gap:1rem;margin-bottom:2rem;'>";
echo "<button type='button' onclick='selectType(this,\"admin\")' class='btn' style='background:#28a745;'>Admin</button>";
echo "<button type='button' onclick='selectType(this,\"employee\")' class='btn' style='background:#ffc107;color:#856404;'>Empleado</button>";
echo "<button type='button' onclick='selectType(this,\"customer\")' class='btn' style='background:#667eea;'>Cliente</button>";
echo "</div>";

echo "<input type='hidden' name='user_type' id='user_type' value='admin'>";

echo "<div style='margin-bottom:1rem;'>";
echo "<label for='test_email'><strong>📧 Email (DEBERÍA APARECER):</strong></label>";
echo "<input type='email' id='test_email' name='email' value='admin@mitienda.com' placeholder='admin@mitienda.com'>";
echo "</div>";

echo "<div style='margin-bottom:1rem;'>";
echo "<label for='test_password'><strong>🔒 Contraseña (DEBERÍA APARECER):</strong></label>";
echo "<input type='password' id='test_password' name='password' value='123456' placeholder='123456'>";
echo "</div>";

echo "<button type='submit' style='background:#dc3545;color:white;padding:1rem 2rem;border:none;border-radius:5px;cursor:pointer;font-size:1.2rem;width:100%;'>";
echo "🚀 PROBAR ESTE FORMULARIO";
echo "</button>";

echo "</form>";
echo "</div>";

// Enlaces para probar diferentes versiones
echo "<div class='warning'>";
echo "<h3>🔗 ENLACES PARA COMPARAR:</h3>";
echo "<div style='display:flex;gap:1rem;flex-wrap:wrap;'>";
echo "<a href='auth/login.php' target='_blank' style='color:#ffc107;text-decoration:none;'>🔍 Login Original (Problemático)</a>";
echo "<a href='auth/login-direct.php' target='_blank' style='color:#667eea;text-decoration:none;'>🔍 Login Direct (Backup)</a>";
echo "<a href='auth/login-simple.php' target='_blank' style='color:#28a745;text-decoration:none;'>🔍 Login Simple</a>";
echo "</div>";
echo "</div>";

?>
<script>
function selectType(button, type) {
    // Remover active de todos los botones
    document.querySelectorAll('button[onclick*="selectType"]').forEach(btn => {
        btn.style.background = btn.style.backgroundColor === 'rgb(40, 167, 69)' ? '#28a745' : 
                             btn.style.backgroundColor === 'rgb(255, 193, 7)' ? '#ffc107' : '#667eea';
    });
    
    // Activar botón clickeado
    button.style.background = '#f8f9fa';
    button.style.color = '#333';
    
    // Cambiar valores según tipo
    const emailInput = document.getElementById('test_email');
    const passwordInput = document.getElementById('test_password'); 
    const userTypeInput = document.getElementById('user_type');
    
    if (type === 'admin') {
        emailInput.value = 'admin@mitienda.com';
        passwordInput.value = '123456';
        userTypeInput.value = 'admin';
    } else if (type === 'employee') {
        emailInput.value = 'empleado@mitienda.com';
        passwordInput.value = '123456';
        userTypeInput.value = 'employee';
    } else if (type === 'customer') {
        emailInput.value = 'juan@cliente.com';
        passwordInput.value = '123456';
        userTypeInput.value = 'customer';
    }
}

// Al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔥 FORMULARIO DE PRUEBA CAR GADO');
    console.log('📧 Campo email:', document.getElementById('test_email'));
    console.log('🔒 Campo password:', document.getElementById('test_password'));
    console.log('👤 Campo user_type:', document.getElementById('user_type'));
});
</script>

<div class='info'>
<h3>📋 INSTRUCCIONES:</h3>
<ol>
<li><strong>COMPARAR:</strong> El formulario de arriba SÍ muestra campos claros</li>
<li><strong>PROBAR:</strong> Usa los botones Admin/Empleado/Cliente</li>
<li><strong>VERIFICAR:</strong> Los campos cambian al hacer clic en botones</li>
<li><strong>COMPARAR CON:</strong> Los enlaces de Login Original</li>
<li><strong>REPORTAR:</strong> Qué diferencia ves entre este y el original</li>
</ol>
</div>

