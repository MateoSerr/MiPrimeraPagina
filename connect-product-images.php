<?php
require_once 'config/database.php';

echo "<h1>🖼️ CONECTOR DE IMÁGENES DE PRODUCTOS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.product{border:1px solid #ccc;padding:1rem;margin:0.5rem 0;border-radius:4px;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
.image-info{background:#e7f3ff;padding:1rem;margin:0.5rem 0;border-radius:4px;}
img{max-width:100px;max-height:100px;object-fit:cover;border-radius:8px;}
.links{text-align:center;margin:2rem 0;}
.links a{display:inline-block;background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0 0.5rem;}
</style>";

try {
    $db = getDB();
    
    echo "<h2>📋 PRODUCTOS ACTUALES:</h2>";
    
    // Mapeo de productos a imágenes basado en los nombres
    $productImageMap = [
        // Mapeo por ID y nombre
        1 => 'iphone15pro.jpg',        // iPhone 15 Pro
        2 => 'galaxy-s24.jpg',         // Samsung Galaxy  
        3 => 'macbook-air-m2.jpg',     // MacBook Air
        4 => 'camiseta-basica.jpg',    // Camiseta Basica
        5 => 'pantalon-jeans.jpg',      // Pantalon Jeans
        6 => 'sofa-3plazas.jpg',       // Sofa 3 Plazas
        7 => 'mesa-centro.jpg',        // Mesa de Centro
        8 => 'pelota-futbol.jpg',      // Pelota de Futbol
        9 => 'zapatillas-running.jpg', // Zapatillas Running
        10 => 'libro-php.jpg',         // Libro de Programacion
        11 => 'lego-creator.jpg',      // Lego Creator
        12 => 'barbie-muneca.jpg'      // Muneca Barbie
    ];
    
    // Obtener todos los productos
    $products = $db->query("SELECT id, name, image FROM products ORDER BY id")->fetchAll();
    
    echo "<h2>🔄 CONECTANDO IMÁGENES CON PRODUCTOS...</h2>";
    
    $totalUpdated = 0;
    
    foreach ($products as $product) {
        $productId = $product['id'];
        $productName = $product['name'];
        $currentImage = $product['image'];
        
        if (isset($productImageMap[$productId])) {
            $newImage = $productImageMap[$productId];
            $imagePath = "assets/images/" . $newImage;
            
            // Verificar si la imagen existe
            if (file_exists($imagePath)) {
                // Actualizar la base de datos
                $sql = "UPDATE products SET image = ? WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$newImage, $productId]);
                
                echo "<div class='product'>";
                echo "<h3>✅ {$productName} (ID: {$productId})</h3>";
                echo "<p><strong>Imagen anterior:</strong> " . ($currentImage ?: 'Sin imagen') . "</p>";
                echo "<p><strong>Nueva imagen:</strong> {$newImage}</p>";
                echo "<div class='image-info'>";
                echo "<img src='{$imagePath}' alt='{$productName}'><br>";
                echo "<small>Ruta: {$imagePath}</small>";
                echo "</div>";
                echo "</div>";
                
                $totalUpdated++;
            } else {
                echo "<div class='product' style='background:#f8d7da;'>";
                echo "<h3>❌ {$productName} (ID: {$productId})</h3>";
                echo "<p><strong>Error:</strong> Imagen '{$imagePath}' no encontrada</p>";
                echo "</div>";
            }
        } else {
            echo "<div class='product' style='background:#fff3cd;'>";
            echo "<h3>⚠️ {$productName} (ID: {$productId})</h3>";
            echo "<p><strong>Advertencia:</strong> No hay imagen asignada para este producto</p>";
            echo "</div>";
        }
    }
    
    echo "<div class='success'>";
    echo "<h2>🎉 ¡CONEXIÓN COMPLETADA!</h2>";
    echo "<p><strong>Productos actualizados:</strong> {$totalUpdated} de " . count($products) . "</p>";
    echo "<p><strong>Total imágenes disponibles:</strong> " . count(glob('assets/images/*.jpg')) . "</p>";
    echo "</div>";
    
    echo "<h2>📋 VERIFICACIÓN FINAL:</h2>";
    
    // Mostrar productos después de la actualización
    $products = $db->query("SELECT id, name, image FROM products ORDER BY id")->fetchAll();
    
    foreach ($products as $product) {
        $imagePath = "assets/images/" . $product['image'];
        echo "<div class='product'>";
        echo "<h3>{$product['name']}</h3>";
        echo "<p><strong>ID:</strong> {$product['id']}</p>";
        echo "<p><strong>Imagen:</strong> {$product['image']}</p>";
        if ($product['image'] && file_exists($imagePath)) {
            echo "<img src='{$imagePath}' alt='{$product['name']}'>";
        } else {
            echo "<p style='color:red;'>❌ Imagen no encontrada</p>";
        }
        echo "</div>";
    }
    
    echo "<div class='links'>";
    echo "<h3>🚀 ¡VERIFICA LAS IMÁGENES!</h3>";
    echo "<a href='products.php'>🛍️ VER TODOS LOS PRODUCTOS</a>";
    echo "<a href='index.php'>🏠 PÁGINA PRINCIPAL</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h2>❌ ERROR:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

