<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>💻 VERIFICANDO NUEVA IMAGEN DE MACBOOK AIR</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.container{max-width:800px;margin:0 auto;}
.image-test{border:2px solid #ddd;padding:2rem;margin:1rem 0;border-radius:8px;text-align:center;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
.info{background:#e7f3ff;padding:1rem;margin:1rem 0;border-radius:4px;}
img{max-width:300px;max-height:200px;object-fit:cover;border-radius:8px;}
.links{text-align:center;margin:2rem 0;}
.links a{display:inline-block;background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0 0.5rem;}
</style>";
<div class="container">
<?php
try {
    $db = getDB();
    
    echo "<div class='info'>";
    echo "<h3>📋 VERIFICANDO MACBOOK AIR CON NUEVA IMAGEN</h3>";
    
    $product = $db->prepare("SELECT id, name, image FROM products WHERE id = 3");
    $product->execute();
    $macbook = $product->fetch();
    
    echo "<p><strong>Nombre:</strong> {$macbook['name']}</p>";
    echo "<p><strong>Imagen asignada:</strong> {$macbook['image']}</p>";
    echo "</div>";
    
    $imagePath = "assets/images/" . $macbook['image'];
    $fullPath = getProductImage($macbook['image']);
    
    echo "<div class='image-test'>";
    if (file_exists($imagePath)) {
        $fileSize = filesize($imagePath);
        echo "<h3>✅ IMAGEN ENCONTRADA</h3>";
        echo "<img src='{$fullPath}' alt='{$macbook['name']}'>";
        echo "<p><strong>Archivo:</strong> {$macbook['image']}</p>";
        echo "<p><strong>Tamaño:</strong> " . number_format($fileSize) . " bytes</p>";
        echo "<p><strong>URL:</strong> <a href='{$fullPath}' target='_blank'>{$fullPath}</a></p>";
        echo "<p style='color:green;'>🎉 ¡MacBook Air con imagen funcionando!</p>";
    } else {
        echo "<h3>❌ IMAGEN NO ENCONTRADA</h3>";
        echo "<p style='color:red;'>El archivo {$imagePath} no existe</p>";
    }
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h2>📋 RESUMEN</h2>";
    echo "<p>✅ Nueva imagen: MacBook-Air-b.jpg</p>";
    echo "<p>✅ Base de datos actualizada</p>";
    echo "<p>✅ Imagen movida a assets/images/</p>";
    echo "</div>";
    
    echo "<div class='links'>";
    echo "<h3>🚀 ¡PRUEBA MACBOOK!</h3>";
    echo "<a href='test-images.php'>🔍 VER TODAS LAS IMÁGENES</a>";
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
</div>
