<?php
require_once 'config/database.php';

echo "<h1>🖼️ CONECTANDO IMÁGENES NUEVAS A PRODUCTOS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.image-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin:2rem 0;}
.image-card{border:1px solid #ddd;border-radius:8px;padding:1rem;text-align:center;}
.image-card img{width:150px;height:150px;object-fit:cover;border-radius:8px;margin-bottom:1rem;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
.info{background:#e7f3ff;padding:1rem;margin:1rem 0;border-radius:4px;}
.links{text-align:center;margin:2rem 0;}
.links a{display:inline-block;background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0 0.5rem;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='info'>";
    echo "<h3>📋 IMÁGENES DISPONIBLES PARA CONECTAR</h3>";
    echo "<p>Vamos a conectar las mejores imágenes nuevas a cada producto</p>";
    echo "</div>";
    
    // Mapeo de productos con las imágenes de mejor calidad
    $imageMapping = [
        1 => 'iphone-15-pro-alt.jpg',      // iPhone 15 Pro - Nueva imagen alta calidad
        2 => 'samsung-galaxy-s24-alt.jpg', // Samsung Galaxy - Nueva imagen alta calidad  
        3 => 'MacBook-Air-b.jpg',           // MacBook Air - Nueva imagen alta calidad
        4 => 'camiseta-basica-alt.jpg',    // Camiseta Basica - Nueva imagen alta calidad
        5 => 'pantalon-jeans.jpg',          // Pantalon Jeans - Mantener actual
        6 => 'sofa-3-plazas-alt.jpg',      // Sofa 3 Plazas - Nueva imagen alta calidad
        7 => 'mesa-centro-alt.jpg',        // Mesa de Centro - Nueva imagen alta calidad
        8 => 'pelota-futbol-alt.jpg',      // Pelota de Futbol - Nueva imagen alta calidad
        9 => 'zapatillas-running-alt.jpg', // Zapatillas Running -es Nueva imagen alta calidad
        10 => 'libro-programacion.jpg',    // Libro de Programacion - Nueva imagen alta calidad
        11 => 'lego-creator.jpg',          // Lego Creator - Mantener actual
        12 => 'barbie-muneca.jpg'          // Muneca Barbie - Mantener actual
    ];
    
    echo "<h2>🔄 ACTUALIZANDO IMÁGENES DE PRODUCTOS...</h2>";
    
    $updatedCount = 0;
    $imageShowcase = [];
    
    foreach ($imageMapping as $productId => $imageFile) {
        $imagePath = "assets/images/" . $imageFile;
        
        // Verificar si la imagen existe
        if (file_exists($imagePath)) {
            $fileSize = filesize($imagePath);
            
            // Actualizar en base de datos solo si la imagen es diferente y válida
            $currentImage = $db->prepare("SELECT image FROM products WHERE id = ?");
            $currentImage->execute([$productId]);
            $currentImageData = $currentImage->fetchColumn();
            
            if ($currentImageData !== $imageFile && $fileSize > 1000) { // Solo si es diferente y mayor a 1KB
                $update = $db->prepare("UPDATE products SET image = ? WHERE id = ?");
                $update->execute([$imageFile, $productId]);
                
                echo "<p>✅ Producto ID {$productId}: <strong>{$imageFile}</strong> ({$fileSize} bytes)</p>";
                $updatedCount++;
            } else {
                echo "<p>🔧 Producto ID {$productId}: <strong>{$imageFile}</strong> (ya estaba asignada)</p>";
            }
            
            // Guardar para mostrar
            $productName = $db->prepare("SELECT name FROM products WHERE id = ?");
            $productName->execute([$productId]);
            $productNameData = $productName->fetchColumn();
            
            $imageShowcase[] = [
                'id' => $productId,
                'name' => $productNameData,
                'image' => $imageFile,
                'size' => $fileSize,
                'path' => $imagePath
            ];
            
        } else {
            echo "<p style='color:red;'>❌ Producto ID {$productId}: Imagen '{$imageFile}' no encontrada</p>";
        }
    }
    
    echo "<div class='success'>";
    echo "<h2>🎉 ¡CONEXIÓN COMPLETADA!</h2>";
    echo "<p><strong>Imágenes actualizadas:</strong> {$updatedCount}</p>";
    echo "<p><strong>Total productos:</strong> " . count($imageMapping) . "</p>";
    echo "</div>";
    
    echo "<h2>🖼️ GALERÍA DE PRODUCTOS CON NUEVAS IMÁGENES:</h2>";
    echo "<div class='image-grid'>";
    
    foreach ($imageShowcase as $product) {
        echo "<div class='image-card'>";
        echo "<img src='{$product['path']}' alt='{$product['name']}'>";
        echo "<h3>{$product['name']}</h3>";
        echo "<p><strong>Archivo:</strong> {$product['image']}</p>";
        echo "<p><strong>Tamaño:</strong> " . number_format($product['size']) . " bytes</p>";
        echo "<p><strong>ID:</strong> {$product['id']}</p>";
        echo "</div>";
    }
    
    echo "</div>";
    
    echo "<div class='links'>";
    echo "<h3>🚀 ¡VERIFICA LAS NUEVAS IMÁGENES!</h3>";
    echo "<a href='products.php'>🛍️ TODOS LOS PRODUCTOS</a>";
    echo "<a href='index.php'>🏠 PÁGINA PRINCIPAL</a>";
    echo "<a href='test-images.php'>🔍 TEST COMPLETO</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h2>❌ ERROR:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

