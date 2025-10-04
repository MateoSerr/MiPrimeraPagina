<?php
/**
 * Funciones auxiliares para la tienda online
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Obtener productos destacados
 */
function getFeaturedProducts($limit = 6) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM products WHERE featured = 1 AND status = 'active' LIMIT ?");
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Obtener todos los productos
 */
function getAllProducts($limit = null, $offset = 0) {
    $db = getDB();
    $sql = "SELECT * FROM products WHERE status = 'active'";
    if ($limit) {
        $sql .= " LIMIT ? OFFSET ?";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $db->prepare($sql);
        $stmt->execute();
    }
    return $stmt->fetchAll();
}

/**
 * Obtener producto por ID
 */
function getProductById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Buscar productos
 */
function searchProducts($query, $limit = 20) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM products WHERE (name LIKE ? OR description LIKE ?) AND status = 'active' LIMIT ?");
    $searchTerm = "%$query%";
    $stmt->bindValue(1, $searchTerm, PDO::PARAM_STR);
    $stmt->bindValue(2, $searchTerm, PDO::PARAM_STR);
    $stmt->bindValue(3, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Agregar producto al carrito
 */
function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

/**
 * Obtener carrito
 */
function getCart() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }
    
    $db = getDB();
    $cartItems = [];
    $productIds = array_keys($_SESSION['cart']);
    
    if (!empty($productIds)) {
        $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
        $stmt = $db->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($productIds);
        $products = $stmt->fetchAll();
        
        foreach ($products as $product) {
            $cartItems[] = [
                'product' => $product,
                'quantity' => $_SESSION['cart'][$product['id']]
            ];
        }
    }
    
    return $cartItems;
}

/**
 * Calcular total del carrito
 */
function getCartTotal() {
    $cartItems = getCart();
    $total = 0;
    
    foreach ($cartItems as $item) {
        $total += $item['product']['price'] * $item['quantity'];
    }
    
    return $total;
}

/**
 * Limpiar carrito
 */
function clearCart() {
    $_SESSION['cart'] = [];
}

/**
 * Formatear precio
 */
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

/**
 * Obtener URL de imagen del producto
 */
function getProductImage($image) {
    if (empty($image)) {
        return SITE_URL . '/assets/images/placeholder.svg';
    }
    
    $imagePath = SITE_URL . '/assets/images/' . $image;
    return $imagePath;
}

/**
 * Sanitizar entrada
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validar email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generar token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redirigir con mensaje
 */
function redirectWithMessage($url, $message, $type = 'info') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: $url");
    exit();
}

/**
 * Mostrar mensaje
 */
function displayMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        unset($_SESSION['message'], $_SESSION['message_type']);
        
        $alertClass = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info'
        ][$type] ?? 'alert-info';
        
        return "<div class='alert $alertClass'>$message</div>";
    }
    return '';
}
?>
