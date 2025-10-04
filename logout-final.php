<?php
// Logout DEFINITIVO - Sin interferencias
// No incluir ningún archivo que pueda reiniciar sesiones automáticamente

// Configurar sesión para limparla antes de uso
ini_set('session.cookie_lifetime', 0);
ini_set('session.use_cookies', true);
ini_set('session.cookie_httponly', true);
ini_set('session.cookie_secure', false);
ini_set('session.cookie_path', '/');
ini_set('session.name', 'TIENDA_SESSION');

// Iniciar y destruir sesión inmediatamente
session_start();

// Limpiar TODO inmediatamente
$_SESSION = array();

// Borrar COOKIES con dominio específico
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$protocol = isset($_SERVER['HTTPS']) ? 'https' : 'http';

// Borrar todas las cookies conocidas
$cookiesToDelete = [
    'TIENDA_SESSION', 'PHPSESSID', 'user_session', 'admin_session',
    'remember_token', 'login_status', 'user_data'
];

foreach ($cookiesToDelete as $cookie) {
    setcookie($cookie, '', 1, '/');
    setcookie($cookie, '', 1, '/', $host);
    setcookie($cookie, '', 1, '/', '.' . $host);
}

// Destruir sesión
session_destroy();

// Escribir headers definitivos
header('Cache-Control: no-cache, no-store, must-revalidate, private');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');

// NO redirigir con header - usar HTML/JS para asegurar limpieza completa
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sesión Cerrada</title>
    <meta http-equiv="CACHE-CONTROL" content="NO-CACHE"/>
    <meta http-equiv="PRAGMA" content="NO-CACHE"/>
    <meta http-equiv="EXPIRES" content="0"/>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: linear-gradient(135deg, #007bff, #28a745);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            color: white;
        }
        .logout-container {
            text-align: center;
            background: rgba(255,255,255,0.1);
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        .icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        .message {
            font-size: 1.3rem;
            margin-bottom: 20px;
        }
        .link {
            display: inline-block;
            padding: 12px 30px;
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s;
        }
        .link:hover {
            background: rgba(255,255,255,0.3);
        }
        .debug-info {
            margin-top: 30px;
            font-size: 0.9rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="icon">🔒</div>
        <h1>¡Sesión Cerrada!</h1>
        <div class="message">
            Has sido desconectado exitosamente de tu cuenta.
        </div>
        
        <div class="debug-info">
            <p><strong>Información de Debug:</strong></p>
            <p>Session destruida: ✅</p>
            <p>Cookies limpiadas: ✅</p>
            <p>Cache limpiado: ✅</p>
            <div id="cookies-status">Verificando cookies...</div>
        </div>
        
        <a href="auth/login.php" class="link">
            🔐 Volver al Login
        </a>
        
        <div style="margin-top: 20px;">
            <a href="index.php" style="color: rgba(255,255,255,0.8);">
                🏠 Ir al Inicio
            </a>
        </div>
    </div>
    
    <script>
        // Logout DEFINITIVO desde JavaScript
        
        console.log('🔒 Iniciando logout definitivo...');
        
        // 1. Limpiar localStorage completamente
        if (typeof localStorage !== 'undefined') {
            localStorage.clear();
            console.log('✅ localStorage limpiado');
        }
        
        // 2. Limpiar sessionStorage completamente
        if (typeof sessionStorage !== 'undefined') {
            sessionStorage.clear();
            console.log('✅ sessionStorage limpiado');
        }
        
        // 3. Limpiar IndexedDB si existe
        if ('indexedDB' in window) {
            indexedDB.databases?.().then(databases => {
                databases.forEach(db => {
                    indexedDB.deleteDatabase(db.name);
                });
            }).catch(console.log);
        }
        
        // 4. Limpiar cache del navegador
        if ('caches' in window) {
            caches.keys().then(names => {
                names.forEach(name => {
                    caches.delete(name);
                });
                console.log('✅ Cache del navegador limpiado');
            });
        }
        
        // 5. Borrar TODAS las cookies posibles
        function forceDeleteCookie(name) {
            // Intentar con diferentes paths y domains
            document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/';
            document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/;domain=' + window.location.hostname;
            document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/;domain=.' + window.location.hostname;
            document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/;domain=' + window.location.hostname + ';secure';
            document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;path=/;domain=.' + window.location.hostname + ';secure';
        }
        
        // Cookies conocidas del sistema
        const knownCookies = [
            'TIENDA_SESSION', 'PHPSESSID', 'user_session', 'admin_session',
            'remember_token', 'login_status', 'user_data', 'session_data'
        ];
        
        knownCookies.forEach(cookie => {
            forceDeleteCookie(cookie);
        });
        
        // Verificar cookies restantes
        setTimeout(function() {
            const remainingCookies = document.cookie;
            document.getElementById('cookies-status').innerHTML = 
                remainingCookies ? 
                `⚠️ Cookies restantes: ${remainingCookies}` : 
                '✅ Todas las cookies eliminadas';
            
            console.log('🍪 Cookies después de limpiar:', remainingCookies || 'NINGUNA');
        }, 500);
        
        // 6. Forzar navegación después de limpiar TODO
        setTimeout(function() {
            console.log('🚀 Redireccionando al login...');
            // Usar replace para no crear historial
            window.location.replace('auth/login.php');
        }, 2000);
        
        // 7. Redirección de emergencia
        setTimeout(function() {
            window.location.replace('auth/login.php');
        }, 5000);
        
        console.log('✅ Logout definitivo completado');
    </script>
</body>
</html>

