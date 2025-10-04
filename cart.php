<?php
require_once 'config/session.php';
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Carrito de Compras';
$pageDescription = 'Revisa los productos en tu carrito de compras';

// Procesar actualización de cantidad
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        redirectWithMessage('cart.php', 'Token de seguridad inválido', 'error');
    }
    
    if ($_POST['action'] === 'update_quantity') {
        $productId = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
        
        redirectWithMessage('cart.php', 'Carrito actualizado', 'success');
    }
    
    if ($_POST['action'] === 'remove_item') {
        $productId = (int)$_POST['product_id'];
        unset($_SESSION['cart'][$productId]);
        redirectWithMessage('cart.php', 'Producto eliminado del carrito', 'success');
    }
    
    if ($_POST['action'] === 'clear_cart') {
        clearCart();
        redirectWithMessage('cart.php', 'Carrito vaciado', 'success');
    }
}

$cartItems = getCart();
$cartTotal = getCartTotal();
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
    
    <div class="container">
        <div class="page-header">
            <h1>Carrito de Compras</h1>
            <p>Revisa los productos en tu carrito</p>
        </div>
        
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Tu carrito está vacío</h3>
                <p>Agrega algunos productos para comenzar tu compra</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Ver Productos</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item">
                            <div class="item-image">
                                <img src="<?php echo getProductImage($item['product']['image']); ?>" alt="<?php echo $item['product']['name']; ?>">
                            </div>
                            <div class="item-details">
                                <h3><?php echo $item['product']['name']; ?></h3>
                                <p class="item-description"><?php echo substr($item['product']['description'], 0, 150) . '...'; ?></p>
                                <div class="item-price">
                                    <span class="unit-price"><?php echo formatPrice($item['product']['price']); ?> c/u</span>
                                </div>
                            </div>
                            <div class="item-quantity">
                                <form method="POST" class="quantity-form">
                                    <input type="hidden" name="action" value="update_quantity">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <div class="quantity-controls">
                                        <button type="button" class="quantity-btn minus" onclick="changeQuantity(<?php echo $item['product']['id']; ?>, -1)">-</button>
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99" class="quantity-input" id="qty-<?php echo $item['product']['id']; ?>">
                                        <button type="button" class="quantity-btn plus" onclick="changeQuantity(<?php echo $item['product']['id']; ?>, 1)">+</button>
                                    </div>
                                </form>
                            </div>
                            <div class="item-total">
                                <span class="total-price"><?php echo formatPrice($item['product']['price'] * $item['quantity']); ?></span>
                            </div>
                            <div class="item-actions">
                                <form method="POST" class="remove-form">
                                    <input type="hidden" name="action" value="remove_item">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este producto del carrito?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <div class="summary-card">
                        <h3>Resumen del Pedido</h3>
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span><?php echo formatPrice($cartTotal); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Envío:</span>
                            <span>Gratis</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span><?php echo formatPrice($cartTotal); ?></span>
                        </div>
                        
                        <div class="summary-actions">
                            <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary btn-large">
                                Proceder al Pago
                            </a>
                            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline">
                                Continuar Comprando
                            </a>
                        </div>
                        
                        <form method="POST" class="clear-cart-form">
                            <input type="hidden" name="action" value="clear_cart">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Vaciar todo el carrito?')">
                                <i class="fas fa-trash"></i> Vaciar Carrito
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script>
        function changeQuantity(productId, change) {
            const input = document.getElementById('qty-' + productId);
            const newValue = parseInt(input.value) + change;
            if (newValue >= 1 && newValue <= 99) {
                input.value = newValue;
                input.form.submit();
            }
        }
    </script>
</body>
</html>
