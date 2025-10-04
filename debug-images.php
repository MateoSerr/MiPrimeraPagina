<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>🔍 DIAGNÓSTICO DE IMÁGENES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.product-test{border:2px solid #ddd;padding:1rem;margin:1rem 0;border-radius:8px;}
.error{background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
.info{background:#e7f3ff;padding:1rem;margin:1rem 0;border-radius:4px;}
img{max-width:200px;max-height:200px;object-fit:cover;border-radius:8px;}
.test-link{background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;display:inline-block;margin:0.5rem;}
</style>";

try {
    echo "<div class='info'>";
    echo "<h3>📋 CONFIGURACIÓN ACTUAL</h3>";
    echo "<p><strong>SITE_URL:</strong> " . SITE_URL . "</p>";
    echo "<p><strong>Directorio de imágenes:</strong> assets/images/</p>";
    echo "</div>";
    
    $db = getDB();
    
    echo "<h2>🖼️ PRUEBA DE CADA PRODUCTO:</h2>";
    
    $products = $db->query("SELECT id, name, image FROM products ORDER BY id")->fetchAll();
    
    foreach ($products as $product) {
        echo "<div class='product-test'>";
        echo "<h3>📦 {$product['name']} (ID: {$product['id']})</h3>";
        
        if (empty($product['image'])) {
            echo "<div class='error'>❌ No tiene imagen asignada en la base de datos</div>";
        } else {
            echo "<p><strong>Imagen en BD:</strong> {$product['image']}</p>";
            
            $localPath = "assets/images/" . $product['image'];
            $webPath = getProductImage($product['image']);
            
            echo "<p><strong>Ruta local:</strong> {$localPath}</p>";
            echo "<p><strong>URL web:</strong> <a href='{$webPath}' target='_blank'>{$webPath}</a></p>";
            
            // Verificar archivo local
            if (file_exists($localPath)) {
                $fileSize = filesize($localPath);
                echo "<p><strong>Tamaño archivo:</strong> " . number_format($fileSize) . " bytes</p>";
                echo "<p style='color:green;'>✅ Archivo existe físicamente</p>";
                
                // Mostrar imagen si es válida
                if ($fileSize > 1000) {
                    echo "<img src='{$webPath}' alt='{$product['name']}'><br>";
                    echo "<a href='{$webPath}' target='_blank' class='test-link'>🔗 Ver imagen completa</a>";
                } else {
                    echo "<p style='color:orange;'>⚠️ Archivo muy pequeño ({$fileSize} bytes)</p>";
                }
                
            } else {
                echo "<div class='error'>❌ Archivo no encontrado: {$localPath}</div>";
                
                // Buscar archivos similares
                $pattern = "assets/images/*" . strtolower(str_replace(' ', '-', $product['name'])) . "*";
                $similarFiles = glob($pattern);
                
                if (!empty($similarFiles)) {
                    echo "<p style='color:orange'>🔍 Archivos similares encontrados:</p>";
                    foreach ($similarFiles as $file) {
                        echo "<p>- {$file}</p>";
                    }
                }
            }
        }
        
        echo "</div>";
    }
    
    echo "<div class='success'>";
    echo "<h3>🚀 ENLACES PARA PROBAR:</h3>";
    echo "<a href='products.php' class='test-link'>🛍️ Página de productos</a>";
    echo "<a href='index.php' class='test-link'>🏠 Página principal</a>";
    echo "<a href='fix-index-gallery.php' class='test-link'>🎠 Galería de prueba</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h2>❌ ERROR DE CONEXIÓN:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

