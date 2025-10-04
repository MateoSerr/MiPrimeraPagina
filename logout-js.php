<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerrando Sesión...</title>
    <meta http-equiv="CACHE-CONTROL" content="NO-CACHE">
    <meta http-equiv="PRAGMA" content="NO-CACHE">
    <meta http-equiv="EXPIRES" content="0">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        
        .logout-container {
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .logout-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            animation: fadeOut 2s forwards;
        }
        
        .logout-text {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        
        .countdown {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ffd700;
        }
        
        .manual-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s;
        }
        
        .manual-link:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        @keyframes fadeOut {
            0% { opacity: 1; }
            100% { opacity: 0; }
        }
    </style>
</head>
<body>
    <?php
    // Limpiar sesión
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION = array();
    
    // Destruir cookies de sesión
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    
    // Limpiar cookies adicionales
    setcookie('user_session', '', time() - 3600, '/');
    setcookie('admin_session', '', time() - 3600, '/');
    ?>
    
    <div class="logout-container">
        <div class="logout-icon">👋</div>
        <div class="logout-text">
            <h2>Sesión Cerrada</h2>
            <p>Te has desconectado exitosamente de tu cuenta.</p>
        </div>
        <div class="countdown" id="countdown">Redirigiendo en 3...</div>
    </div>
    
    <script>
        // Limpiar storage del navegador
        if (typeof(Storage) !== "undefined") {
            localStorage.clear();
            sessionStorage.clear();
        }
        
        // Forzar limpieza completa de datos
        if ('caches' in window) {
            caches.keys().then(function(names) {
                for (let name of names) {
                    caches.delete(name);
                }
            });
        }
        
        // Contador regresivo con redirección
        let countdown = 3;
        const countdownElement = document.getElementById('countdown');
        
        const interval = setInterval(function() {
            countdown--;
            countdownElement.textContent = countdown > 0 ? 
                `Redirigiendo en ${countdown}...` : 
                'Redirigiendo ahora...';
                
            if (countdown <= 0) {
                clearInterval(interval);
                // Forzar navegación al login
                window.location.replace('auth/login.php?logout=success');
            }
        }, 1000);
        
        // Redirección de respaldo después de 5 segundos
        setTimeout(function() {
            window.location.replace('auth/login.php?logout=success');
        }, 5000);
    </script>
    
    <a href="auth/login.php?logout=success" class="manual-link">
        Haz clic aquí si no te redirige automáticamente
    </a>
</body>
</html>

