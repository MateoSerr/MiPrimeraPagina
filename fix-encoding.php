<?php
require_once 'config/database.php';

echo "<h1>🔧 Corrector de Codificación UTF-8</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;} .section{border:1px solid #ccc;padding:1rem;margin:1rem 0;} .success{background:#d4edda;} .error{background:#f8d7da;} .info{background:#e1f5fe;}</style>";

echo "<div class='section info'>";
echo "<h2>📊 Estado Actual de los Productos:</h2>";

$db = getDB();

// Verificar productos problemáticos
$stmt = $db->query("SELECT id, name, description FROM products WHERE name LIKE '%B?%' OR description LIKE '%B?%'");
$problematic = $stmt->fetchAll();

if (count($problematic) > 0) {
    echo "<h3>❌ Productos con problemas de codificación:</h3>";
    foreach ($problematic as $product) {
        echo "<div style='background:#fff3cd;padding:1rem;margin:0.5rem 0;border-radius:4px;'>";
        echo "<strong>ID {$product['id']}:</strong> {$product['name']}<br>";
        echo "<strong>Descripción:</strong> " . substr($product['description'], 0, 100) . "...";
        echo "</div>";
    }
} else {
    echo "<h3>✅ No se encontraron productos con problemas obvios.</h3>";
}

echo "</div>";

echo "<div class='section'>";
echo "<h2>🔧 Correcciones Automáticas:</h2>";

if (isset($_POST['fix_products'])) {
    echo "<h3>🔄 Aplicando correcciones...</h3>";
    
    try {
        // Corregir caracteres específicos conocidos
        $fixes = [
            'B?sica' => 'Básica',
            'B??sica' => 'Básica',
            'algod?n' => 'algodón',
            'algod??n' => 'algodón',
            'múltipl' => 'múltiples',
            'electrónicos' => 'electrónicos',
            'Electrónicos' => 'Electrónicos'
        ];
        
        $stmt = $db->prepare("UPDATE products SET name = ?, short_description = ?, description = ? WHERE id = ?");
        
        $products = $db->query("SELECT * FROM products")->fetchAll();
        
        foreach ($products as $product) {
            $newName = $product['name'];
            $newShortDesc = $product['short_description'];
            $newDesc = $product['description'];
            
            // Aplicar correcciones
            foreach ($fixes as $wrong => $correct) {
                $newName = str_replace($wrong, $correct, $newName);
                $newShortDesc = str_replace($wrong, $correct, $newShortDesc);
                $newDesc = str_replace($wrong, $correct, $newDesc);
            }
            
            // Solo actualizar si cambió algo
            if ($newName !== $product['name'] || $newShortDesc !== $product['short_description'] || $newDesc !== $product['description']) {
                $stmt->execute([$newName, $newShortDesc, $newDesc, $product['id']]);
                echo "<p style='color:green;'>✅ Corregido producto {$product['id']}: {$product['name']} → $newName</p>";
            }
        }
        
        echo "<div class='success'><h3>🎉 ¡Correcciones aplicadas!</h3></div>";
        
    } catch (Exception $e) {
        echo "<div class='error'><h3>❌ Error: {$e->getMessage()}</h3></div>";
    }
} else {
    echo "<form method='POST'>";
    echo "<button type='submit' name='fix_products' style='background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:4px;cursor:pointer;font-size:1rem;'>🔧 Aplicar Correcciones Automáticas</button>";
    echo "</form>";
}

echo "</div>";

echo "<div class='section'>";
echo "<h2>🧪 Test de Codificación:</h2>";

// Probar caracteres especiales
$testChars = 'áéíóúñüÁÉÍÓÚÑÜ';
echo "<p>`<strong>Caracteres especiales:</strong> $testChars`</p>";

// Testing with known problematic product
$stmt = $db->query("SELECT * FROM products WHERE name LIKE '%Camiseta%' LIMIT 1");
$testProduct = $stmt->fetch();

if ($testProduct) {
    echo "<p><strong>Producto de prueba:</strong> {$testProduct['name']}</p>";
    echo "<p><strong>Descripción:</strong> {$testProduct['short_description']}</p>";
    
    // Test output
    echo "<h3>📱 Test en diferentes codificaciones:</h3>";
    echo "<ul>";
    echo "<li><strong>UTF-8:</strong> {$testProduct['name']}</li>";
    echo "<li><strong>ISO-8859-1:</strong> " . utf8_decode($testProduct['name']) . "</li>";
    echo "<li><strong>Raw:</strong> " . htmlspecialchars($testProduct['name'], ENT_QUOTES, 'UTF-8') . "</li>";
    echo "</ul>";
}
echo "</div>";

echo "<div class='section'>";
echo "<h2>🌐 Configuración del Servidor:</h2>";

echo "<ul>";
echo "<li><strong>PHP Charset:</strong> " . ini_get('default_charset') . "</li>";
echo "<li><strong>Database Charset:</strong> " . DB_CHARSET . "</li>";
echo "<li><strong>MySQL Version:</strong> ";
$db->query("SELECT VERSION() as version");
$version = $db->fetch();
echo $version['version'];
echo "</li>";
echo "<li><strong>MySQL Charset:</strong> ";
$db->query("SELECT @@character_set_database as charset");
$charset = $db->fetch();
echo $charset['charset'];
echo "</li>";
echo "</ul>";
echo "</div>";

echo "<div style='margin-top:2rem;text-align:center;'>";
echo "<h3>🎯 ¿Siguiente paso?</h3>";
echo "<p>";
echo "<a href='products.php' style='background:#007bff;color:white;padding:0.75rem 1.5rem;text-decoration:none;border-radius:4px;margin:0.25rem;'>👀 Ver Productos</a>";
echo "<a href='index.php' style='background:#28a745;color:white;padding:0.75rem 1.5rem;text-decoration:none;border-radius:4px;margin:0.25rem;'>🏠 Ir al Inicio</a>";
echo "</p>";
echo "</div>";
?>

