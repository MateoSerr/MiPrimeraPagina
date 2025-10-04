<?php
require_once 'config/database.php';

echo "<h1>🔧 Eliminar Acentos de Productos</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;} .success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;} .info{background:#e1f5fe;padding:1rem;margin:1rem 0;border-radius:4px;}</style>";

function removeAccents($string) {
    $accents = [
        // Minúsculas
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
        'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
        'â' => 'a', 'ê' => 'e', 'î' => 'i', 'ô' => 'o', 'û' => 'u',
        'ã' => 'a', 'ẽ' => 'e', 'ĩ' => 'i', 'õ' => 'o', 'ũ' => 'u',
        'ă' => 'a', 'ĕ' => 'e', 'ĭ' => 'i', 'ŏ' => 'o', 'ŭ' => 'u',
        'ñ' => 'n', 'ç' => 'c',
        
        // Mayúsculas
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
        'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
        'Ä' => 'A', 'Ë' => 'E', 'Ï' => 'I', 'Ö' => 'O', 'Ü' => 'U',
        'Â' => 'A', 'Ê' => 'E', 'Î' => 'I', 'Ô' => 'O', 'Û' => 'U',
        'Ã' => 'A', 'Ẽ' => 'E', 'Ĩ' => 'I', 'Õ' => 'O', 'Ũ' => 'U',
        'Ă' => 'A', 'Ĕ' => 'E', 'Ĭ' => 'I', 'Ŏ' => 'O', 'Ŭ' => 'U',
        'Ñ' => 'N', 'Ç' => 'C',
        
        // Caracteres raros que puedan aparecer
        'ß' => 'B', '?' => '', '??' => ''
    ];
    
    return strtr($string, $accents);
}

try {
    $db = getDB();
    
    echo "<div class='info'>";
    echo "<h2>🔄 Eliminando acentos de todos los productos...</h2>";
    
    // Obtener todos los productos
    $products = $db->query("SELECT id, name, short_description, description FROM products")->fetchAll();
    
    $stmt = $db->prepare("UPDATE products SET name = ?, short_description = ?, description = ? WHERE id = ?");
    
    $totalFixed = 0;
    
    foreach ($products as $product) {
        $originalName = $product['name'];
        $originalShort = $product['short_description'];
        $originalDesc = $product['description'];
        
        $newName = removeAccents($originalName);
        $newShort = removeAccents($originalShort ?: '');
        $newDesc = removeAccents($originalDesc ?: '');
        
        // Solo actualizar si cambió algo
        if ($newName !== $originalName || $newShort !== $originalShort || $newDesc !== $originalDesc) {
            $stmt->execute([$newName, $newShort, $newDesc, $product['id']]);
            
            echo "<div class='success'>";
            echo "✅ Producto ID {$product['id']}: ";
            echo "<br><strong>Nombre:</strong> '$originalName' → '$newName'";
            if ($originalShort && $newShort !== $originalShort) {
                echo "<br><strong>Descripción corta:</strong> '" . substr($originalShort, 0, 50) . "...' → '" . substr($newShort, 0, 50) . "...'";
            }
            echo "</div>";
            
            $totalFixed++;
        }
    }
    
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h2>🎉 ¡Proceso Completado!</h2>";
    echo "<p><strong>Productos modificados:</strong> $totalFixed</p>";
    echo "</div>";
    
    // Verificar algunos resultados
    echo "<div class='info'>";
    echo "<h2>🧪 Verificación de Resultados:</h2>";
    
    $sampleProducts = $db->query("SELECT id, name FROM products ORDER BY id LIMIT 5")->fetchAll();
    
    foreach ($sampleProducts as $product) {
        echo "<div style='margin:0.5rem 0;padding:0.5rem;background:#f8f9fa;border-radius:4px;'>";
        echo "<strong>ID {$product['id']}:</strong> {$product['name']}";
        echo "</div>";
    }
    echo "</div>";
    
    echo "<div style='text-align:center;margin-top:2rem;'>";
    echo "<h3>🎯 ¡Ya no habrá problemas de acentos!</h3>";
    echo "<p>";
    echo "<a href='products.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0.25rem;'>🛍️ Ver Productos Sin Acentos</a>";
    echo "<a href='index.php' style='background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0.25rem;'>🏠 Ir al Inicio</a>";
    echo "</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h2>❌ Error: {$e->getMessage()}</h2>";
    echo "</div>";
}
?>
