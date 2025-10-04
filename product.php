<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/user-management.php';

$pageTitle = 'Detalle del Producto';

// Verificar que se pasó el ID del producto
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$productId = (int)$_GET['id'];

// Obtener información del producto
$db = getDB();
$stmt = $db->prepare("
    SELECT 
        p.*,
        c.name as category_name,
        c.description as category_description
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND p.status = 'active'
");
$stmt->execute([$productId]);
$product = $stmt->fetch();

// Si el producto no existe o no está activo
if (!$product) {
    header('Location: products.php');
    exit;
}

$pageTitle = $product['name'];

// Procesar agregar al carrito
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    
    if ($quantity > $product['stock']) {
        $error = 'No hay suficiente stock disponible';
    } else {
        $result = addToCart($productId, $quantity);
        if ($result) {
            $message = 'Producto agregado al carrito';
        } else {
            $error = 'Error al agregar el producto al carrito';
        }
    }
}

// Obtener productos relacionados (misma categoría)
$stmt = $db->prepare("
    SELECT id, name, price, image 
    FROM products 
    WHERE category_id = ? AND id != ? AND status = 'active'
    ORDER BY id DESC 
    LIMIT 4
");
$stmt->execute([$product['category_id'], $productId]);
$relatedProducts = $stmt->fetchAll();

// Obtener reseñas del producto
$stmt = $db->prepare("
    SELECT 
        pr.*,
        u.first_name,
        u.last_name
    FROM product_reviews pr
    JOIN users u ON pr.user_id = u.id
    WHERE pr.product_id = ? AND pr.status = 'approved'
    ORDER BY pr.created_at DESC
    LIMIT 5
");
$stmt->execute([$productId]);
$reviews = $stmt->fetchAll();

// Calcular rating promedio
$avgRating = 0;
if (!empty($reviews)) {
    $totalRating = array_sum(array_column($reviews, 'rating'));
    $avgRating = round($totalRating / count($reviews), 1);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .product-detail-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            min-height: 70vh;
        }
        
        .breadcrumb {
            margin-bottom: 2rem;
            font-size: 0.9rem;
            color: #666;
        }
        
        .breadcrumb a {
            color: #007bff;
            text-decoration: none;
        }
        
        .breadcrumb:hover a {
            text-decoration: underline;
        }
        
        .product-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 4rem;
        }
        
        .product-gallery {
            position: relative;
        }
        
        .main-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .main-image:hover {
            transform: scale(1.02);
        }
        
        .product-info {
            padding: 2rem;
        }
        
        .product-title {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        
        .product-price {
            font-size: 2.2rem;
            color: #28a745;
            font-weight: bold;
            margin-bottom: 1.5rem;
        }
        
        .product-rating {
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .stars {
            color: #ffc107;
            font-size: 1.2rem;
        }
        
        .rating-text {
            color: #666;
            font-size: 0.9rem;
        }
        
        .product-description {
            margin-bottom: 2rem;
            line-height: 1.6;
            color: #666;
        }
        
        .product-details {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .detail-item:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: bold;
            color: #495057;
        }
        
        .detail-value {
            color: #666;
        }
        
        .add-to-cart-form {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .quantity-selector label {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .quantity-input {
            display: flex;
            align-items: center;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .quantity-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 0.5rem 0.75rem;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .quantity-btn:hover {
            background: #0056b3;
        }
        
        .quantity-input input {
            width: 60px;
            text-align: center;
            border: none;
            padding: 0.5rem;
            font-weight: bold;
        }
        
        .quantity-input input:focus {
            outline: none;
        }
        
        .btn-add-cart {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        
        .stock-status {
            padding: 0.5rem 1rem;
            border-radius: 20px; 
            font-weight: bold;
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .stock-available {
            background: #d4edda;
            color: #155724;
        }
        
        .stock-low {
            background: #fff3cd;
            color: #856404;
        }
        
        .stock-out {
            background: #f8d7da;
            color: #721c24;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .related-products-section {
            margin-top: 4rem;
            padding-top: 2rem;
            border-top: 2px solid #e9ecef;
        }
        
        .section-title {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .related-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        
        .related-product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .related-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .related-product-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        
        .related-product-info {
            padding: 1rem;
        }
        
        .related-product-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .related-product-price {
            color: #28a745;
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .reviews-section {
            margin-top: 4rem;
            padding-top: 2rem;
            border-top: 2px solid #e9ecef;
        }
        
        .reviews-summary {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .reviews-summary h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .reviews-stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1rem;
        }
        
        .stat-box {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
            display: block;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        
        .review-item {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .review-author {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .review-rating {
            color: #ffc107;
        }
        
        .review-text {
            color: #666;
            line-height: 1.5;
        }
        
        @media (max-width: 768px) {
            .product-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .product-title {
                font-size: 2rem;
            }
            
            .product-price {
                font-size: 1.8rem;
            }
            
            .related-products-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="product-detail-page">
        <nav class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>">Inicio</a> /
            <a href="<?php echo SITE_URL; ?>/products.php">Productos</a> /
            <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $product['category_id']; ?>"><?php echo $product['category_name']; ?></a> /
            <?php echo $product['name']; ?>
        </nav>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="product-content">
            <div class="product-gallery">
                <img src="<?php echo getProductImage($product['image']); ?>" 
                     alt="<?php echo $product['name']; ?>" 
                     class="main-image">
            </div>
            
            <div class="product-info">
                <h1 class="product-title"><?php echo $product['name']; ?></h1>
                
                <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                
                <?php if ($avgRating > 0): ?>
                    <div class="product-rating">
                        <div class="stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php if ($i <= $avgRating): ?>
                                    <i class="fas fa-star"></i>
                                <?php elseif ($i - 0.5 <= $avgRating): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <span class="rating-text">
                            <?php echo $avgRating; ?> de 5 (<?php echo count($reviews); ?> reseñas)
                        </span>
                    </div>
                <?php endif; ?>
                
                <div class="product-description">
                    <?php echo nl2br($product['description']); ?>
                </div>
                
                <div class="product-details">
                    <div class="detail-item">
                        <span class="detail-label">Categoría:</span>
                        <span class="detail-value"><?php echo $product['category_name']; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">SKU:</span>
                        <span class="detail-value"><?php echo $product['sku'] ?? 'N/A'; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Stock:</span>
                        <span class="detail-value">
                            <?php if ($product['stock'] > 10): ?>
                                <span class="stock-status stock-available">✓ Disponible (<?php echo $product['stock']; ?> unidades)</span>
                            <?php elseif ($product['stock'] > 0): ?>
                                <span class="stock-status stock-low">⚠ Solo quedan <?php echo $product['stock']; ?> unidades</span>
                            <?php else: ?>
                                <span class="stock-status stock-out">✗ Sin stock</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
                
                <?php if ($product['stock'] > 0): ?>
                    <form method="POST" class="add-to-cart-form" id="addToCartForm">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <div class="quantity-selector">
                            <label for="quantity">Cantidad:</label>
                            <div class="quantity-input">
                                <button type="button" class="quantity-btn" onclick="decreaseQuantity()">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                                <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_to_cart" class="btn-add-cart">
                            <i class="fas fa-shopping-cart"></i>
                            Agregar al Carrito
                        </button>
                        <div id="cart-feedback"></div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-triangle"></i>
                        Este producto está temporalmente fuera de stock
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($relatedProducts)): ?>
            <section class="related-products-section">
                <h2 class="section-title">Productos Relacionados</h2>
                <div class="related-products-grid">
                    <?php foreach ($relatedProducts as $relatedProduct): ?>
                        <div class="related-product-card">
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $relatedProduct['id']; ?>">
                                <img src="<?php echo getProductImage($relatedProduct['image']); ?>" 
                                     alt="<?php echo $relatedProduct['name']; ?>" 
                                     class="related-product-image">
                                <div class="related-product-info">
                                    <div class="related-product-title">
                                        <?php echo substr($relatedProduct['name'], 0, 50) . (strlen($relatedProduct['name']) > 50 ? '...' : ''); ?>
                                    </div>
                                    <div class="related-product-price">
                                        <?php echo formatPrice($relatedProduct['price']); ?>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
        
        <?php if (!empty($reviews)): ?>
            <section class="reviews-section">
                <div class="reviews-summary">
                    <h3>Reseñas de Clientes</h3>
                    <div class="reviews-stats">
                        <div class="stat-box">
                            <span class="stat-number"><?php echo $avgRating; ?>/5</span>
                            <span class="stat-label">Calificación Promedio</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-number"><?php echo count($reviews); ?></span>
                            <span class="stat-label">Reseñas</span>
                        </div>
                    </div>
                </div>
                
                <div class="reviews-list">
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-item">
                            <div class="review-header">
                                <div class="review-author">
                                    <?php echo $review['first_name'] . ' ' . $review['last_name']; ?>
                                </div>
                                <div class="review-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $review['rating']): ?>
                                            <i class="fas fa-star"></i>
                                        <?php else: ?>
                                            <i class="far fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="review-text">
                                <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        function increaseQuantity() {
            const input = document.getElementById('quantity');
            const max = parseInt(input.getAttribute('max'));
            const current = parseInt(input.value);
            
            if (current < max) {
                input.value = current + 1;
            }
        }
        
        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            const current = parseInt(input.value);
            
            if (current > 1) {
                input.value = current - 1;
            }
        }
        
        // Efecto zoom en la imagen principal
        const mainImage = document.querySelector('.main-image');
        if (mainImage) {
            mainImage.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
            });
            
            mainImage.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        }
        
        // Smooth scroll para secciones
        document.querySelectorAll('.section-title').forEach(title => {
            title.addEventListener('click', function() {
                this.parentElement.scrollIntoView({ behavior: 'smooth' });
            });
        });
        
        // Manejar agregar al carrito con AJAX
        document.getElementById('addToCartForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const feedback = document.getElementById('cart-feedback');
            
            // Mostrar loading
            feedback.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Agregando al carrito...</div>';
            
            fetch('add-to-cart-simple.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.text();
            })
            .then(text => {
                console.log('Raw response:', text);
                try {
                    const data = JSON.parse(text);
                    console.log('Parsed JSON:', data);
                    return data;
                } catch (e) {
                    console.error('JSON parse error:', e);
                    throw new Error('Error procesando respuesta del servidor');
                }
            })
            .then(data => {
                if (data.success) {
                    feedback.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ¡' + data.message + '! Total productos en carrito: ' + data.cart_count + '</div>';
                    
                    // Opcional: Actualizar contador en header si existe
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                    
                    // Limpiar feedback después de 3 segundos
                    setTimeout(() => {
                        feedback.innerHTML = '';
                    }, 3000);
                } else {
                    feedback.innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> ' + data.message + '</div>';
                    setTimeout(() => {
                        feedback.innerHTML = '';
                    }, 5000);
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                feedback.innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> Error: ' + error.message + '</div>';
                setTimeout(() => {
                    feedback.innerHTML = '';
                }, 5000);
            });
        });
    </script>
</body>
</html>
