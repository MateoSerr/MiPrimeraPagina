<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Inicio';
$pageDescription = 'Bienvenido a nuestra tienda online con los mejores productos al mejor precio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="hero">
        <div class="hero-content">
            <h1>Bienvenido a <?php echo SITE_NAME; ?></h1>
            <p>Descubre los mejores productos al mejor precio</p>
            <button onclick="testGallery()" class="btn btn-primary" id="btn-ver-productos">
                <i class="fas fa-eye"></i> Ver Todos los Productos
            </button>
        </div>
    </section>

    <!-- Galería desplegable SIMPLIFICADA -->
    <section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem 0; margin: 2rem 0; border-radius: 20px; display: none;" id="product-gallery">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; color: white;">
                <h2 style="font-size: 2rem; margin: 0;"><i class="fas fa-gift"></i> Catálogo Completo</h2>
                <button onclick="testGallery()" style="background: rgba(255,255,255,0.2); border: 2px solid white; color: white; padding: 0.5rem 1rem; border-radius: 25px; cursor: pointer;">
                    <i class="fas fa-times"></i> Cerrar
                </button>
            </div>
            
            <div style="text-align: center;">
                <div style="background: white; border-radius: 20px; padding: 2rem; margin-bottom: 2rem;">
                    <?php
                    $products = getAllProducts();
                    $productCount = count($products);
                    echo "<div style='color: #28a745; font-size: 1.2rem; margin-bottom: 1rem;'><strong>¡Encontramos {$productCount} productos!</strong></div>";
                    ?>
                    
                    <img src="<?php echo SITE_URL; ?>/assets/images/iphone15pro.jpg" alt="Producto" style="max-width: 300px; max-height: 200px; border-radius: 10px; margin-bottom: 1rem;">
                    <h3 style="color: #333;">iPhone 15 Pro</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: #28a745; margin-bottom: 1rem;">$1,199.00</p>
                    
                    <div style="display: flex; justify-content: center; gap: 1rem; margin-bottom: 1rem;">
                        <button style="background: #28a745; color: white; border: none; padding: 0.8rem 1.5rem; border-radius: 10px; cursor: pointer;">
                            <i class="fas fa-cart-plus"></i> Agregar al Carrito
                        </button>
                        <a href="<?php echo SITE_URL; ?>/product.php?id=1" style="background: #007bff; color: white; padding: 0.8rem 1.5rem; border-radius: 10px; text-decoration: none;">
                            <i class="fas fa-eye"></i> Ver Detalles
                        </a>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 1rem; border-radius: 10px; margin-top: 1rem;">
                        <p style="color: #666; margin: 0;"><i class="fas fa-info-circle"></i> Esta galería muestra todos los productos disponibles</p>
                        <p style="color: #666; margin: 0;"><strong><?php echo $productCount; ?> productos</strong> disponibles en el catálogo</p>
                    </div>
                </div>
                
                <a href="<?php echo SITE_URL; ?>/products.php" style="background: white; color: #667eea; padding: 1rem 2rem; border-radius: 10px; text-decoration: none; font-weight: bold;">
                    → Ver Todos los Productos
                </a>
            </div>
        </div>
    </section>
    
    <!-- Productos destacados existentes -->
    <section class="featured-products">
        <div class="container">
            <h2>Productos Destacados</h2>
            <div class="products-grid">
                <?php
                try {
                    $products = getFeaturedProducts();
                    if (empty($products)) {
                        echo '<p>No hay productos destacados disponibles en este momento.</p>';
                    } else {
                        foreach ($products as $product) {
                            echo '<div class="product-card featured-product-card">';
                            echo '<a href="' . SITE_URL . '/product.php?id=' . $product['id'] . '" class="product-image-link">';
                            echo '<img src="' . getProductImage($product['image']) . '" alt="' . $product['name'] . '">';
                            echo '</a>';
                            echo '<div class="product-info">';
                            echo '<h3>' . $product['name'] . '</h3>';
                            echo '<p class="price">' . formatPrice($product['price']) . '</p>';
                            echo '<form method="POST" action="' . SITE_URL . '/add-to-cart.php" class="add-to-cart-form">';
                            echo '<input type="hidden" name="product_id" value="' . $product['id'] . '">';
                            echo '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
                            echo '<button type="submit" class="btn btn-success">';
                            echo '<i class="fas fa-cart-plus"></i> Agregar al Carrito';
                            echo '</button>';
                            echo '</form>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                } catch (Exception $e) {
                    echo '<p>Error al cargar productos destacados: ' . $e->getMessage() . '</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <script>
        function testGallery() {
            console.log('testGallery llamada');
            const gallery = document.getElementById('product-gallery');
            const btnVerProductos = document.getElementById('btn-ver-productos');
            
            console.log('Elemento galería:', gallery);
            console.log('Display actual:', gallery.style.display);
            
            if (gallery.style.display === 'none' || gallery.style.display === '') {
                console.log('Mostrando galería');
                gallery.style.display = 'block';
                btnVerProductos.innerHTML = '<i class="fas fa-eye-slash"></i> Ocultar Productos';
                
                // Scroll hacia la galería
                gallery.scrollIntoView({ behavior: 'smart' });
            } else {
                console.log('Ocultando galería');
                gallery.style.display = 'none';
                btnVerProductos.innerHTML = '<i class="fas fa-eye"></i> Ver Todos los Productos';
            }
        }
        
        // Verificar que todo esté cargado
        document.addEventListener('DOMContentLoaded', function() {
            console.log('✅ Página cargada correctamente');
            console.log('✅ Función testGallery definida:', typeof testGallery);
            
            const btnVerProductos = document.getElementById('btn-ver-productos');
            console.log('✅ Botón encontrado:', btnVerProductos);
            
            const gallery = document.getElementById('product-gallery');
            console.log('✅ Galería encontrada:', gallery);
        });
    </script>
</body>
</html>

