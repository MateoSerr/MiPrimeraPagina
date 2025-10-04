<?php
// Inicio agresivo del logout - sin iniciar nueva sesión
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

echo "=== LOGOUT ULTIMATE DEBUG ===\n";
echo "Estado ANTES: " . json_encode($_SESSION) . "\n";
echo "Session ID ANTES: " . session_id() . "\n";

// Limpiar COMPLETAMENTE la sesión
$_SESSION = array();

// Borrar todas las cookies relacionadas con sesión
$cookieParams = session_get_cookie_params();
if (ini_get("session.use_cookies")) {
    // Borrar cookie de sesión principal con el nombre personalizado
    setcookie(session_name(), '', 1, $cookieParams["path"], $cookieParams["domain"], $cookieParams["secure"], $cookieParams["httponly"]);
    setcookie('TIENDA_SESSION', '', 1, $cookieParams["path"], $cookieParams["domain"], $cookieParams["secure"], $cookieParams["httponly"]);
}

// Borrar TODAS las cookies que puedan tener datos de usuario
setcookie('user_session', '', 1, '/');
setcookie('admin_session', '', 1, '/');
setcookie('remember_token', '', 1, '/');
setcookie('login_status', '', 1, '/');
setcookie('user_data', '', 1, '/');

// Destruir la sesión
session_destroy();

echo "Estado DESPUÉS: " . json_encode($_SESSION ?? []) . "\n";
echo "Session destroy: " . (session_status() === PHP_SESSION_NONE ? 'DESTROYED' : 'STILL ACTIVE') . "\n";

// Escribir metadatos anti-cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Escribir nueva cookie de sesión vacía para sobrescribir la anterior
session_name("PHPSESSID");
$sessionParams = array(
    'lifetime' => 0,
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
);

// Crear nueva sesión vacía con configuración específica
ini_set('session.cookie_lifetime', 0);
ini_set('session.cookie_path', '/');
ini_set('session.cookie_domain', $_SERVER['HTTP_HOST']);
session_set_cookie_params(0, '/', $_SERVER['HTTP_HOST'], false, true);
session_start();

// Limpiar la nueva sesión también
$_SESSION = array();
session_destroy();

echo "Sesión definitivamente destruida.\n";

// Redireccionar de forma definitiva
header('Location: auth/login.php?logout=complete');
exit;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cerrando Sesión Definitivamente...</title>
    <meta http-equiv="CACHE-CONTROL" content="NO-CACHE">
    <meta http-equiv="PRAGMA" content="NO-CACHE">
    <meta http-equiv="EXPIRES" content="0">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            text-align: center; 
            padding: 50px;
            background: #f0f0f0;
        }
        .logout-message { 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            margin: 20px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="logout-message">
        <h2>🔒 Cerrando Sesión Definitivamente</h2>
        <p>Limpiando todos los datos de sesión y cookies...</p>
        <div id="debug"></div>
        <script>
            // Limpiar TODO del navegador
            if (typeof localStorage !== "undefined") localStorage.clear();
            if (typeof sessionStorage !== "undefined") sessionStorage.clear();
            if (typeof caches !== "undefined") {
                caches.keys().then(names => {
                    names.forEach(name => caches.delete(name));
                });
            }
            
            // Borrar cookies del lado del cliente
            function deleteCookie(name) {
                document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/';
                document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/;domain=' + window.location.hostname;
                document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/;domain=.' + window.location.hostname;
            }
            
            // Borrar cookies conocidas
            deleteCookie('PHPSESSID');
            deleteCookie('TIENDA_SESSION');
            deleteCookie('user_session');
            deleteCookie('admin_session');
            deleteCookie('remember_token');
            deleteCookie('login_status');
            
            // Debug info
            document.getElementById('debug').innerHTML = 
                '<p><strong>Debug del navegador:</strong></p>' +
                '<p>Cookies después de limpiar: ' + document.cookie + '</p>' +
                '<p>Session Storage: ' + JSON.stringify(sessionStorage) + '</p>' +
                '<p>Local Storage: ' + JSON.stringify(localStorage) + '</p>';
            
            // Forzar redirección después de limpiar todo
            setTimeout(function(){
                window.location.replace('auth/login.php?logout=complete');
            }, 2000);
            
            // Redirección de emergencia después de 5 segundos
            setTimeout(function(){
                window.location.replace('auth/login.php?logout=complete');
            }, 5000);
        </script>
        
        <p><strong>Si no te redirige automáticamente:</strong></p>
        <a href="auth/login.php?logout=complete">🔐 Ir al Login</a>
    </div>
</body>
</html>
