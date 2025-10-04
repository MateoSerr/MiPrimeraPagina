<?php
require_once 'config/database.php';

echo "<h1>🔧 Corregir Camiseta Específicamente</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;} .result{padding:1rem;margin:1rem 0;border-radius:4px;} .success{background:#d4edda;} .info{background:#e1f5fe;}</style>";

try {
    $db = getDB();
    
    echo "<div class='result info'>";
    echo "<h2>📋 Estado ANTES de la corrección:</h2>";
    
    // Mostrar productos antes del cambio
    $stmt = $db->prepare("SELECT id, name, short_description FROM products WHERE name LIKE '%Camiseta%'");
    $stmt->execute();
    $products = $stmt->fetchAll();
    
    foreach ($products as $product) {
        echo "<p><strong>ID {$product['id']}:</strong> '{$product['name']}'</p>";
        if ($product['short_description']) {
            echo "<p><strong>Desc:</strong> '{$product['short_description']}'</p>";
        }
    }
    echo "</div>";
    
    // Realizar corrección directa
    echo "<div class='result'>";
    echo "<h2>🔄 Aplicando corrección directa...</h2>";
    
    // Corrección específica para cada posible variación
    $directUpdates = [
        "UPDATE products SET name = 'Camiseta Basica' WHERE name LIKE '%Camiseta%'",
        "UPDATE products SET short_description = 'Camiseta basica de algodon' WHERE short_description LIKE '%b%sica%'",
        "UPDATE products SET description = REPLACE(description, 'algodón', 'algodon') WHERE description LIKE '%algod%'",
        "UPDATE products SET description = REPLACE(description, 'múltiples', 'multiples') WHERE description LIKE '%mult%'"
    ];
    
    $totalUpdates = 0;
    
    foreach ($directUpdates as $sql) {
        echo "<p>🔧 Ejecutando: " . substr($sql, 0, 50) . "...</p>";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $affected = $stmt->rowCount();
        echo "<p>✅ Filas afectadas: $affected</p>";
        $totalUpdates += $affected;
    }
    
    echo "</div>";
    
    echo "<div class='result success'>";
    echo "<h2>📋 Estado DESPUÉS de la corrección:</h2>";
    
    // Mostrar productos después del cambio
    $stmt = $db->prepare("SELECT id, name, short_description FROM products WHERE name LIKE '%Camiseta%'");
    $stmt->execute();
    $products = $stmt->fetchAll();
    
    foreach ($products as $product) {
        echo "<p><strong>ID {$product['id']}:</strong> '{$product['name']}'</p>";
        if ($product['short_description']) {
            echo "<p><strong>Desc:</strong> '{$product['short_description']}'</p>";
        }
    }
    
    echo "<p><strong>Total cambios realizados:</strong> $totalUpdates</p>";
    echo "</div>";
    
    echo "<div style='text-align:center;margin-top:2rem;'>";
    echo "<h3>🎯 ¡Verifica los cambios!</h3>";
    echo "<a href='products.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;'>🛍️ Ver Productos Ahora</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='result' style='background:#f8d7da;'>";
    echo "<h2>❌ Error:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

