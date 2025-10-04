<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Simple de Imágenes</title>
</head>
<body>
    <h1>🖼️ Test Simple de Imágenes</h1>
    
    <h2>Imagen directa:</h2>
    <img src="assets/images/iphone-15-pro-alt.jpg" alt="iPhone" style="width:200px; border: 2px solid red;">
    <p>Ruta: assets/images/iphone-15-pro-alt.jpg</p>
    
    <h2>Con URL completa:</h2>
    <img src="http://localhost/TiendaEnLinea-main/assets/images/iphone-15-pro-alt.jpg" alt="iPhone URL" style="width:200px; border: 2px solid blue;">
    <p>URL: http://localhost/TiendaEnLinea-main/assets/images/iphone-15-pro-alt.jpg</p>
    
    <h2>Con función PHP:</h2>
    <?php
    require_once 'config/database.php';
    require_once 'includes/functions.php';
    
    echo '<img src="' . SITE_URL . '/assets/images/iphone-15-pro-alt.jpg" alt="iPhone Function" style="width:200px; border: 2px solid green;">';
    echo '<p>Function: ' . SITE_URL . '/assets/images/iphone-15-pro-alt.jpg</p>';
    ?>
    
    <hr>
    <h2>Test de todos los productos:</h2>
    <?php
    try {
        $db = getDB();
        $products = $db->query("SELECT id, name, image FROM products ORDER BY id LIMIT 5")->fetchAll();
        
        foreach ($products as $product) {
            echo '<div style="border: 1px solid #ccc; padding: 10px; margin: 10px; display: inline-block;">';
            echo '<h3>' . $product['name'] . '</h3>';
            echo '<img src="' . SITE_URL . '/assets/images/' . $product['image'] . '" alt="' . $product['name'] . '" style="width:150px; height:150px; object-fit: cover;">';
            echo '<p>' . $product['image'] . '</p>';
            echo '</div>';
        }
        
    } catch (Exception $e) {
        echo '<p style="color:red;">Error: ' . $e->getMessage() . '</p>';
    }
    ?>
    
    <hr>
    <h2>Verificación de configuración:</h2>
    <p><strong>SITE_URL:</strong> <?php echo SITE_URL; ?></p>
    <p><strong>Directorio actual:</strong> <?php echo __DIR__; ?></p>
    <p><strong>Archivos en assets/images:</strong></p>
    <ul>
        <?php
        $images = glob('assets/images/*.jpg');
        foreach ($images as $img) {
            echo '<li>' . basename($img) . '</li>';
        }
        ?>
    </ul>
    
</body>
</html>

