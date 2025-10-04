<?php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Verificación URLs</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .test-section { border: 2px solid #ddd; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .broken { border-color: red; background: #ffebee; }
        .working { border-color: green; background: #e8f5e8; }
        img { max-width: 150px; max-height: 150px; margin: 10px; border: 1px solid #ccc; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>🔍 Verificación de URLs de Imágenes</h1>";

try {
    require_once 'config/database.php';
    require_once 'includes/functions.php';
    
    echo "<div class='test-section'>";
    echo "<h2>⚙️ Configuración</h2>";
    echo "<p><strong>SITE_URL:</strong> " . SITE_URL . "</p>";
    echo "<p><strong>Directorio:</strong> " . __DIR__ . "</p>";
    echo "</div>";
    
    $db = getDB();
    $products = $db->query("SELECT id, name, image FROM products ORDER BY id LIMIT 6")->fetchAll();
    
    foreach ($products as $product) {
        echo "<div class='test-section'>";
        echo "<h2>{$product['name']} (ID: {$product['id']})</h2>";
        
        $imageFile = $product['image'];
        $localPath = "assets/images/{$imageFile}";
        $webPath = SITE_URL . "/assets/images/{$imageFile}";
        $webPathAlt = "http://localhost/TiendaEnLinea-main/assets/images/{$imageFile}";
        
        echo "<p><strong>Archivo:</strong> {$imageFile}</p>";
        echo "<p><strong>Ruta local:</strong> {$localPath}</p>";
        echo "<p><strong>URL función:</strong> {$webPath}</p>";
        echo "<p><strong>URL manual:</strong> {$webPathAlt}</p>";
        
        // Verificar archivo local
        if (file_exists($localPath)) {
            $fileSize = filesize($localPath);
            echo "<p class='success'>✅ Archivo existe ({$fileSize} bytes)</p>";
            
            // Mostrar imagen
            echo "<div style='margin: 10px 0;'>";
            echo "<img src='{$webPath}' alt='{$product['name']}' onerror='this.style.border=\"3px solid red\"' onload='this.style.border=\"3px solid green\"'>";
            echo "<img src='{$webPathAlt}' alt='{$product['name']} Alt' onerror='this.style.border=\"3px solid red\"' onload='this.style.border=\"3px solid green\"'>";
            echo "</div>";
            
            // Enlaces de prueba
            echo "<p><a href='{$webPath}' target='_blank'>🔗 Abrir imagen con función</a></p>";
            echo "<p><a href='{$webPathAlt}' target='_blank'>🔗 Abrir imagen manual</a></p>";
            
        } else {
            echo "<p class='error'>❌ Archivo no encontrado en: {$localPath}</p>";
        }
        
        echo "</div>";
    }
    
    echo "<div class='test-section'>";
    echo "<h2>🚀 Enlaces de prueba rápida</h2>";
    echo "<a href='products.php' style='display:block;margin:10px 0;'>📦 Ver página de productos</a>";
    echo "<a href='simple-image-test.php' style='display:block;margin:10px 0;'>🧪 Test simple</a>";
    echo "<a href='debug-images.php' style='display:block;margin:10px 0;'>🔍 Diagnóstico completo</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='test-section broken'>";
    echo "<h2>❌ Error</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}

echo "</body></html>";
?>

