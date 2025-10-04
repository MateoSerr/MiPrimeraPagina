<?php

echo "<h1>📁 MOVIENDO IMÁGENES FALTANTES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.result{border:2px solid #ddd;padding:1rem;margin:1rem 0;border-radius:8px;}
.success{border-color:green;background:#e8f5e8;}
.error{border-color:red;background:#ffebee;}
.info{border-color:blue;background:#e7f3ff;}
</style>";

// Archivos que están en la raíz pero deben estar en assets/images/
$filesToMove = [
    'Pantalon-Jeans.jpeg' => 'assets/images/pantalon-jeans-nuevo.jpg',
    'lego-nuevo.jpeg' => 'assets/images/lego-creator-nuevo.jpg', 
    'barbie-nuevo.jpeg' => 'assets/images/barbie-muneca-nuevo.jpg',
    'Muneca-Barbie.jpeg' => 'assets/images/muneca-barbie-alternativa.jpg'
];

echo "<div class='info'>";
echo "<h3>📋 IMÁGENES A MOVER:</h3>";
foreach ($filesToMove as $source => $dest) {
    echo "<p><strong>{$source}</strong> → <strong>{$dest}</strong></p>";
}
echo "</div>";

$movedCount = 0;
$notFoundCount = 0;

foreach ($filesToMove as $source => $dest) {
    echo "<div class='result'>";
    echo "<h3>📁 {$source}</h3>";
    
    if (file_exists($source)) {
        if (copy($source, $dest)) {
            echo "<p style='color:green;'>✅ Movido exitosamente a {$dest}</p>";
            echo "<p><strong>Tamaño:</strong> " . number_format(filesize($dest)) . " bytes</p>";
            
            // Mostrar imagen para verificar
            $webPath = 'http://localhost/TiendaEnLinea-main/' . $dest;
            echo "<img src='{$dest}' alt='Imagen movida' style='width:150px;height:150px;object-fit:cover;margin-top:1rem;'>";
            echo "<p><a href='{$webPath}' target='_blank'>🔗 Ver imagen completa</a></p>";
            
            $movedCount++;
        } else {
            echo "<p style='color:red;'>❌ Error al mover el archivo</p>";
        }
    } else {
        echo "<p style='color:orange;'>⚠️ Archivo fuente no encontrado: {$source}</p>";
        $notFoundCount++;
    }
    
    echo "</div>";
}

echo "<div class='result'>";
echo "<h2>📊 RESUMEN:</h2>";
echo "<p><strong>✅ Archivos movidos:</strong> {$movedCount}</p>";
echo "<p><strong>⚠️ No encontrados:</strong> {$notFoundCount}</p>";
echo "</div>";

if ($movedCount > 0) {
    echo "<div class='result success'>";
    echo "<h3>🔄 AHORA VAMOS A CONECTAR LAS IMÁGENES:</h3>";
    
    require_once 'config/database.php';
    
    $db = getDB();
    
    // Conectar las nuevas imágenes a los productos
    $updates = [
        [5, 'Pantalo n Jeans', 'pantalon-jeans-nuevo.jpg'],
        [11, 'Lego Creator', 'lego-creator-nuevo.jpg'],
        [12, 'Muneca Barbie', 'barbie-muneca-nuevo.jpg']
    ];
    
    foreach ($updates as $update) {
        $productId = $update[0];
        $productName = $update[1];
        $imageFile = $update[2];
        
        if (file_exists('assets/images/' . $imageFile)) {
            $stmt = $db->prepare("UPDATE products SET image = ? WHERE id = ?");
            $stmt->execute([$imageFile, $productId]);
            echo "<p>✅ {$productName} conectado con {$imageFile}</p>";
        } else {
            echo "<p>⚠️ No se pudo conectar {$productName} - imagen no disponible</p>";
        }
    }
    
    echo "</div>";
}

echo "<div style='text-align:center;margin:2rem;'>";
echo "<h3>🚀 VERIFICAR RESULTADO:</h3>";
echo "<a href='check-working-images.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0.5rem;'>🔍 Verificar Imágenes</a>";
echo "<a href='products.php' style='background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0.5rem;'>🛍️ Ver Productos</a>";
echo "</div>";

?>

