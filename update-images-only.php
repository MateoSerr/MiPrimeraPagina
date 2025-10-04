<?php
require_once 'config/database.php';

echo "<h1>🖼️ Actualizando imágenes en la base de datos...</h1>";

try {
    $db = getDB();
    
    // Actualizaciones directas por ID
    $updates = [
        [1, 'iphone15pro.jpg'],
        [2, 'galaxy-s24.jpg'],
        [3, 'macbook-air-m2.jpg'],
        [4, 'camiseta-basica.jpg'],
        [5, 'pantalon-jeans.jpg'],
        [6, 'sofa-3plazas.jpg'],
        [7, 'mesa-centro.jpg'],
        [8, 'pelota-futbol.jpg'],
        [9, 'zapatillas-running.jpg'],
        [10, 'libro-php.jpg'],
        [11, 'lego-creator.jpg'],
        [12, 'barbie-muneca.jpg']
    ];
    
    $updated = 0;
    foreach ($updates as $update) {
        $id = $update[0];
        $image = $update[1];
        
        $sql = "UPDATE products SET image = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$image, $id]);
        
        if ($stmt->rowCount() > 0) {
            echo "<p>✅ Producto ID {$id}: {$image}</p>";
            $updated++;
        }
    }
    
    echo "<h2>🎉 ¡Actualización completada!</h2>";
    echo "<p>Productos actualizados: {$updated}</p>";
    
    // Verificación final
    echo "<h2>📋 Verificación:</h2>";
    $products = $db->query("SELECT id, name, image FROM products ORDER BY id")->fetchAll();
    
    foreach ($products as $product) {
        echo "<p>ID {$product['id']}: {$product['name']} → {$product['image']}</p>";
    }
    
    echo "<div style='text-align:center;margin:2rem;'>";
    echo "<a href='products.php' style='background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;'>Ver Productos</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<h2>❌ Error:</h2>";
    echo "<p>{$e->getMessage()}</p>";
}
?>

