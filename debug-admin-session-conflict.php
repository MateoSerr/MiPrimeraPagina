<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO DE CONFLICTO ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.ok{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.warning{background:#ffc107;color:#856404;padding:2rem;border-radius:12px;margin:2rem 0;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
</style>";

echo "<div class='info'>";
echo "<h3>📊 CONTENIDO ACTUAL DE \$_SESSION:</h3>";
if (empty($_SESSION)) {
    echo "<p>❌ SESIÓN COMPLETAMENTE VACÍA</p>";
} else {
    echo "<pre style='background:#4a5568;padding:1rem;border-radius:5px;overflow-x:auto;'>";
    print_r($_SESSION);
    echo "</pre>";
}
echo "</div>";

// Verificar ambos tipos de autenticación admin
echo "<div class='info'>";
echo "<h3>🧪 VERIFICACIÓN ADMIN MÚLTIPLE:</h3>";

$method1 = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
$method2 = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$method3 = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
$method4 = isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1;

echo "<p><strong>Método 1 (admin_logged_in):</strong> " . ($method1 ? '✅ TRUE' : '❌ FALSE') . "</p>";
echo "<p><strong>Método 2 (role === admin):</strong> " . ($method2 ? '✅ TRUE' : '❌ FALSE') . "</p>";
echo "<p><strong>Método 3 (user_role === admin):</strong> " . ($method3 ? '✅ TRUE' : '❌ FALSE') . "</p>";
echo "<p><strong>Método 4 (user_id == 1):</strong> " . ($method4 ? '✅ TRUE' : '❌ FALSE') . "</p>";
echo "</div>";

// Detectar qué páginas funcionan y cuáles no
echo "<div class='info'>";
echo "<h3>🔍 PÁGINAS ADMIN DISPONIBLES:</h3>";
echo "<p><strong>Páginas que funcionan sin verificaciones:</strong></p>";
echo "<ul>";
echo "<li><a href='admin/dashboard-minimal.php' style='color:#28a745;'>dashboard-minimal.php</a> ✅</li>";
echo "<li><a href='admin/dashboard-simple.php' style='color:#28a745;'>dashboard-simple.php</a> ✅</li>";
echo "</ul>";

echo "<p><strong>Páginas que PUEDEN pedir login de nuevo:</strong></p>";
echo "<ul>";
echo "<li><a href='admin/products.php' style='color:#ffc107;'>products.php</a> ⚠️</li>";
echo "<li><a href='admin/users.php' style='color:#ffc107;'>users.php</a> ⚠️</li>";
echo "<li><a href='admin/orders.php' style='color:#ffc107;'>orders.php</a> ⚠️</li>";
echo "<li><a href='admin/payments-oxxo.php' style='color:#ffc107;'>payments-oxxo.php</a> ⚠️</li>";
echo "<li><a href='admin/dashboard.php' style='color:#ffc107;'>dashboard.php</a> ⚠️</li>";
echo "</ul>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'fix_admin_session') {
    echo "<div class='ok'>";
    echo "<h3>🔧 CORRIGIENDO SESIÓN ADMIN...</h3>";
    
    // Crear TODAS las variables necesarias para compatibilidad completa
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['username'] = 'admin';
    $_SESSION['user_name'] = 'Administrador Sistema';
    $_SESSION['email'] = 'admin@mitienda.com';
    $_SESSION['user_email'] = 'admin@mitienda.com';
    $_SESSION['user_status'] = 'active';
    
    echo "<p>✅ Sesión admin completa creada/completada</p>";
    echo "</div>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'test_page_access') {
    $page = $_POST['page'] ?? '';
    
    echo "<div class='info'>";
    echo "<h3>📝 RESULTADO DE PRUEBA:</h3>";
    
    if ($page) {
        echo "<p><strong>Probando acceso a:</strong> {$page}</p>";
        echo "<p>🔗 <a href='{$page}' style='color:#38a169;'>Haz clic para probar</a></p>";
        
        if ($page === 'dashboard-minimal.php' || $page === 'dashboard-simple.php') {
            echo "<p style='color:#28a745;'>✅ Este SÍ debería funcionar (sin verificaciones)</p>";
        } else {
            echo "<p style='color:#ffc107;'>⚠️ Este puede pedir login de nuevo si no tiene todas las variables</p>";
        }
    }
    echo "</div>";
}

echo "<div class='warning'>";
echo "<h3>🔧 DIAGNÓSTICO:</h3>";
echo "<p><strong>El problema:</strong> Las páginas admin reales usan verificaciones que tu sesión actual no cumple completamente</p>";
echo "<p><strong>La solución:</strong> Crear sesión admin con TODAS las variables necesarias</p>";
echo "</div>";

echo "<form method='POST' style='margin:2rem 0;text-align:center;'>";
echo "<input type='hidden' name='action' value='fix_admin_session'>";
echo "<button type='submit' style='background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;font-size:1.2rem;'>";
echo "🔧 CORREGIR SESIÓN ADMIN COMPLETA";
echo "</button>";
echo "</form>";

echo "<div class='info'>";
echo "<h3>🧪 PROBAR PÁGINAS ESPECÍFICAS:</h3>";
echo "<p>Después de corregir la sesión, prueba estas páginas:</p>";

echo "<form method='POST' style='margin:2rem 0;'>";
echo "<input type='hidden' name='action' value='test_page_access'>";
echo "Página a probar: <select name='page' style='padding:0.5rem;margin:1rem;'>";
echo "<option value='admin/products.php'>products.php</option>";
echo "<option value='admin/users.php'>users.php</option>";
echo "<option value='admin/orders.php'>orders.php</option>";
echo "<option value='admin/dashboard.php'>dashboard.php</option>";
echo "<option value='admin/payments-oxxo.php'>payments-oxxo.php</option>";
echo "</select>";
echo "<button type='submit' style='background:#ffc107;color:#856404;padding:0.5rem 1rem;border:none;border-radius:5px;cursor:pointer;'>Probar</button>";
echo "</form>";
echo "</div>";
?>

