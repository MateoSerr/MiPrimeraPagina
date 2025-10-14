<?php
require_once 'config/session-manager.php';

// Destruir sesión usando el nuevo sistema
SessionManager::destroy();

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
