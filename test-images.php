<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Imágenes - Mi Tienda</title>
    <style>



        body { font-family: Arial, sans-serif; padding: 2rem; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { text-align: center; color: #333; margin-bottom: 2rem; }
        .products-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 2rem; 
            margin: 2rem 0; 
        }
        .product-card { 
            background: white; 
            borderRadius: 12px; 
            padding: 1.5rem; 
            text-align: center; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
            transition: transform 0.3s; 
        }
        .product-card:hover { transform: translateY(-5px); }
        .product-image { 
            width: 100%; 
            height: 200px; 
            margin-bottom: 1rem; 
            border-radius: 8px; 
            overflow: hidden; 
        }
        .product-image img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.3s; 
        }
        .product-image:hover img { transform: scale(1.05); }
        .product-name { 
            font-size: 1.2rem; 
            font-weight: bold; 
            color: #333; 
            margin-bottom: 0.5rem; 
        }
        .product-id { 
            color: #666; 
            font-size: 0.9rem; 
            margin-bottom: 1rem; 
        }
        .image-info { 
            font-size: 0.8rem; 
            color: #888; 
            background: #f8f9fa; 
            padding: 0.5rem; 
            border-radius: 4px; 
            margin-top: 1rem; 
        }
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 1rem; 
            border-radius: 4px; 
            margin: 1rem 0; 
        }
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 1rem; 
            border-radius: 4px; 
            margin: 1rem 0; 
        }
        .links {
            text-align: center;
            margin: 2rem 0;
            padding: 2rem;
            background: white;
            border-radius: 8px;
        }
        .links a {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 4px;
            margin: 0 0.5rem;
            transition: background 0.3s;
        }
        .links a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🖼️ TEST DE IMÁGENES DE PRODUCTOS</h1>

        <?php
        require_once 'config/database.php';
        require_once 'includes/functions.php';

        try {
            echo "<div class='success'>";
            echo "<h3>✅ Conexión a base de datos exitosa</h3>";
            echo "<p>Verificando imágenes de productos...</p>";
            echo "</div>";

            $db = getDB();
            $products = $db->query("SELECT id, name, image FROM products ORDER BY id")->fetchAll();

            echo "<h2>📋 PRODUCTOS E IMÁGENES:</h2>";
            echo "<div class='products-grid'>";

            $totalProducts = count($products);
            $imagesFound = 0;
            $imagesMissing = 0;

            foreach ($products as $product) {
                $imagePath = "assets/images/" . $product['image'];
                $fullPath = getProductImage($product['image']);
                $fileExists = file_exists($imagePath);
                
                if ($fileExists) {
                    $imagesFound++;
                } else {
                    $imagesMissing++;
                }

                echo "<div class='product-card'>";
                echo "<div class='product-image'>";
                
                if ($fileExists) {
                    echo "<img src='{$fullPath}' alt='{$product['name']}' title='{$product['name']}'>";
                } else {
                    echo "<div style='background:#f0f0f0;width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#666;'>❌ Imagen no encontrada</div>";
                }
                
                echo "</div>";
                echo "<div class='product-name'>{$product['name']}</div>";
                echo "<div class='product-id'>ID: {$product['id']}</div>";
                
                echo "<div class='image-info'>";
                echo "<strong>Archivo:</strong> {$product['image']}<br>";
                echo "<strong>Ruta local:</strong> {$imagePath}<br>";
                echo "<strong>URL completa:</strong> <a href='{$fullPath}' target='_blank'>{$fullPath}</a><br>";
                echo "<strong>Estado:</strong> " . ($fileExists ? "✅ Encontrada" : "❌ No encontrada");
                echo "</div>";
                
                echo "</div>";
            }

            echo "</div>";

            // Resumen
            echo "<div class='" . ($imagesMissing > 0 ? 'error' : 'success') . "'>";
            echo "<h3>" . ($imagesMissing > 0 ? "⚠️ RESUMEN CON PROBLEMAS" : "🎉 ¡TODAS LAS IMÁGENES OK!") . "</h3>";
            echo "<p><strong>Total productos:</strong> {$totalProducts}</p>";
            echo "<p><strong>Imágenes encontradas:</strong> {$imagesFound}</p>";
            echo "<p><strong>Imágenes faltantes:</strong> {$imagesMissing}</p>";
            
            if ($imagesMissing > 0) {
                echo "<h4>🔧 ACCIONES SUGERIDAS:</h4>";
                echo "<ul>";
                echo "<li>Verificar que las imágenes estén en la carpeta <code>assets/images/</code></li>";
                echo "<li>Verificar la configuración de SITE_URL en <code>config/config.php</code></li>";
                echo "<li>Verificar permisos de lectura de archivos</li>";
                echo "</ul>";
            }
            echo "</div>";

            // Configuración actual
            echo "<div class='links'>";
            echo "<h3>🔧 CONFIGURACIÓN ACTUAL:</h3>";
            echo "<p><strong>SITE_URL:</strong> " . (defined('SITE_URL') ? SITE_URL : 'No definido') . "</p>";
            echo "<p><strong>Directorio de imágenes:</strong> assets/images/</p>";
            echo "</div>";

        } catch (Exception $e) {
            echo "<div class='error'>";
            echo "<h2>❌ ERROR DE CONEXIÓN:</h2>";
            echo "<p>{$e->getMessage()}</p>";
            echo "</div>";
        }
        ?>

        <div class="links">
            <h3>🚀 ENLACES RÁPIDOS:</h3>
            <a href="index.php">🏠 PÁGINA PRINCIPAL</a>
            <a href="products.php">🛍️ TODOS LOS PRODUCTOS</a>
            <a href="finalize-images.php">🔧 VERIFICAR INTEGRACIÓN</a>
        </div>
    </div>
</body>
</html>

