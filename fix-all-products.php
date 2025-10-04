<?php
require_once 'config/database.php';

echo "<h1>🔧 CORRECCIÓN TOTAL DE PRODUCTOS</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;} .product{border:1px solid #ccc;padding:1rem;margin:0.5rem 0;border-radius:4px;} .success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;} .before{background:#f8d7da;} .after{background:#d4edda;}</style>";

try {
    $db = getDB();
    
    echo "<h2>📋 ESTADO ACTUAL:</h2>";
    
    // Obtener todos los productos
    $products = $db->query("SELECT id, name, short_description FROM products ORDER BY id")->fetchAll();
    
    foreach ($products as $product) {
        echo "<div class='product before'>";
        echo "<strong>ID {$product['id']}:</strong> {$product['name']}<br>";
        echo "<strong>Desc:</strong> {$product['short_description']}";
        echo "</div>";
    }
    
    echo "<h2>🔄 APLICANDO CORRECCIONES AUTOMÁTICAS...</h2>";
    
    // Cambios directos SQL seguros
    $sqls = [
        "UPDATE products SET name = 'Camiseta Basica' WHERE id = 4",
        "UPDATE products SET short_description = 'Camiseta basica de algodon' WHERE id = 4", 
        "UPDATE products SET name = 'Libro de Programacion' WHERE id = 13",
        "UPDATE products SET short_description = 'Guia completa de PHP' WHERE id = 13",
        "UPDATE products SET name = 'Muneca Barbie' WHERE id = 15",
        "UPDATE products SET short_description = 'Muneca Barbie con accesorios' WHERE id = 15",
        "UPDATE products SET name = 'Pantalon Jeans' WHERE id = 5", 
        "UPDATE products SET short_description = 'Jeans clasicos de mezclilla' WHERE id = 5",
        "UPDATE products SET name = 'Sofa 3 Plazas' WHERE id = 7",
        "UPDATE products SET short_description = 'Sofa moderno 3 plazas' WHERE id = 7",
        "UPDATE products SET name = 'Electronicos' WHERE name LIKE '%Electronic%'",
        "UPDATE products SET short_description = REPLACE(short_description, 'múltiple', 'multiple')"
    ];
    
    $totalCambios = 0;
    
    foreach ($sqls as $sql) {
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute();
            $cambios = $stmt->rowCount();
            
            if ($cambios > 0) {
                echo "<p>✅ Cambio aplicado: ($cambios productos)</p>";
                $totalCambios += $cambios;
            }
        } catch (Exception $e) {
            echo "<p>❌ Error en: " . substr($sql) . "</p>";
        }
    }
    
    echo "<div class='success'>";
    echo "<h2>🎉 ¡CORRECCIÓN COMPLETADA!</h2>";
    echo "<p><strong>Total cambios:</strong> $totalCambios</p>";
    echo "</div>";
    
    echo "<h2>📋 ESTADO FINAL:</h2>";
    
    // Mostrar productos después de los cambios
    $products = $db->query("SELECT id, name, short_description FROM products ORDER BY id")->fetchAll();
    
    foreach ($products as $product) {
        echo "<div class='product after'>";
        echo "<strong>ID {$product['id']}:</strong> {$product['name']}<br>";
        echo "<strong>Desc:</strong> {$product['short_description']}";
        echo "</div>";
    }
    
    echo "<div style='text-align:center;margin-top:2rem;'>";
    echo "<h3>🚀 ¡VERIFICA AHORA!</h3>";
    echo "<a href='products.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;font-size:1.2rem;'>🛍️ VER TODOS LOS PRODUCTOS</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h2>❌ ERROR:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>
