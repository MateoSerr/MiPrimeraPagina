<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar sesión de admin
if (!isset($_SESSION['admin_logged_in']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $firstName = trim($input['first_name'] ?? '');
    $lastName = trim($input['last_name'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $role = $input['role'] ?? 'customer';
    
    $errors = [];
    
    if (empty($firstName)) $errors[] = 'El nombre es requerido';
    if (empty($lastName)) $errors[] = 'El apellido es requerido';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'El email es requerido y debe ser válido';
    if (empty($password) || strlen($password) < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres';
    if (!in_array($role, ['customer', 'admin', 'store_manager'])) $errors[] = 'Rol inválido';
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
        exit;
    }
    
    $db = getDB();
    
    // Verificar si el email ya existe
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'El email ya está registrado']);
        exit;
    }
    
    // Hash de la contraseña
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insertar usuario
    $stmt = $db->prepare("
        INSERT INTO users (first_name, last_name, email, password, role, status, email_verified, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, 'active', TRUE, NOW(), NOW())
    ");
    
    $stmt->execute([$firstName, $lastName, $email, $hashedPassword, $role]);
    
    $userId = $db->lastInsertId();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Usuario creado exitosamente',
        'user_id' => $userId
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>

