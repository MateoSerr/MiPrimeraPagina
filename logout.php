<?php
// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Limpiar todas las variables de sesión
$_SESSION = array();

// Borrar todas las cookies de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir completamente la sesión
session_destroy();

// Limpiar cookies adicionales si existen
setcookie('user_session', '', time() - 3600, '/');
setcookie('admin_session', '', time() - 3600, '/');

// Redirigir al login con parámetro de logout exitoso
header('Location: auth/login.php?logout=success');

// En caso de que haya cookies o cache que impida la redirección
echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cerrando Sesión...</title>
    <meta http-equiv="CACHE-CONTROL" content="NO-CACHE">
    <meta http-equiv="PRAGMA" content="NO-CACHE">
    <meta http-equiv="EXPIRES" content="0">
</head>
<body>
    <script>
        // Limpiar localStorage y sessionStorage
        localStorage.clear();
        sessionStorage.clear();
        
        // Redirección JavaScript como respaldo
        setTimeout(function(){
            window.location.href = "auth/login.php?logout=success";
        }, 100);
    </script>
    <p>Cerrando sesión...</p>
    <p>Si no se redirige automáticamente, haz clic <a href="auth/login.php?logout=success">aquí</a></p>
</body>
</html>';
exit;
?>
