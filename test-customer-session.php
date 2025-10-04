<?php
session_start();

echo "<h1>🔍 TEST DE SESIÓN CLIENTE</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.info{background:#2d3748;prompt:2rem;border-radius:8px;margin:2rem 0;}
.success{background:#28a745;padding:2rem;border-radius:12px;margin:2rem 0;}
.error{background:#dc3545;padding:2rem;border-radius:12px;margin:2rem 0;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
</style>";

echo "<div class='info'>";
echo "<h3>📊 CONTENIDO ACTUAL DE \$_SESSION:</h3>";
if (empty($_SESSION)) {
    echo "<p>❌ SESIÓN VACÍA - No hay cliente logueado</p>";
} else {
    echo "<pre style='background:#4a5568;padding:1rem;border-radius:5px;overflow-x:auto;'>";
    print_r($_SESSION);
    echo "</pre>";
}
echo "</div>";

// Verificar si es cliente
$isCustomer = isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
$isLoggedIn = isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'];

echo "<div class='info'>";
echo "<h3>🧪 VERIFICACIÓN DE CLIENTE:</h3>";
echo "<p><strong>role === 'customer':</strong> " . ($isCustomer ? '✅ SÍ' : '❌ NO') . "</p>";
echo "<p><strong>customer_logged_in === true:</strong> " . ($isLoggedIn ? '✅ SÍ' : '❌ NO') . "</p>";
echo "<p><strong>user_id existe:</strong> " . (isset($_SESSION['user_id']) ? '✅ SÍ (' . $_SESSION['user_id'] . ')' : '❌ NO') . "</p>";
echo "</div>";

if ($isCustomer && $isLoggedIn) {
    echo "<div class='success'>";
    echo "<h3>🎉 CLIENTE LOGUEADO CORRECTAMENTE</h3>";
    echo "<p><strong>Nombre:</strong> " . ($_SESSION['first_name'] ?? 'No definido') . " " . ($_SESSION['last_name'] ?? 'No definido') . "</p>";
    echo "<p><strong>Email:</strong> " . ($_SESSION['email'] ?? 'No definido') . "</p>";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "<h3>❌ NO ES CLIENTE LOGUEADO</h3>";
    echo "<p>La sesión del cliente no está funcionando correctamente</p>";
    echo "</div>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create_customer_session') {
    echo "<div class='success'>";
    echo "<h3>🔧 CREANDO SESIÓN CLIENTE...</h3>";
    
    $_SESSION['user_id'] = 100;
    $_SESSION['email'] = 'juan@cliente.com';
    $_SESSION['role'] = 'customer';
    $_SESSION['first_name'] = 'Juan';
    $_SESSION['last_name'] = 'Pérez';
    $_SESSION['customer_logged_in'] = true;
    
    echo "<p>✅ Sesión cliente creada manualmente</p>";
    echo "<p>Recarga la página para verificar</p>";
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>🔧 ACCIONES DISPONIBLES:</h3>";

echo "<form method='POST' style='margin:2rem 0;'>";
echo "<input type='hidden' name='action' value='create_customer_session'>";
echo "<button type='submit' style='background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:8px;cursor:pointer;'>";
echo "🔧 CREAR SESIÓN CLIENTE MANUAL";
echo "</button>";
echo "</form>";

echo "<a href='auth/login.php' class='btn'>🔑 Ir al Login</a>";
echo "<a href='index.php' class='btn'>🏠 Ir al Inicio</a>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📋 CHECK PARA EL INDEX.PHP:</h3>";
echo "<p>El problema puede estar en <code>index.php</code> que no reconoce las variables de sesión</p>";
echo "<p>Necesitamos verificar cómo están definidas las verificaciones en otras páginas</p>";
echo "</div>";
?>

