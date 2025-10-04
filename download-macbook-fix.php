<?php
require_once 'config/database.php';

echo "<h1>💻 SOLUCIONANDO IMAGEN DE MACBOOK AIR</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;} 
.image-test{border:2px solid #ddd;padding:2rem;margin:1rem 0;border-radius:8px;text-align:center;}
.success{background:#d4edda;padding:1rem;margin:1rem 0;border-radius:4px;}
.info{background:#e7f3ff;padding:1rem;margin:1rem 0;border-radius:4px;}
.error{background:#f8d7da;padding:1rem;margin:1rem 0;border-radius:4px;}
.links{text-align:center;margin:2rem 0;}
.links a{display:inline-block;background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:4px;margin:0 0.5rem;}
img{max-width:200px;max-height:200px;object-fit:cover;border-radius:8px;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='info'>";
    echo "<h3>📋 SOLUCIÓN PARA MACBOOK AIR</h3>";
    echo "<p>El problema es que el archivo macbook-air-m2.jpg tiene solo 562 bytes (muy pequeño).</p>";
    echo "<p>Vamos a solucionarlo creando una imagen SVG válida.</p>";
    echo "</div>";
    
    // Crear una imagen SVG válida para MacBook
    $svgContent = '<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
        <rect width="300" height="200" fill="#f0f0f0" rx="10"/>
        <rect x="20" y="40" width="260" height="120" fill="#333333" rx="5"/>
        <rect x="30" y="50" width="240" height="70" fill="#1a1a1a"/>
        <rect x="40" y="60" width="220" height="50" fill="#000000"/>
        <rect x="40" y="115" width="220" height="15" fill="#666666" rx="2"/>
        <circle cx="60" cy="125" r="2" fill="#ff0000"/>
        <circle cx="80" cy="125" r="2" fill="#00ff00"/>
        <circle cx="100" cy="125" r="2" fill="#0000ff"/>
        <rect x="110" y="130" width="80" height="30" fill="#333333" rx="2"/>
        <circle cx="130" cy="145" r="3" fill="#4080ff"/>
        <text x="150" y="150" font-family="Arial" font-size="12" fill="white">MacBook Air</text>
    </svg>';
    
    $svgPath = 'assets/images/macbook-air-m2.svg';
    $result = file_put_contents($svgPath, $svgContent);
    
    if ($result) {
        echo "<div class='success'>";
        echo "<h2>✅ SVG VÁLIDO CREADO</h2>";
        echo "<p>Se creó el archivo macbook-air-m2.svg válido para MacBook Air</p>";
        echo "</div>";
        
        echo "<div class='image-test'>";
        echo "<h3>💻 Nueva imagen SVG de MacBook Air</h3>";
        echo "<img src='{$svgPath}' alt='MacBook Air SVG'>";
        echo "<p><strong>Archivo:</strong> {$svgPath}</p>";
        echo "<p><strong>Tamaño:</strong> " . filesize($svgPath) . " bytes</p>";
        echo "</div>";
        
        // También crear una imagen JPG placeholder
        $jpgPlaceholder = imagecreate(300, 200);
        $bgColor = imagecolorallocate($jpgPlaceholder, 240, 240, 240);
        $textColor = imagecolorallocate($jpgPlaceholder, 51, 51, 51);
        
        imagestring($jpgPlaceholder, 5, 90, 90, 'MacBook Air', $textColor);
        imagestring($jpgPlaceholder, 3, 80, 120, 'Laptop Placeholder', $textColor);
        
        $jpgPath = 'assets/images/macbook-air-m2.jpg';
        if (imagejpeg($jpgPlaceholder, $jpgPath, 90)) {
            echo "<div class='success'>";
            echo "<h2>✅ JPG PLACEHOLDER CREADO</h2>";
            echo "<p>Se creó una imagen JPG placeholder para MacBook Air</p>";
            echo "</div>";
            
            echo "<div class='image-test'>";
            echo "<h3>💻 Nueva imagen JPG de MacBook Air</h3>";
            echo "<img src='{$jpgPath}' alt='MacBook Air Placeholder'>";
            echo "<p><strong>Archivo:</strong> {$jpgPath}</p>";
            echo "<p><strong>Tamaño:</strong> " . filesize($jpgPath) . " bytes</p>";
            echo "</div>";
        }
        
        imagedestroy($jpgPlaceholder);
        
        // Actualizar base de datos para usar la imagen SVG
        $update = $db->prepare("UPDATE products SET image = 'macbook-air-m2.svg' WHERE id = 3");
        $update->execute();
        
        echo "<div class='success'>";
        echo "<h2>🎉 ¡MACBOOK ARREGLADO!</h2>";
        echo "<p>✅ Base de datos actualizada</p>";
        echo "<p>✅ Imagen SVG válida creada</p>";
        echo "<p>✅ Imagen JPG placeholder creada</p>";
        echo "</div>";
    } else {
        echo "<div class='error'>";
        echo "<h2>❌ ERROR AL CREAR ARCHIVOS</h2>";
        echo "<p>No se pudieron crear los archivos necesarios.</p>";
        echo "</div>";
    }
    
    echo "<div class='links'>";
    echo "<h3>🚀 ¡VERIFICA MACBOOK!</h3>";
    echo "<a href='test-images.php'>🔍 TEST DE IMÁGENES</a>";
    echo "<a href='index.php'>🏠 PÁGINA PRINCIPAL</a>";
    echo "<a href='products.php'>🛍️ TODOS LOS PRODUCTOS</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h2>❌ ERROR:</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

