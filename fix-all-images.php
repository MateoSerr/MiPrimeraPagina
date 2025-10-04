<?php
require_once 'config/database.php';

echo "<h1>🔧 ARREGLANDO TODAS LAS IMÁGENES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.fix-result{border:1px solid #ddd;padding:1rem;margin:1rem 0;border-radius:8px;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
.links{text-align:center;margin:2rem 0;}
.links a{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0 0.5rem;display:inline-block;}
</style>";

try {
    $db = getDB();
    
    echo "<h2>🔄 Corrección automática de imágenes...</h2>";
    
    // Lista de todas las imágenes disponibles con sus productos
    $imageUpdates = [
        [1, 'iPhone 15 Pro', 'iphone-15-pro-alt.jpg'],
        [2, 'Samsung Galaxy', 'samsung-galaxy-s24-alt.jpg'],
        [3, 'MacBook Air', 'MacBook-Air-b.jpg'],
        [4, 'Camiseta Basica', 'camiseta-basica-alt.jpg'],
        [5, 'Pantalo n Jeans', 'pantalon-jeans.jpg'],
        [6, 'Sofa 3 Plazas', 'sofa-3-plazas-alt.jpg'],
        [7, 'Mesa de Centro', 'mesa-centro-alt.jpg'],
        [8, 'Pelota de Futbol', 'pelota-futbol-alt.jpg'],
        [9, 'Zapatillas Running', 'zapatillas-running-alt.jpg'],
        [10, 'Libro de Programacion', 'libro-programacion.jpg'],
        [11, 'Lego Creator', 'lego-creator.jpg'],
        [12, 'Muneca Barbie', 'barbie-muneca.jpg']
    ];
    
    $fixedCount = 0;
    $totalProducts = count($imageUpdates);
    
    foreach ($imageUpdates as $update) {
        $productId = $update[0];
        $productName = $update[1];
        $newImage = $update[2];
        
        $imagePath = "assets/images/" . $newImage;
        
        if (file_exists($imagePath)) {
            // Actualizar en base de datos
            $stmt = $db->prepare("UPDATE products SET image = ? WHERE id = ?");
            $stmt->execute([$newImage, $productId]);
            
            echo "<div class='fix-result'>";
            echo "<h4>✅ {$productName} (ID: {$productId})</h4>";
            echo "<p><strong>Imagen:</strong> {$newImage}</p>";
            echo "<p><strong>URL:</strong> <a href='http://localhost/TiendaEnLinea-main/assets/images/{$newImage}' target='_blank'>Ver imagen</a></p>";
            echo "</div>";
            
            $fixedCount++;
        } else {
            echo "<div class='fix-result' style='background:#f8d7da;'>";
            echo "<h4>❌ {$productName} (ID: {$productId})</h4>";
            echo "<p style='color:red;'>Imagen no encontrada: {$newImage}</p>";
            echo "</div>";
        }
    }
    
    echo "<div class='success'>";
    echo "<h2>🎉 ¡CORRECIÓN COMPLETADA!</h2>";
    echo "<p><strong>Productos corregidos:</strong> {$fixedCount} de {$totalProducts}</p>";
    
    if ($fixedCount === $totalProducts) {
        echo "<p>✅ ¡Todas las imágenes están conectadas correctamente!</p>";
    } else {
        echo "<p>⚠️ Algunas imágenes necesitan atención manual</p>";
    }
    echo "</div>";
    
    // Verificación final
    echo "<h2>📋 VERIFICACIÓN FINAL:</h2>";
    $products = $db->query("SELECT id, name, image FROM products ORDER BY id")->fetchAll();
    
    foreach ($products as $product) {
        echo "<p><strong>{$product['name']}:</strong> {$product['image']}</p>";
    }
    
    echo "<div class='links'>";
    echo "<h3>🚀 PRUEBA LAS IMÁGENES:</h3>";
    echo "<a href='products.php'>🛍️ VER PRODUCTOS</a>";
    echo "<a href='index.php'>🏠 PÁGINA PRINCIPAL</a>";
    echo "<a href='debug-images.php'>🔍 DIAGNÓSTICO COMPLETO</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h2>❌ ERROR:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>
