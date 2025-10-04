<?php
header('Content-Type: application/json');
require_once 'config/session.php';
session_start();

$response = [
    'success' => false,
    'message' => 'Unknown error'
];

try {
    error_log("=== SIMPLE ADD TO CART ===");
    error_log("Method: " . $_SERVER['REQUEST_METHOD']);
    error_log("POST data: " . print_r($_POST, true));
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $response['message'] = 'Método no permitido';
        throw new Exception($response['message']);
    }
    
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
    
    error_log("Product ID: $productId, Quantity: $quantity");
    
    if ($productId <= 0) {
        $response['message'] = 'ID de producto inválido';
        throw new Exception($response['message']);
    }
    
    // Inicializar carrito si no existe
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Agregar producto
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
    
    $cartTotal = array_sum($_SESSION['cart']);
    
    error_log("Carrito actualizado: " . json_encode($_SESSION['cart']));
    error_log("Total productos: $cartTotal");
    
    $response = [
        'success' => true,
        'message' => "Producto $productId agregado al carrito",
        'cart_count' => $cartTotal,
        'session_id' => session_id()
    ];
    
} catch (Exception $e) {
    error_log("ERROR: " . $e->getMessage());
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
