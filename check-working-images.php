<?php
require_once 'config/database.php';

echo "<h1>🔍 VERIFICAR QUÉ IMÁGENES FUNCIONAN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.image-info{border:2px solid #ddd;padding:1rem;margin:1rem 0;border-radius:8px;}
.working{border-color:green;background:#e8f5e8;}
.broken{border-color:red;background:#ffebee;}
img{width:150px;height:150px;object-fit:cover;border-radius:8px;}
.status{font-weight:bold;padding:0.5rem;border-radius:4px;margin:0.5rem 0;}
.status.ok{background:#28a745;color:white;}
.status.error{background:#dc3545;color:white;}
.status.missing{background:#ffc107;color:black;}
</style>";

try {
    $db = getDB();
    echo "<h2>📦 TODOS LOS PRODUCTOS Y SUS IMÁGENES:</h2>";
    
    $products = $db->query("SELECT id, name, image FROM products ORDER BY id")->fetchAll();
    
    $workingCount = 0;
    $brokenCount = 0;
    
    foreach ($products as $product) {
        echo "<div class='image-info'>";
        echo "<h3>📋 {$product['name']} (ID: {$product['id']})</h3>";
        
        $imageFile = $product['image'];
        $localPath = "assets/images/" . $imageFile;
        $webPath = SITE_URL . "/assets/images/" . $imageFile;
        
        echo "<p><strong>Archivo:</strong> {$imageFile}</p>";
        echo "<p><strong>Ubicación:</strong> {$localPath}</p>";
        
        if (file_exists($localPath)) {
            $fileSize = filesize($localPath);
            $productClass = $fileSize > 1000 ? 'working' : 'broken';
            $statusClass = $fileSize > 1000 ? 'ok' : 'error';
            $statusText = $fileSize > 1000 ? '✅ FUNCIONA' : '❌ MUY PEQUEÑA';
            
            echo "<div class='status {$statusClass}'>{$statusText}</div>";
            echo "<p><strong>Tamaño:</strong> {$fileSize} bytes</p>";
            
            if ($fileSize > 1000) {
                echo "<img src='{$webPath}' alt='{$product['name']}'>";
                echo "<p><a href='{$webPath}' target='_blank'>🔗 Ver imagen completa</a></p>";
                $workingCount++;
            } else {
                echo "<p style='color:orange;'>⚠️ Archivo muy pequeño - probablemente corrupto</p>";
                $brokenCount++;
            }
        } else {
            echo "<div class='status missing'>🚫 ARCHIVO NO ENCONTRADO</div>";
            echo "<p style='color:red;'>El archivo {$imageFile} no existe en {$localPath}</p>";
            $brokenCount++;
        }
        
        echo "</div>";
    }
    
    echo "<div style='text-align:center;padding:2rem;margin:2rem 0;border-radius:8px;background:#f8f9fa;'>";
    echo "<h2>📊 RESUMEN:</h2>";
    echo "<p><strong>✅ Imágenes funcionando:</strong> {$workingCount}</p>";
    echo "<p><strong>❌ Imágenes con problemas:</strong> {$brokenCount}</p>";
    echo "<p><strong>📦 Total productos:</strong> " . count($products) . "</p>";
    echo "</div>";
    
    if ($brokenCount > 0) {
        echo "<div style='background:#ffeecc;padding:1rem;margin:1rem 0;border-radius:8px;'>";
        echo "<h3>🔧 PRODUCTOS QUE NECESITAN REPARACIÓN:</h3>";
        
        foreach ($products as $product) {
            $localPath = "assets/images/" . $product['image'];
            if (!file_exists($localPath)) {
                echo "<p>❌ <strong>{$product['name']}</strong> - {$product['image']} no encontrada</p>";
            } else {
                $fileSize = filesize($localPath);
                if ($fileSize < 1000) {
                    echo "<p>⚠️ <strong>{$product['name']}</strong> - {$product['image']} muy pequeña ({$fileSize} bytes)</p>";
                }
            }
        }
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background:#ffebee;padding:1rem;margin:1rem 0;border-radius:8px;'>";
    echo "<h2>❌ ERROR:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

<div style="text-align:center;margin:2rem;">
    <a href="products.php" style="background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;">🛍️ Ver Página de Productos</a>
</div>

