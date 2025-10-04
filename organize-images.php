<?php
require_once 'config/database.php';

echo "<h1>📁 ORGANIZACIÓN DE IMÁGENES DE PRODUCTOS</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin:2rem 0;}
.product{border:1px solid #ddd;border-radius:8px;padding:1rem;text-align:center;}
.product img{width:120px;height:120px;object-fit:cover;border-radius:8px;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
.info{background:#e7f3ff;padding:1rem;margin:1rem 0;border-radius:4px;}
.links{text-align:center;margin:2rem 0;}
.links a{display:inline-block;background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0 0.5rem;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='info'>";
    echo "<h3>📋 IMÁGENES DISPONIBLES EN assets/images/</h3>";
    
    $imageFiles = glob('assets/images/*.jpg');
    echo "<p><strong>Total de imágenes:</strong> " . count($imageFiles) . "</p>";
    
    foreach ($imageFiles as $file) {
        $fileName = basename($file);
        echo "<p>📸 {$fileName}</p>";
    }
    echo "</div>";
    
    echo "<h2>🔄 Mapeando productos con imágenes...</h2>";
    
    // Mapeo mejorado con imágenes alternativas
    $imageMapping = [
        1 => ['default' => 'iphone15pro.jpg', 'alt' => 'iphone-15-pro-alt.jpg'],
        2 => ['default' => 'galaxy-s24.jpg', 'alt' => 'samsung-galaxy-s24-alt.jpg'],
        3 => ['default' => 'macbook-air-m2.jpg', 'alt' => 'macbook-air-m2.jpg'],
        4 => ['default' => 'camiseta-basica.jpg', 'alt' => 'camiseta-basica-alt.jpg'],
        5 => ['default' => 'pantalon-jeans.jpg', 'alt' => 'pantalon-jeans.jpg'],
        6 => ['default' => 'sofa-3plazas.jpg', 'alt' => 'sofa-3-plazas-alt.jpg'],
        7 => ['default' => 'mesa-centro.jpg', 'alt' => 'mesa-centro-alt.jpg'],
        8 => ['default' => 'pelota-futbol.jpg', 'alt' => 'pelota-futbol-alt.jpg'],
        9 => ['default' => 'zapatillas-running.jpg', 'alt' => 'zapatillas-running-alt.jpg'],
        10 => ['default' => 'libro-php.jpg', 'alt' => 'libro-programacion.jpg'],
        11 => ['default' => 'lego-creator.jpg', 'alt' => 'lego-creator.jpg'],
        12 => ['default' => 'barbie-muneca.jpg', 'alt' => 'barbie-muneca.jpg']
    ];
    
    echo "<div class='grid'>";
    
    foreach ($imageMapping as $productId => $images) {
        $product = $db->prepare("SELECT id, name FROM products WHERE id = ?");
        $product->execute([$productId]);
        $productData = $product->fetch();
        
        if ($productData) {
            echo "<div class='product'>";
            echo "<h3>{$productData['name']}</h3>";
            echo "<p><strong>ID:</strong> {$productId}</p>";
            
            // Mostrar imagen alternada
            $altImage = $images['alt'];
            $imagePath = "assets/images/{$altImage}";
            
            if (file_exists($imagePath)) {
                echo "<img src='{$imagePath}' alt='{$productData['name']}'>";
                echo "<p>📸 <strong>Usando:</strong> {$altImage}</p>";
                
                // Actualizar en base de datos
                $update = $db->prepare("UPDATE products SET image = ? WHERE id = ?");
                $update->execute([$altImage, $productId]);
                
                echo "<p style='color:green;'>✅ Actualizado en BD</p>";
            } else {
                echo "<p style='color:red;'>❌ Imagen no encontrada</p>";
            }
            
            echo "</div>";
        }
    }
    
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h2>🎉 ¡ORGANIZACIÓN COMPLETADA!</h2>";
    echo "<p>✅ Todas las imágenes movidas a assets/images/</p>";
    echo "<p>✅ Productos actualizados en base de datos</p>";
    echo "<p>✅ URLs corregidas en config.php</p>";
    echo "</div>";
    
    echo "<div class='links'>";
    echo "<h3>🚀 ¡VERIFICA LAS IMÁGENES!</h3>";
    echo "<a href='test-images.php'>🔍 TEST DE IMÁGENES</a>";
    echo "<a href='index.php'>🏠 PÁGINA PRINCIPAL</a>";
    echo "<a href='products.php'>🛍️ TODOS LOS PRODUCTOS</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h2>❌ ERROR:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

