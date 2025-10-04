<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'Tienda online con los mejores productos al mejor precio'; ?>">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="<?php echo SITE_URL; ?>/index.php">
                        <i class="fas fa-store"></i>
                        <span><?php echo SITE_NAME; ?></span>
                    </a>
                </div>
                
                <nav class="main-nav">
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/index.php">Inicio</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/products.php">Productos</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/nosotros.php">Nosotros</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contacto.php">Contacto</a></li>
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <div class="search-box">
                        <form action="<?php echo SITE_URL; ?>/search.php" method="GET">
                            <input type="text" name="q" placeholder="Buscar productos..." value="<?php echo isset($_GET['q']) ? sanitizeInput($_GET['q']) : ''; ?>">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                    
                    <div class="cart-icon">
                        <a href="<?php echo SITE_URL; ?>/cart.php">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count">
                                <?php 
                                $cartCount = 0;
                                if (isset($_SESSION['cart'])) {
                                    $cartCount = array_sum($_SESSION['cart']);
                                }
                                echo $cartCount;
                                ?>
                            </span>
                        </a>
                    </div>
                    
                    <div class="user-menu">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <div class="dropdown">
                                <a href="#" class="dropdown-toggle">
                                    <i class="fas fa-user"></i>
                                    <?php echo sanitizeInput($_SESSION['user_name'] ?? ($_SESSION['first_name'] ?? 'Usuario') . ' ' . ($_SESSION['last_name'] ?? '')); ?>
                                </a>
                                <div class="dropdown-menu">
                                    <?php
                                    // Redirigir según el rol del usuario
                                    $userRole = $_SESSION['user_role'] ?? 'customer';
                                    switch ($userRole) {
                                        case 'admin':
                                            echo '<a href="' . SITE_URL . '/admin/dashboard.php">Panel Admin</a>';
                                            break;
                                        case 'employee':
                                            echo '<a href="' . SITE_URL . '/employee/dashboard.php">Panel Empleado</a>';
                                            break;
                                        case 'moderator':
                                            echo '<a href="' . SITE_URL . '/moderator/dashboard.php">Panel Moderador</a>';
                                            break;
                                        default:
                                            echo '<a href="' . SITE_URL . '/customer/dashboard.php">Mi Cuenta</a>';
                                    }
                                    ?>
                                    <a href="<?php echo SITE_URL; ?>/logout-final.php">Cerrar Sesión</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-outline">Iniciar Sesión</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <main class="main-content">
        <?php echo displayMessage(); ?>
