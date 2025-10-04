<?php
require_once 'config/database.php';

echo "<h1>💻 ARREGLANDO IMAGEN DE MACBOOK AIR</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.image-test{border:2px solid #ddd;padding:2rem;margin:1rem 0;border-radius:8px;text-align:center;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
.info{background:#e7f3ff;padding:1rem;margin:1rem 0;border-radius:4px;}
.links{text-align:center;margin:2rem 0;}
.links a{display:inline-block;background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0 0.5rem;}
img{max-width:200px;max-height:200px;object-fit:cover;border-radius:8px;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='info'>";
    echo "<h3>📋 VERIFICANDO MACBOOK AIR (ID: 3)</h3>";
    
    $product = $db->prepare("SELECT id, name, image FROM products WHERE id = 3");
    $product->execute();
    $macbook = $product->fetch();
    
    echo "<p><strong>Nombre:</strong> {$macbook['name']}</p>";
    echo "<p><strong>Imagen actual:</strong> {$macbook['image']}</p>";
    echo "</div>";
    
    // Listar imágenes disponibles para MacBook
    echo "<h2>🖼️ IMÁGENES DISPONIBLES PARA MACBOOK:</h2>";
    
    $imageOptions = [
        'macbook-air-m2.jpg' => 'assets/images/macbook-air-m2.jpg',
        'MacBook-Air.avif' => 'assets/images/MacBook-Air.avif',
        'macbook-air-m2.svg' => 'assets/images/macbook-air-m2.svg'
    ];
    
    foreach ($imageOptions as $fileName => $filePath) {
        echo "<div class='image-test'>";
        echo "<h3>📸 {$fileName}</h3>";
        
        if (file_exists($filePath)) {
            $fileSize = filesize($filePath);
            echo "<p><strong>Tamaño:</strong> {$fileSize} bytes</p>";
            
            if ($fileSize > 1000) { // Más de 1KB
                echo "<img src='{$filePath}' alt='MacBook Air {$fileName}'>";
                echo "<p style='color:green;'>✅ Imagen válida</p>";
                
                // Probar esta imagen
                $testUrl = "http://localhost/TiendaEnLinea-main/" . $filePath;
                echo "<p><strong>URL:</strong> <a href='{$testUrl}' target='_blank'>{$testUrl}</a></p>";
            } else {
                echo "<p style='color:red;'>❌ Archivo muy pequeño ({$fileSize} bytes)</p>";
            }
        } else {
            echo "<p style='color:red;'>❌ Archivo no encontrado</p>";
        }
        echo "</div>";
    }
    
    // Buscar si hay otras imágenes que puedan servir para MacBook
    echo "<h2>🔍 BUSCANDO OTRAS IMÁGENES DISPONIBLES:</h2>";
    
    $allImages = glob('assets/images/*.{jpg,jpeg,png,avif}', GLOB_BRACE);
    echo "<p><strong>Total imágenes en assets/images/:</strong> " . count($allImages) . "</p>";
    
    foreach ($allImages as $image) {
        $fileName = basename($image);
        $fileSize = filesize($image);
        
        if (strpos(strtolower($fileName), 'macbook') !== false || 
            strpos(strtolower($fileName), 'apple') !== false ||
            strpos(strtolower($fileName), 'laptop') !== false) {
            
            echo "<div class='image-test'>";
            echo "<h3>💻 {$fileName}</h3>";
            echo "<p><strong>Tamaño:</strong> {$fileSize} bytes</p>";
            
            if ($fileSize > 1000) {
                echo "<img src='{$image}' alt='{$fileName}'>";
                echo "<p style='color:green;'>✅ Potencial imagen para MacBook</p>";
            }
            echo "</div>";
        }
    }
    
    echo "<div class='success'>";
    echo "<h2>🔧 OPCIONES PARA MACBOOK:</h2>";
    echo "<p>1. <strong>Si tienes otra imagen de MacBook:</strong> Renómbrala a 'macbook-air-m2.jpg'</p>";
    echo "<p>2. <strong>Si prefieres usar el SVG:</strong> Cambiaré la configuración para usar imágenes SVG</p>";
    echo "<p>3. <strong>Usar imagen placeholder:</strong> Temporalmente usar una imagen genérica</p>";
    echo "</div>";
    
    echo "<div class='links'>";
    echo "<h3>🚀 ACCIONES RÁPIDAS:</h3>";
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
