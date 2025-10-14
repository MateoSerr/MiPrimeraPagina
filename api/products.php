<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';
require_once '../includes/functions.php';

try {
    $db = getDB();
    $products = $db->query("SELECT id, name, price, image, short_description FROM products WHERE status = 'active' ORDER BY id")->fetchAll();
    
    // Convertir precios a formato string y limpiar datos
    foreach ($products as &$product) {
        $product['price'] = '$' . number_format($product['price'], 2);
        $product['image_url'] = SITE_URL . '/assets/images/' . $product['image'];
        
        // Limpiar descripción si es muy larga
        if (isset($product['short_description']) && strlen($product['short_description']) > 100) {
            $product['short_description'] = substr(strip_tags($product['short_description']), 0, 100) . '...';
        }
    }
    
    echo json_encode([
        'success' => true,
        'count' => count($products),
        'products' => $products
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'products' => []
    ]);
}
?>





