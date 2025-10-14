<?php
/**
 * Sistema de gestión de usuarios y autenticación CORREGIDO
 * Maneja tanto el sistema antiguo como el nuevo
 */

require_once __DIR__ . '/../config/database.php';

class UserManagerFixed {
    
    /**
     * Verificar autenticación - COMPATIBLE CON AMBOS SISTEMAS
     */
    public static function checkAuthentication() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Sistema nuevo: verificar por user_id
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            return true;
        }
        
        // Sistema admin antiguo: verificar por admin_logged_in
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
            // Transferir al sistema nuevo si no existe
            if (!isset($_SESSION['user_id'])) {
                $_SESSION['user_id'] = 1; // Admin siempre tiene ID 1
                $_SESSION['role'] = 'admin';
                $_SESSION['first_name'] = $_SESSION['first_name'] ?? 'Administrador';
                $_SESSION['last_name'] = $_SESSION['last_name'] ?? 'Sistema';
            }
            return true;
        }
        
        return false;
    }
    
    /**
     * Obtener usuario actual - COMPATIBLE CON AMBOS SISTEMAS
     */
    public static function getCurrentUser() {
        if (!self::checkAuthentication()) {
            return null;
        }
        
        // Si tenemos user_id, usar sistema nuevo
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            try {
                $db = getDB();
                $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
                
                if ($user) {
                    return [
                        'id' => $user['id'],
                        'name' => $user['first_name'] . ' ' . $user['last_name'],
                        'first_name' => $user['first_name'],
                        'last_name' => $user['last_name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ];
                }
            } catch (Exception $e) {
                // En caso de error de BD, usar datos de sesión
            }
        }
        
        // Fallback: usar datos de session directamente
        return [
            'id' => $_SESSION['user_id'] ?? 1,
            'name' => ($_SESSION['first_name'] ?? 'Admin') . ' ' . ($_SESSION['last_name'] ?? 'Usuario'),
            'first_name' => $_SESSION['first_name'] ?? 'Administrador',
            'last_name' => $_SESSION['last_name'] ?? 'Sistema',
            'email' => $_SESSION['admin_email'] ?? $_SESSION['email'] ?? '',
            'role' => $_SESSION['role'] ?? 'admin'
        ];
    }
    
    /**
     * Verificar rol específico
     */
    public static function hasRole($role) {
        $user = self::getCurrentUser();
        return $user && $user['role'] === $role;
    }
}

/**
 * Función de autenticación corregida
 */
function requireAuthFixed($allowedRoles = []) {
    if (!UserManagerFixed::checkAuthentication()) {
        // Detectar si es una página de admin
        $isAdminPage = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
        
        if ($isAdminPage) {
            header('Location: ' . SITE_URL . '/admin/login.php');
        } else {
            header('Location: ' . SITE_URL . '/auth/login.php');
        }
        exit;
    }
    
    if (!empty($allowedRoles)) {
        $user = UserManagerFixed::getCurrentUser();
        if (!in_array($user['role'], $allowedRoles)) {
            header('Location: ' . SITE_URL . '/403.php');
            exit;
        }
    }
}

// Función de compatibilidad para el sistema existente
function requireAuth($allowedRoles = []) {
    requireAuthFixed($allowedRoles);
}

// Función de compatibilidad para obtener usuario actual
function getCurrentUser() {
    return UserManagerFixed::getCurrentUser();
}
?>





