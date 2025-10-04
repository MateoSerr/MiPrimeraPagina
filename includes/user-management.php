<?php
/**
 * Sistema de gestión de usuarios y autenticación
 */

require_once __DIR__ . '/../config/database.php';

class UserManager {
    
    /**
     * Registro de nuevo usuario
     */
    public static function register($firstName, $lastName, $email, $password, $phone = '', $address = '') {
        try {
            $db = getDB();
            
            // Verificar si el email ya existe
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'El email ya está registrado'];
            }
            
            // Hash de la contraseña
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Generar token de verificación
            $verificationToken = bin2hex(random_bytes(32));
            
            // Insertar usuario
            $stmt = $db->prepare("
                INSERT INTO users (first_name, last_name, email, password, phone, address, role, status, email_verified, email_verification_token, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, 'customer', 'active', FALSE, ?, NOW())
            ");
            
            $stmt->execute([$firstName, $lastName, $email, $hashedPassword, $phone, $address, $verificationToken]);
            
            // Obtener ID del usuario creado
            $userId = $db->lastInsertId();
            
            return [
                'success' => true, 
                'user_id' => $userId,
                'verification_token' => $verificationToken,
                'message' => 'Usuario registrado exitosamente'
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al registrar usuario: ' . $e->getMessage()];
        }
    }
    
    /**
     * Login de usuario
     */
    public static function login($email, $password) {
        try {
            $db = getDB();
            
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Actualizar último login
                $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);
                
                // Crear sesión
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_status'] = $user['status'];
                
                return [
                    'success' => true,
                    'user' => [
                        'id' => $user['id'],
                        'name' => $user['first_name'] . ' ' . $user['last_name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ],
                    'message' => 'Login exitoso'
                ];
            }
            
            return ['success' => false, 'message' => 'Credenciales inválidas'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al iniciar sesión: ' . $e->getMessage()];
        }
    }
    
    /**
     * Verificar sesión autenticada
     */
    public static function checkAuthentication() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Obtener usuario actual
     */
    public static function getCurrentUser() {
        if (!self::checkAuthentication()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['user_email'],
            'name' => $_SESSION['user_name'],
            'role' => $_SESSION['user_role'],
            'status' => $_SESSION['user_status']
        ];
    }
    
    /**
     * Verificar rol de usuario
     */
    public static function hasRole($role) {
        $user = self::getCurrentUser();
        return $user && $user['role'] === $role;
    }
    
    /**
     * Verificar múltiples roles
     */
    public static function hasAnyRole($roles) {
        $user = self::getCurrentUser();
        return $user && in_array($user['role'], $roles);
    }
    
    /**
     * Logout
     */
    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Limpiar variables de sesión
        $_SESSION = array();
        
        // Destruir cookie de sesión
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }
        
        // Destruir la sesión
        session_destroy();
        
        return true;
    }
    
    /**
     * Actualizar perfil de usuario
     */
    public static function updateProfile($userId, $firstName, $lastName, $phone, $address, $city = '', $state = '', $zipCode = '') {
        try {
            $db = getDB();
            
            $stmt = $db->prepare("
                UPDATE users 
                SET first_name = ?, last_name = ?, phone = ?, address = ?, city = ?, state = ?, zip_code = ?, updated_at = NOW()
                WHERE id = ?
            ");
            
            $stmt->execute([$firstName, $lastName, $phone, $address, $city, $state, $zipCode, $userId]);
            
            return ['success' => true, 'message' => 'Perfil actualizado exitosamente'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar perfil: ' . $e->getMessage()];
        }
    }
    
    /**
     * Cambiar contraseña
     */
    public static function changePassword($userId, $currentPassword, $newPassword) {
        try {
            $db = getDB();
            
            // Verificar contraseña actual
            $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if (!$user || !password_verify($currentPassword, $user['password'])) {
                return ['success' => false, 'message' => 'Contraseña actual incorrecta'];
            }
            
            // Actualizar contraseña
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$hashedPassword, $userId]);
            
            return ['success' => true, 'message' => 'Contraseña actualizada exitosamente'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al cambiar contraseña: ' . $e->getMessage()];
        }
    }
    
    /**
     * Obtener usuarios por rol
     */
    public static function getUsersByRole($role) {
        try {
            $db = getDB();
            
            $stmt = $db->prepare("SELECT * FROM users WHERE role = ? AND status = 'active' ORDER BY created_at DESC");
            $stmt->execute([$role]);
            
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            return [];
        }
    }
}

/**
 * Función para redirigir usuarios según su rol
 */
function redirectByRole($role) {
    switch ($role) {
        case 'admin':
            // Redirección corregida - sin header problemático
            echo '<meta http-equiv="refresh" content="0;url=../admin/dashboard.php">';
            echo '<div style="text-align:center;padding:3rem;background:#e8f5e8;border-radius:12px;margin:2rem;">';
            echo '<h2 style="color:#28a745;">✅ Login exitoso como Administrador</h2>';
            echo '<p>Cargando panel de administración...</p>';
            echo '<a href="../admin/dashboard.php" style="background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;">📊 Ir al Dashboard Admin</a>';
            echo '</div>';
            break;
        case 'employee':
            echo '<meta http-equiv="refresh" content="0;url=../employee/dashboard.php">';
            echo '<div style="text-align:center;padding:2rem;background:#fff3cd;border-radius:8px;">';
            echo '<h3 style="color:#856404;">✅ Login como Empleado</h3>';
            echo '<a href="../employee/dashboard.php" style="background:#ffc107;color:#856404;padding:1rem 2rem;text-decoration:none;border-radius:5px;">📊 Panel Empleado</a>';
            echo '</div>';
            break;
        case 'customer':
            echo '<meta http-equiv="refresh" content="0;url=../index.php">';
            echo '<div style="text-align:center;padding:2rem;background:#d4edda;border-radius:8px;">';
            echo '<h3 style="color:#155724;">✅ Bienvenido Cliente</h3>';
            echo '<a href="../index.php" style="background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;">🏠 Ir al Inicio</a>';
            echo '</div>';
            break;
        case 'moderator':
            header('Location: ' . SITE_URL . '/moderator/dashboard.php');
            break;
        default:
            echo '<meta http-equiv="refresh" content="0;url=../index.php">';
            echo '<div style="text-align:center;padding:2rem;background:#fff3cd;border-radius:8px;">';
            echo '<h3 style="color:#856404;">✅ Login exitoso</h3>';
            echo '<a href="../index.php" style="background:#ffc107;color:#856404;padding:1rem 2rem;text-decoration:none;border-radius:5px;">🏠 Ir al Inicio</a>';
            echo '</div>';
    }
    exit;
}

/**
 * Función para verificar acceso por rol
 */
function requireAuth($allowedRoles = []) {
    if (!UserManager::checkAuthentication()) {
        header('Location: ' . SITE_URL . '/auth/login.php');
        exit;
    }
    
    if (!empty($allowedRoles)) {
        $user = UserManager::getCurrentUser();
        if (!in_array($user['role'], $allowedRoles)) {
            header('Location: ' . SITE_URL . '/403.php');
            exit;
        }
    }
}
?>
