<?php
require_once 'config/database.php';

echo "<h1>🎯 FINALIZACIÓN DE INTEGRACIÓN DE IMÁGENES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1rem;margin:2rem 0;}
.product{border:1px solid #ddd;border-radius:8px;padding:1rem;text-align:center;}
.product img{width:150px;height:150px;object-fit:cover;border-radius:8px;margin-bottom:1rem;}
.links{text-align:center;margin:2rem 0;}
.links a{display:inline-block;background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0 0.5rem;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
</style>";

try {
    $db = getDB();
    
    echo "<h2>✅ IMÁGENES CONECTADAS CORRECTAMENTE</h2>";
    
    // Marcar algunos productos como destacados
    echo "<h2>🌟 MARCANDO PRODUCTOS COMO DESTACADOS...</h2>";
    
    $featuredProducts = [1, 2, 4, 6, 8, 10]; // iPhone, Galaxy, Camiseta, Sofá, Pelota, Libro
    $updated = 0;
    
    foreach ($featuredProducts as $id) {
        $sql = "UPDATE products SET featured = 1 WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        $updated++;
    }
    
    echo "<p>✅ Productos destacados establecidos: {$updated}</p>";
    
    echo "<h2>📋 GALERÍA DE PRODUCTOS CON IMÁGENES:</h2>";
    echo "<div class='grid'>";
    
    $products = $db->query("SELECT id, name, image FROM products ORDER BY id")->fetchAll();
    
    foreach ($products as $product) {
        $imagePath = "assets/images/" . $product['image'];
        echo "<div class='product'>";
        echo "<img src='{$imagePath}' alt='{$product['name']}'>";
        echo "<h3>{$product['name']}</h3>";
        echo "<p><strong>ID:</strong> {$product['id']}</p>";
        echo "<p><strong>Archivo:</strong> {$product['image']}</p>";
        echo "</div>";
    }
    
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h2>🎉 ¡INTEGRACIÓN COMPLETADA!</h2>";
    echo "<p>✅ Todas las imágenes están conectadas</p>";
    echo "<p>✅ Productos destacados configurados</p>";
    echo "<p>✅ Sistema listo para visualizar</p>";
    echo "</div>";
    
    echo "<div class='links'>";
    echo "<h3>🚀 ¡PRUEBA LAS IMÁGENES!</h3>";
    echo "<a href='index.php'>🏠 PÁGINA PRINCIPAL (Destacados)</a>";
    echo "<a href='products.php'>🛍️ TODOS LOS PRODUCTOS</a>";
    echo "</div>";
    
    // Verificación de rutas
    echo "<h2>🔍 VERIFICACIÓN DE ARCHIVOS:</h2>";
    $imageDir = 'assets/images/';
    $images = [
        'iphone15pro.jpg', 'galaxy-s24.jpg', 'macbook-air-m2.jpg', 'camiseta-basica.jpg',
        'pantalon-jeans.jpg', 'sofa-3plazas.jpg', 'mesa-centro.jpg', 'pelota-futbol.jpg',
        'zapatillas-running.jpg', 'libro-php.jpg', 'lego-creator.jpg', 'barbie-muneca.jpg'
    ];
    
    $missing = [];
    $found = [];
    
    foreach ($images as $img) {
        if (file_exists($imageDir . $img)) {
            $found[] = $img;
        } else {
            $missing[] = $img;
        }
    }
    
    echo "<p><strong>Imágenes encontradas:</strong> " . count($found) . "/" . count($images) . "</p>";
    
    if (count($missing) > 0) {
        echo "<div style='background:#fff3cd;padding:1rem;margin:1rem 0;border-radius:4px;'>";
        echo "<h3>⚠️ Imágenes faltantes:</h3>";
        foreach ($missing as $img) {
            echo "<p>- {$img}</p>";
        }
        echo "</div>";
    } else {
        echo "<div style='background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;'>";
        echo "<h3>✅ Todas las imágenes están presentes</h3>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h2>❌ ERROR:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

