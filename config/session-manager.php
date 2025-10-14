<?php
/**
 * Sistema de Sesiones Unificado para Impresión 3D GDL
 * Maneja todas las sesiones de manera consistente
 */

class SessionManager {
    
    /**
     * Iniciar sesión de manera segura
     */
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            // Configurar parámetros de sesión más seguros
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_secure', 0); // Cambiar a 1 en HTTPS
            ini_set('session.gc_maxlifetime', 7200); // 2 horas
            
            session_start();
            
            // Regenerar ID de sesión para seguridad
            if (!isset($_SESSION['session_regenerated'])) {
                session_regenerate_id(true);
                $_SESSION['session_regenerated'] = true;
            }
        }
    }
    
    /**
     * Verificar si el usuario está autenticado
     */
    public static function isAuthenticated() {
        self::start();
        
        // Verificar que existe user_id y no está vacío
        if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
            return false;
        }
        
        // Verificar que existe role y no está vacío
        if (!isset($_SESSION['role']) || empty($_SESSION['role'])) {
            return false;
        }
        
        // Verificar que la sesión no ha expirado
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 7200)) {
            self::destroy();
            return false;
        }
        
        // Actualizar última actividad
        $_SESSION['last_activity'] = time();
        
        return true;
    }
    
    /**
     * Crear sesión de usuario
     */
    public static function createUserSession($userData) {
        self::start();
        
        // Limpiar sesión anterior
        $_SESSION = array();
        
        // Crear nueva sesión
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['email'] = $userData['email'];
        $_SESSION['role'] = $userData['role'];
        $_SESSION['user_role'] = $userData['role'];
        $_SESSION['first_name'] = $userData['nombre'];
        $_SESSION['last_name'] = $userData['apellido'];
        $_SESSION['user_name'] = $userData['nombre'] . ' ' . $userData['apellido'];
        $_SESSION['user_email'] = $userData['email'];
        $_SESSION['user_status'] = 'active';
        $_SESSION['especialidad'] = $userData['especialidad'] ?? '';
        $_SESSION['last_activity'] = time();
        $_SESSION['session_regenerated'] = true;
        
        // Variables específicas por rol
        switch ($userData['role']) {
            case 'admin':
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_email'] = $userData['email'];
                $_SESSION['username'] = 'admin';
                break;
            case 'cliente':
                $_SESSION['customer_logged_in'] = true;
                break;
        }
        
        // Regenerar ID de sesión
        session_regenerate_id(true);
    }
    
    /**
     * Obtener datos del usuario actual
     */
    public static function getCurrentUser() {
        if (!self::isAuthenticated()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role'],
            'nombre' => $_SESSION['first_name'],
            'apellido' => $_SESSION['last_name'],
            'nombre_completo' => $_SESSION['user_name'],
            'especialidad' => $_SESSION['especialidad'] ?? ''
        ];
    }
    
    /**
     * Verificar si el usuario tiene un rol específico
     */
    public static function hasRole($role) {
        if (!self::isAuthenticated()) {
            return false;
        }
        
        return $_SESSION['role'] === $role;
    }
    
    /**
     * Verificar si el usuario tiene alguno de los roles especificados
     */
    public static function hasAnyRole($roles) {
        if (!self::isAuthenticated()) {
            return false;
        }
        
        return in_array($_SESSION['role'], $roles);
    }
    
    /**
     * Destruir sesión completamente
     */
    public static function destroy() {
        self::start();
        
        // Limpiar variables de sesión
        $_SESSION = array();
        
        // Destruir cookie de sesión
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destruir la sesión
        session_destroy();
        
        // Limpiar cookies adicionales
        setcookie('user_session', '', time() - 3600, '/');
        setcookie('admin_session', '', time() - 3600, '/');
    }
    
    /**
     * Redirigir según el rol del usuario
     */
    public static function redirectByRole() {
        if (!self::isAuthenticated()) {
            header('Location: ../auth/login.php');
            exit;
        }
        
        $role = $_SESSION['role'];
        
        // Determinar la ruta base según desde dónde se llama
        $basePath = '';
        if (strpos($_SERVER['REQUEST_URI'], '/auth/') !== false) {
            $basePath = '../';
        }
        
        switch ($role) {
            case 'admin':
                header('Location: ' . $basePath . 'admin/dashboard.php');
                break;
            case 'impresor':
                header('Location: ' . $basePath . 'impresor/dashboard.php');
                break;
            case 'repartidor':
                header('Location: ' . $basePath . 'repartidor/dashboard.php');
                break;
            case 'cliente':
                header('Location: ' . $basePath . 'cliente/dashboard.php');
                break;
            default:
                header('Location: ' . $basePath . 'index.php');
        }
        exit;
    }
    
    /**
     * Verificar acceso a página según rol
     */
    public static function requireRole($requiredRole) {
        if (!self::isAuthenticated()) {
            header('Location: ../auth/login.php');
            exit;
        }
        
        if ($_SESSION['role'] !== $requiredRole) {
            self::redirectByRole();
        }
    }
    
    /**
     * Verificar acceso a página según múltiples roles
     */
    public static function requireAnyRole($requiredRoles) {
        if (!self::isAuthenticated()) {
            header('Location: ../auth/login.php');
            exit;
        }
        
        if (!in_array($_SESSION['role'], $requiredRoles)) {
            self::redirectByRole();
        }
    }
}

// Función de conveniencia para verificar autenticación
function isLoggedIn() {
    return SessionManager::isAuthenticated();
}

// Función de conveniencia para obtener usuario actual
function getCurrentUser() {
    return SessionManager::getCurrentUser();
}

// Función de conveniencia para verificar rol
function hasRole($role) {
    return SessionManager::hasRole($role);
}
?>
