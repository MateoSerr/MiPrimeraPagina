<?php
require_once 'config/database.php';

echo "<h1>🔧 Corrección Inmediata de Caracteres</h1>";
echo "<style>body{font-family:Arial,sans-serif;padding:2rem;} .success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;} .info{background:#e1f5fe;padding:1rem;margin:1rem 0;border-radius:4px;}</style>";

try {
    $db = getDB();
    
    echo "<div class='info'>";
    echo "<h2>🔄 Aplicando correcciones automáticas...</h2>";
    
    // Correcciones específicas que necesitamos
    $fixes = [
        // Nombres de productos
        ["name", "Camiseta B?sica", "Camiseta Básica"],
        ["name", "Camiseta B??sica", "Camiseta Básica"],
        ["name", "Pelota de F�tbol", "Pelota de Fútbol"],
        ["name", "Zapatillas Running", "Zapatillas Running"],
        
        // Descripciones cortas
        ["short_description", "Camiseta b?sica de algod?n", "Camiseta básica de algodón"],
        ["short_description", "Camiseta b??sica de algod??n", "Camiseta básica de algodón"],
        ["short_description", "Pelota de f�tbol oficial", "Pelota de fútbol oficial"],
        
        // Descripciones completas que puedan tener problemas
        ["description", "algod?n", "algodón"],
        ["description", "algod??n", "algodón"],
        ["description", "f�tbol", "fútbol"],
        ["description", "electrónicos", "electrónicos"],
        ["description", "múltiple", "múltiples"],
    ];
    
    $totalFixed = 0;
    
    foreach ($fixes as $fix) {
        $field = $fix[0];
        $wrong = $fix[1];
        $correct = $fix[2];
        
        $stmt = $db->prepare("UPDATE products SET $field = REPLACE($field, ?, ?)");
        $result = $stmt->execute([$wrong, $correct]);
        
        $affected = $stmt->rowCount();
        if ($affected > 0) {
            echo "<div class='success'>";
            echo "✅ Corregido campo '$field': '$wrong' → '$correct' ($affected productos)";
            echo "</div>";
            $totalFixed += $affected;
        }
    }
    
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h2>🎉 ¡Corrección Completada!</h2>";
    echo "<p><strong>Total productos actualizados:</strong> $totalFixed</p>";
    echo "</div>";
    
    // Verificar resultados
    echo "<div class='info'>";
    echo "<h2>🧪 Verificación de Resultados:</h2>";
    
    $products = $db->query("SELECT id, name, short_description FROM products ORDER BY id")->fetchAll();
    
    foreach ($products as $product) {
        if ($product['id'] <= 4) { // Mostrar solo los primeros
            echo "<div style='margin:0.5rem 0;padding:0.5rem;background:#f8f9fa;border-radius:4px;'>";
            echo "<strong>ID {$product['id']}:</strong> {$product['name']}<br>";
            echo "<strong>Desc:</strong> {$product['short_description']}";
            echo "</div>";
        }
    }
    echo "</div>";
    
    echo "<div style='text-align:center;margin-top:2rem;'>";
    echo "<h3>🎯 ¡Listo para probar!</h3>";
    echo "<p>";
    echo "<a href='products.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0.25rem;'>🛍️ Ver Productos Corregidos</a>";
    echo "<a href='index.php' style='background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0.25rem;'>🏠 Ir al Inicio</a>";
    echo "</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;'>";
    echo "<h2>❌ Error: {$e->getMessage()}</h2>";
    echo "</div>";
}
?>

