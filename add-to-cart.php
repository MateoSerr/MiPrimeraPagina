<?php
// Debug: empezar output buffering para capturar errores
ob_start();

try {
    require_once 'config/session.php';
    session_start();
    require_once 'config/database.php';
    require_once 'includes/functions.php';
    
    // Debug: mostrar información básica
    error_log("=== ADD TO CART DEBUG ===");
    error_log("Method: " . $_SERVER['REQUEST_METHOD']);
    error_log("Session ID: " . session_id());
    
} catch (Exception $e) {
    error_log("Error inicial: " . $e->getMessage());
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Error de configuración: ' . $e->getMessage()]);
    exit;
}

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isAjax ?? false) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
        exit;
    } else {
        header('Location: ' . SITE_URL . '/products.php');
        exit();
    }
}

// Detectar si es una petición AJAX
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Debug: información detallada
error_log("POST recibido: " . print_r($_POST, true));
error_log("AJAX Request detected: " . ($isAjax ? 'YES' : 'NO'));
error_log("Headers: " . json_encode(getallheaders()));

// Capturar cualquier output antes del JSON
$output = ob_get_clean();
if (!empty($output)) {
    error_log("Unexpected output: " . $output);
}

// Función para devolver error AJAX
function respondWithError($message) {
    if ($GLOBALS['isAjax']) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $message]);
        exit;
    } else {
        redirectWithMessage('products.php', $message, 'error');
    }
}

// Verificar token CSRF
if (!verifyCSRFToken($_POST['csrf_token'])) {
    respondWithError('Token de seguridad inválido');
}

// Obtener datos del formulario
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

// Validar datos
if ($productId <= 0) {
    respondWithError('ID de producto inválido');
}

if ($quantity <= 0 || $quantity > 99) {
    respondWithError('Cantidad inválida');
}

// Verificar que el producto existe
$product = getProductById($productId);
if (!$product) {
    respondWithError('Producto no encontrado');
}

// Verificar stock disponible
if ($product['stock'] < $quantity) {
    respondWithError('No hay suficiente stock disponible');
}

// Agregar al carrito
addToCart($productId, $quantity);

// Obtener información actualizada del carrito
$cart = getCart();
$cartCount = array_sum($cart);

// Respuesta exitosa
if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Producto agregado al carrito',
        'cart_count' => $cartCount,
        'product_name' => $product['name'],
        'quantity_added' => $quantity
    ]);
    exit;
} else {
    // Redirigir de vuelta con mensaje de éxito para requerimientos normales
    $redirectUrl = isset($_POST['redirect_url']) ? $_POST['redirect_url'] : 'products.php';
    redirectWithMessage($redirectUrl, 'Producto agregado al carrito', 'success');
}
?>
