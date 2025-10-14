<?php
require_once 'config/database.php';
require_once 'config/session-manager.php';

// Verificar si hay una sesión activa
$userLoggedIn = SessionManager::isAuthenticated();
$currentUser = null;
$userRole = null;
$userName = null;

if ($userLoggedIn) {
    $currentUser = SessionManager::getCurrentUser();
    $userRole = $currentUser['role'];
    $userName = $currentUser['nombre_completo'];
}

// Obtener productos desde la base de datos
try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    
    // Obtener productos destacados
    $stmt = $connection->query("SELECT * FROM productos WHERE activo = 1 ORDER BY fecha_creacion DESC LIMIT 6");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Si el usuario está logueado, obtener datos personalizados
    if ($userLoggedIn) {
        // Obtener pedidos del usuario si es cliente
        if ($userRole === 'cliente') {
            $stmt = $connection->prepare("
                SELECT COUNT(*) as total_pedidos, 
                       SUM(CASE WHEN estado = 'entregado' THEN 1 ELSE 0 END) as pedidos_entregados
                FROM pedidos 
                WHERE cliente_id = ?
            ");
            $stmt->execute([$currentUser['id']]);
            $userStats = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        // Obtener pedidos asignados si es impresor
        if ($userRole === 'impresor') {
            $stmt = $connection->prepare("
                SELECT COUNT(*) as pedidos_pendientes
                FROM pedidos 
                WHERE impresor_id = ? AND estado IN ('pendiente', 'en_impresion')
            ");
            $stmt->execute([$currentUser['id']]);
            $userStats = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        // Obtener entregas pendientes si es repartidor
        if ($userRole === 'repartidor') {
            $stmt = $connection->prepare("
                SELECT COUNT(*) as entregas_pendientes
                FROM pedidos 
                WHERE repartidor_id = ? AND estado = 'listo'
            ");
            $stmt->execute([$currentUser['id']]);
            $userStats = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
    
} catch (PDOException $e) {
    $productos = [];
    $error_message = "Error al cargar productos: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Impresión 3D Profesional</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        
        /* Header */
        .header {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 2fr 1fr;
            align-items: center;
            padding: 0 2rem;
            gap: 2rem;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-self: start;
        }
        
        .logo i {
            margin-right: 0.5rem;
            color: #ffd700;
        }

        .nav-center {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
        }

        .nav-right {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        
        /* Dropdown Navigation */
        .nav-dropdown {
            position: relative;
            display: inline-block;
        }
        
        .nav-dropdown-btn {
            background: transparent;
            color: white;
            border: 2px solid #ffd700;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .nav-dropdown-btn:hover {
            background: #ffd700;
            color: #333;
        }
        
        .nav-dropdown-content {
            display: none;
            position: absolute;
            background: rgba(0, 0, 0, 0.95);
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            border-radius: 8px;
            z-index: 1000;
            top: 100%;
            left: 0;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.3);
        }
        
        .nav-dropdown-content a {
            color: white;
            padding: 1rem 1.5rem;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .nav-dropdown-content a:last-child {
            border-bottom: none;
        }
        
        .nav-dropdown-content a:hover {
            background: #ffd700;
            color: #333;
        }
        
        .nav-dropdown:hover .nav-dropdown-content {
            display: block;
        }
        
        .nav-menu {
            display: none;
        }
        
        .cta-button {
            background: #ffd700;
            color: #333;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.3s;
        }
        
        .cta-button:hover {
            transform: scale(1.05);
        }

        .btn-register {
            background: transparent;
            color: white;
            border: 2px solid #ffd700;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: 1rem;
        }

        .btn-register:hover {
            background: #ffd700;
            color: #333;
            transform: translateY(-2px);
        }

        /* User Info Styles */
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-left: auto;
        }

        .welcome-text {
            color: white;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-menu-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .user-menu-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }

        .user-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            min-width: 200px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s;
        }

        .user-menu:hover .user-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-dropdown a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1rem;
            color: #333;
            text-decoration: none;
            transition: background 0.3s;
        }

        .user-dropdown a:hover {
            background: #f8f9fa;
        }

        .user-dropdown a:first-child {
            border-radius: 8px 8px 0 0;
        }

        .user-dropdown a:last-child {
            border-radius: 0 0 8px 8px;
        }

        /* User Stats */
        .user-stats {
            display: flex;
            gap: 2rem;
            margin: 2rem 0;
            justify-content: center;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem 1.5rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            backdrop-filter: blur(10px);
        }

        .stat-item i {
            font-size: 1.2rem;
            color: #ffd700;
        }

        .stat-item span {
            font-weight: 500;
        }

        /* Parallax Effect */
        .parallax-container {
            position: relative;
            height: 60vh;
            overflow: hidden;
        }

        .parallax-bg {
            position: absolute;
            top: -50%;
            left: 0;
            width: 100%;
            height: 200%;
            background-image: url('impresora3d.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            z-index: -1;
            filter: brightness(0.8);
        }

        .parallax-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 0;
        }

        .parallax-content {
            position: relative;
            z-index: 1;
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .parallax-content h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            color: #ffd700;
        }

        .parallax-content h2 {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            color: #ffffff;
            font-weight: 300;
        }

        .parallax-content .hero-content {
            text-align: center;
            color: white;
        }

        .parallax-content .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .parallax-content .btn-primary {
            background: #ffd700;
            color: #333;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }

        .parallax-content .btn-primary:hover {
            background: #ffed4e;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
        }

        .parallax-content .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .parallax-content .stat-item {
            background: rgba(255, 255, 255, 0.2);
            padding: 1rem 1.5rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .parallax-content .stat-item i {
            font-size: 1.2rem;
            color: #ffd700;
        }

        .parallax-content .stat-item span {
            font-weight: 500;
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8rem 0 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 1;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .hero h2 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            font-weight: 300;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-primary {
            background: #ffd700;
            color: #333;
            padding: 1rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s;
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 1rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .btn-primary:hover, .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Technology Section */
        .technology-section {
            padding: 4rem 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .technology-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .technology-text h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #ffd700;
        }

        .technology-text p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }

        .technology-image {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .technology-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.3s ease;
        }

        .technology-image:hover img {
            transform: scale(1.05);
        }

        .technology-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 2rem;
        }

        .tech-feature {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0;
        }

        .tech-feature i {
            color: #ffd700;
            font-size: 1.2rem;
        }

        /* Services Section */
        .services {
            padding: 4rem 0;
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('3D-Printer.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: white;
        }

        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
        }
        
        .services .section-title h2 {
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        
        .services .section-title p {
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
        }
        
        .section-title p {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .service-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
        }
        
        .services .service-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }
        
        .service-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        
        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .service-card p {
            color: #666;
            line-height: 1.6;
        }
        
        /* News Section */
        .news-section {
            padding: 4rem 0;
            background: #f8f9fa;
        }

        .news-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .news-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .news-title h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .news-title p {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .news-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .news-card:hover {
            transform: translateY(-5px);
        }

        .news-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .news-content {
            padding: 1.5rem;
        }

        .news-content h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .news-content p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .news-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
            color: #999;
        }

        .news-date {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .news-category {
            background: #ffd700;
            color: #333;
            padding: 0.2rem 0.6rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Gallery Section */
        .gallery {
            padding: 4rem 0;
            background: white;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .gallery-item {
            background: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            cursor: pointer;
        }
        
        .gallery-item:hover {
            transform: scale(1.05);
        }

        .product-actions {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .btn-buy {
            background: #ffd700;
            color: #333;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-buy:hover {
            background: #ffed4e;
            transform: translateY(-2px);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .close {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
            z-index: 10001;
            background: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .close:hover {
            color: #000;
            background: #f0f0f0;
        }

        .modal-body {
            padding: 2rem;
        }

        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: start;
        }

        .product-image img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product-specs {
            margin: 1.5rem 0;
        }

        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .spec-label {
            font-weight: bold;
            color: #666;
        }

        .spec-item .price {
            color: #ffd700;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .btn-buy-modal {
            background: #ffd700;
            color: #333;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-buy-modal:hover {
            background: #ffed4e;
            transform: translateY(-2px);
        }

        .btn-login-modal {
            background: #667eea;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .btn-login-modal:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }

        .btn-quote-modal {
            background: #4caf50;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-quote-modal:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .payment-details h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #333;
        }

        .order-summary {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .total {
            font-size: 1.2rem;
            color: #ffd700;
            text-align: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px solid #ffd700;
        }

        .oxxo-instructions {
            background: #e3f2fd;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #1976d2;
        }

        .oxxo-instructions ol {
            margin: 1rem 0;
            padding-left: 1.5rem;
        }

        .oxxo-instructions li {
            margin: 0.5rem 0;
            color: #333;
        }

        .payment-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-download {
            background: #4caf50;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-download:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #f44336;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-cancel:hover {
            background: #da190b;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .product-details {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .modal-content {
                margin: 2% auto;
                width: 95%;
            }
            
            .payment-actions {
                flex-direction: column;
            }
        }
        
        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .gallery-item-content {
            padding: 1rem;
        }
        
        .gallery-item h4 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .gallery-item p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .product-info {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .product-info span {
            background: #f8f9fa;
            padding: 0.3rem 0.6rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .product-info .material {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .product-info .technology {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        
        .product-info .price {
            background: #e8f5e8;
            color: #2e7d32;
            font-weight: bold;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        /* Footer */
        .footer {
            background: #333;
            color: white;
            padding: 3rem 0 1rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-section h3 {
            margin-bottom: 1rem;
            color: #ffd700;
        }
        
        .footer-section a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }
        
        .footer-section a:hover {
            color: #ffd700;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #555;
            color: #ccc;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-container {
                grid-template-columns: 1fr;
                gap: 1rem;
                text-align: center;
            }
            
            .nav-center, .nav-right {
                justify-content: center;
            }
            
            .logo {
                justify-self: center;
            }
            
            .nav-dropdown-btn {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
            
            .nav-dropdown-content {
                min-width: 150px;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .technology-content {
                grid-template-columns: 1fr;
                gap: 2rem;
                text-align: center;
            }
            
            .technology-text h2 {
                font-size: 2rem;
            }
            
            .technology-features {
                grid-template-columns: 1fr;
                justify-items: center;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .news-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .news-title h2 {
                font-size: 2rem;
            }
            
            .nav-right {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn-register {
                margin-left: 0;
                margin-top: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="nav-container">
            <!-- Logo - Izquierda -->
            <div class="logo">
                <i class="fas fa-cube"></i>
                <?php echo SITE_NAME; ?>
            </div>
            
            <!-- Navegación Central -->
            <div class="nav-center">
                <nav>
                    <div class="nav-dropdown">
                        <button class="nav-dropdown-btn">
                            <i class="fas fa-bars"></i>
                            Menú
                        </button>
                        <div class="nav-dropdown-content">
                            <a href="#inicio">Inicio</a>
                            <a href="#servicios">Servicios</a>
                            <a href="#galeria">Galería</a>
                            <a href="#noticias">Noticias</a>
                            <a href="#contacto">Contacto</a>
                        </div>
                    </div>
                </nav>
                <!-- Aquí se pueden agregar más elementos en el futuro -->
            </div>
            
            <!-- Usuario/Acceder - Derecha -->
            <div class="nav-right">
                <?php if ($userLoggedIn): ?>
                    <div class="user-info">
                        <span class="welcome-text">
                            <i class="fas fa-user-circle"></i> Hola, <?php echo htmlspecialchars($userName); ?>
                        </span>
                        <div class="user-menu">
                            <button class="user-menu-btn">
                                <i class="fas fa-cog"></i>
                            </button>
                            <div class="user-dropdown">
                                <a href="<?php echo $userRole; ?>/dashboard.php">
                                    <i class="fas fa-tachometer-alt"></i> Mi Dashboard
                                </a>
                                <a href="logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="nav-right">
                        <a href="auth/login.php" class="cta-button">
                            <i class="fas fa-sign-in-alt"></i> Acceder
                        </a>
                        <a href="auth/register.php" class="btn-register">
                            <i class="fas fa-user-plus"></i> Registrarse
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Hero Section with Parallax -->
    <section id="inicio" class="parallax-container">
        <div class="parallax-bg"></div>
        <div class="parallax-overlay"></div>
        <div class="parallax-content">
            <div class="hero-content">
                <?php if ($userLoggedIn): ?>
                    <h1>¡Bienvenido de vuelta, <?php echo htmlspecialchars($userName); ?>!</h1>
                    <h2>Tu sesión está activa como <strong><?php echo ucfirst($userRole); ?></strong></h2>
                    
                    <?php if ($userRole === 'cliente' && isset($userStats)): ?>
                        <div class="user-stats">
                            <div class="stat-item">
                                <i class="fas fa-shopping-cart"></i>
                                <span><?php echo $userStats['total_pedidos']; ?> pedidos realizados</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo $userStats['pedidos_entregados']; ?> pedidos entregados</span>
                            </div>
                        </div>
                    <?php elseif ($userRole === 'impresor' && isset($userStats)): ?>
                        <div class="user-stats">
                            <div class="stat-item">
                                <i class="fas fa-print"></i>
                                <span><?php echo $userStats['pedidos_pendientes']; ?> pedidos pendientes</span>
                            </div>
                        </div>
                    <?php elseif ($userRole === 'repartidor' && isset($userStats)): ?>
                        <div class="user-stats">
                            <div class="stat-item">
                                <i class="fas fa-truck"></i>
                                <span><?php echo $userStats['entregas_pendientes']; ?> entregas pendientes</span>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="hero-buttons">
                        <a href="<?php echo $userRole; ?>/dashboard.php" class="btn-primary">
                            <i class="fas fa-tachometer-alt"></i> Ir a Mi Dashboard
                        </a>
                        <a href="#galeria" class="btn-secondary">
                            <i class="fas fa-images"></i> Ver Galería
                        </a>
                    </div>
                <?php else: ?>
                    <h1>Impresión 3D GDL</h1>
                    <h2>Transformamos tus ideas en piezas reales con tecnología FDM y SLA, integrando diseño y escaneo 3D</h2>
                    <div class="hero-buttons">
                        <a href="#cotizar" class="btn-primary">
                            <i class="fas fa-calculator"></i> Cotizar Proyecto
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Technology Section -->
    <section class="technology-section">
        <div class="technology-content">
            <div class="technology-text">
                <h2>Tecnología de Impresión 3D</h2>
                <p>Utilizamos las tecnologías más avanzadas en impresión 3D para ofrecerte resultados de la más alta calidad. Desde impresoras FDM para prototipos rápidos hasta tecnología SLA para acabados profesionales.</p>
                <p>Nuestro equipo de expertos trabaja con diferentes materiales y tecnologías para adaptarse a las necesidades específicas de cada proyecto.</p>
                
                <div class="technology-features">
                    <div class="tech-feature">
                        <i class="fas fa-cube"></i>
                        <span>Tecnología FDM</span>
                    </div>
                    <div class="tech-feature">
                        <i class="fas fa-layer-group"></i>
                        <span>Tecnología SLA</span>
                    </div>
                    <div class="tech-feature">
                        <i class="fas fa-palette"></i>
                        <span>Múltiples Materiales</span>
                    </div>
                    <div class="tech-feature">
                        <i class="fas fa-ruler-combined"></i>
                        <span>Alta Precisión</span>
                    </div>
                </div>
            </div>
            <div class="technology-image">
                <img src="Types-of-3D-printers-1024x683.jpg" alt="Tipos de Impresoras 3D">
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="servicios" class="services">
        <div class="container">
            <div class="section-title">
                <h2>Nuestros Servicios</h2>
                <p>Somos especialistas en soluciones de impresión 3D para la industria automotriz, usando materiales industriales con alta calidad y precisión</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-print"></i>
                    </div>
                    <h3>Impresión 3D</h3>
                    <p>Imprime en una variedad de materiales. Cada pieza es duradera y hecha a la medida para tus proyectos.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-drafting-compass"></i>
                    </div>
                    <h3>Diseño CAD</h3>
                    <p>Te ayudamos a diseñar el producto adecuado para tu compañía con software profesional.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Ingeniería Inversa</h3>
                    <p>Servicio de escaneo 3D. Convierte objetos reales en modelos digitales precisos.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>Consultoría</h3>
                    <p>Asesoría personalizada. Conversa con expertos de la industria para tu proyecto.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="noticias" class="news-section">
        <div class="news-container">
            <div class="news-title">
                <h2>Últimas Noticias</h2>
                <p>Mantente al día con las últimas novedades en impresión 3D y tecnología</p>
            </div>
            <div class="news-grid">
                <div class="news-card">
                    <div class="news-image">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="news-content">
                        <h3>Nuevas Tecnologías en Impresión 3D</h3>
                        <p>Descubre las últimas innovaciones en materiales y técnicas de impresión que revolucionan la industria.</p>
                        <div class="news-meta">
                            <div class="news-date">
                                <i class="fas fa-calendar"></i>
                                <span>15 Diciembre 2024</span>
                            </div>
                            <div class="news-category">Tecnología</div>
                        </div>
                    </div>
                </div>
                
                <div class="news-card">
                    <div class="news-image">
                        <i class="fas fa-industry"></i>
                    </div>
                    <div class="news-content">
                        <h3>Impresión 3D en la Industria Automotriz</h3>
                        <p>Exploramos cómo la impresión 3D está transformando la manufactura en el sector automotriz.</p>
                        <div class="news-meta">
                            <div class="news-date">
                                <i class="fas fa-calendar"></i>
                                <span>12 Diciembre 2024</span>
                            </div>
                            <div class="news-category">Industria</div>
                        </div>
                    </div>
                </div>
                
                <div class="news-card">
                    <div class="news-image">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="news-content">
                        <h3>Reconocimiento a Nuestro Equipo</h3>
                        <p>Nuestro equipo ha sido reconocido por la excelencia en servicios de impresión 3D en Guadalajara.</p>
                        <div class="news-meta">
                            <div class="news-date">
                                <i class="fas fa-calendar"></i>
                                <span>10 Diciembre 2024</span>
                            </div>
                            <div class="news-category">Premios</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="galeria" class="gallery">
        <div class="container">
            <div class="section-title">
                <h2>Nuestros Proyectos</h2>
                <p>Descubre algunos de nuestros trabajos más destacados en impresión 3D</p>
            </div>
            <div class="gallery-grid">
                <?php if (!empty($productos)): ?>
                    <?php foreach ($productos as $producto): ?>
                        <div class="gallery-item" onclick="openProductModal(<?php echo htmlspecialchars(json_encode($producto)); ?>)">
                            <img src="<?php echo !empty($producto['imagen_url']) ? htmlspecialchars($producto['imagen_url']) : 'https://via.placeholder.com/300x200/667eea/ffffff?text=' . urlencode($producto['nombre']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <div class="gallery-item-content">
                                <h4><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                                <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                                <div class="product-info">
                                    <span class="material"><?php echo htmlspecialchars($producto['material']); ?></span>
                                    <span class="technology"><?php echo htmlspecialchars($producto['tecnologia']); ?></span>
                                    <span class="price">$<?php echo number_format($producto['precio'], 2); ?> MXN</span>
                                </div>
                                <div class="product-actions">
                                    <button class="btn-buy">
                                        <i class="fas fa-shopping-cart"></i> Comprar Ahora
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="gallery-item" style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
                        <h4>No hay productos disponibles</h4>
                        <p>Los productos se están cargando desde la base de datos...</p>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="cotizar" class="cta-section">
        <div class="container">
            <h2>¿Estás listo para revolucionar tu producción?</h2>
            <p>Domina tu industria con nuestras soluciones 3D. Cotiza tu proyecto hoy!</p>
            <a href="cotizar.php" class="btn-primary">
                <i class="fas fa-calculator"></i> Cotizar Ahora
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contacto" class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Contacto</h3>
                    <p><i class="fas fa-phone"></i> +52-477-648-7633</p>
                    <p><i class="fas fa-envelope"></i> ventas@impresion3dgdl.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Guadalajara, Jalisco, México</p>
                </div>
                <div class="footer-section">
                    <h3>Servicios</h3>
                    <a href="#servicios">Impresión 3D</a>
                    <a href="#servicios">Diseño CAD</a>
                    <a href="#servicios">Ingeniería Inversa</a>
                    <a href="#servicios">Consultoría</a>
                </div>
                <div class="footer-section">
                    <h3>Enlaces</h3>
                    <a href="auth/login.php">Acceder</a>
                    <a href="#galeria">Galería</a>
                    <a href="#contacto">Contacto</a>
                    <a href="admin/dashboard.php">Panel Admin</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 <?php echo SITE_NAME; ?>. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-body">
                <div class="product-details">
                    <div class="product-image">
                        <img id="modalProductImage" src="" alt="">
                    </div>
                    <div class="product-info">
                        <h2 id="modalProductName"></h2>
                        <p id="modalProductDescription"></p>
                        <div class="product-specs">
                            <div class="spec-item">
                                <span class="spec-label">Material:</span>
                                <span id="modalProductMaterial"></span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Tecnología:</span>
                                <span id="modalProductTechnology"></span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Precio:</span>
                                <span id="modalProductPrice" class="price"></span>
                            </div>
                        </div>
                        <div class="modal-actions">
                            <?php if ($userLoggedIn && $userRole === 'cliente'): ?>
                                <button id="buyButton" class="btn-buy-modal">
                                    <i class="fas fa-shopping-cart"></i> Comprar con OXXO
                                </button>
                            <?php else: ?>
                                <button id="loginToBuyButton" class="btn-login-modal">
                                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión para Comprar
                                </button>
                                <button id="quoteButton" class="btn-quote-modal">
                                    <i class="fas fa-calculator"></i> Cotizar Proyecto
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-body">
                <div class="payment-details">
                    <h2>Pago con OXXO</h2>
                    <div class="order-summary">
                        <h3>Resumen de tu pedido:</h3>
                        <div id="paymentProductInfo"></div>
                        <div class="total">
                            <strong>Total: <span id="paymentTotal"></span></strong>
                        </div>
                    </div>
                    <div class="oxxo-instructions">
                        <h3>Instrucciones de pago:</h3>
                        <ol>
                            <li>Descarga el vale de pago haciendo clic en el botón de abajo</li>
                            <li>Acude a cualquier tienda OXXO con el vale impreso</li>
                            <li>Realiza el pago en efectivo</li>
                            <li>Guarda tu recibo como comprobante</li>
                        </ol>
                        <div class="payment-actions">
                            <button id="downloadVoucher" class="btn-download">
                                <i class="fas fa-download"></i> Descargar Vale OXXO
                            </button>
                            <button id="cancelPayment" class="btn-cancel">
                                <i class="fas fa-times"></i> Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Parallax effect
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.parallax-bg');
            const speed = scrolled * 0.5;
            
            if (parallax) {
                parallax.style.transform = 'translateY(' + speed + 'px)';
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(0, 0, 0, 0.9)';
            } else {
                header.style.background = 'rgba(0, 0, 0, 0.8)';
            }
        });

        // Product Modal Functions
        let currentProduct = null;

        function openProductModal(product) {
            currentProduct = product;
            document.getElementById('modalProductImage').src = product.imagen_url || 'https://via.placeholder.com/300x200/667eea/ffffff?text=' + encodeURIComponent(product.nombre);
            document.getElementById('modalProductName').textContent = product.nombre;
            document.getElementById('modalProductDescription').textContent = product.descripcion;
            document.getElementById('modalProductMaterial').textContent = product.material;
            document.getElementById('modalProductTechnology').textContent = product.tecnologia;
            document.getElementById('modalProductPrice').textContent = '$' + parseFloat(product.precio).toFixed(2) + ' MXN';
            
            document.getElementById('productModal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function openPaymentModal() {
            if (!currentProduct) return;
            
            document.getElementById('paymentProductInfo').innerHTML = `
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span><strong>${currentProduct.nombre}</strong></span>
                    <span>$${parseFloat(currentProduct.precio).toFixed(2)} MXN</span>
                </div>
            `;
            document.getElementById('paymentTotal').textContent = '$' + parseFloat(currentProduct.precio).toFixed(2) + ' MXN';
            
            closeModal('productModal');
            document.getElementById('paymentModal').style.display = 'block';
        }

        function generateOXXOVoucher() {
            if (!currentProduct) return;
            
            const voucherData = {
                fecha: new Date().toLocaleDateString('es-MX'),
                producto: currentProduct.nombre,
                precio: parseFloat(currentProduct.precio).toFixed(2),
                total: parseFloat(currentProduct.precio).toFixed(2),
                numeroReferencia: 'REF-' + Date.now(),
                empresa: 'Impresión 3D GDL',
                telefono: '+52 33 1234-5678',
                email: 'contacto@impresion3dgdl.com'
            };
            
            generatePDF(voucherData);
        }

        function generatePDF(data) {
            // Crear contenido HTML para el PDF
            const htmlContent = `
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <title>Vale de Pago OXXO - ${data.producto}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { text-align: center; border-bottom: 2px solid #ffd700; padding-bottom: 10px; margin-bottom: 20px; }
                        .logo { font-size: 24px; font-weight: bold; color: #ffd700; }
                        .voucher-info { background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 20px 0; }
                        .reference { font-size: 18px; font-weight: bold; color: #333; text-align: center; margin: 20px 0; }
                        .product-details { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin: 20px 0; }
                        .total { font-size: 20px; font-weight: bold; color: #ffd700; text-align: center; margin: 20px 0; }
                        .instructions { background: #e3f2fd; padding: 15px; border-radius: 8px; margin: 20px 0; }
                        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <div class="logo">🏪 Impresión 3D GDL</div>
                        <h1>Vale de Pago OXXO</h1>
                    </div>
                    
                    <div class="voucher-info">
                        <h2>Información del Vale</h2>
                        <p><strong>Fecha:</strong> ${data.fecha}</p>
                        <p><strong>Número de Referencia:</strong> ${data.numeroReferencia}</p>
                    </div>
                    
                    <div class="reference">
                        REFERENCIA DE PAGO:<br>
                        <span style="font-size: 24px; color: #ffd700;">${data.numeroReferencia}</span>
                    </div>
                    
                    <div class="product-details">
                        <h3>Detalles del Producto</h3>
                        <p><strong>Producto:</strong> ${data.producto}</p>
                        <p><strong>Precio:</strong> $${data.precio} MXN</p>
                    </div>
                    
                    <div class="total">
                        TOTAL A PAGAR: $${data.total} MXN
                    </div>
                    
                    <div class="instructions">
                        <h3>Instrucciones de Pago</h3>
                        <ol>
                            <li>Acude a cualquier tienda OXXO con este vale</li>
                            <li>Muestra el número de referencia: <strong>${data.numeroReferencia}</strong></li>
                            <li>Realiza el pago en efectivo por la cantidad de <strong>$${data.total} MXN</strong></li>
                            <li>Guarda tu recibo como comprobante de pago</li>
                            <li>Una vez confirmado el pago, te contactaremos para coordinar la entrega</li>
                        </ol>
                    </div>
                    
                    <div class="footer">
                        <p><strong>${data.empresa}</strong></p>
                        <p>Teléfono: ${data.telefono} | Email: ${data.email}</p>
                        <p>Este vale es válido por 7 días a partir de la fecha de emisión</p>
                    </div>
                </body>
                </html>
            `;
            
            // Crear ventana nueva para imprimir/descargar
            const printWindow = window.open('', '_blank');
            printWindow.document.write(htmlContent);
            printWindow.document.close();
            printWindow.print();
            
            // Cerrar el modal de pago
            closeModal('paymentModal');
            
            // Mostrar mensaje de confirmación
            alert('¡Vale generado exitosamente! El PDF se abrirá para descargar o imprimir.');
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Cerrar modales al hacer clic en X
            document.querySelectorAll('.close').forEach(closeBtn => {
                closeBtn.addEventListener('click', function() {
                    const modal = this.closest('.modal');
                    modal.style.display = 'none';
                });
            });

            // Cerrar modales al hacer clic fuera
            window.addEventListener('click', function(event) {
                if (event.target.classList.contains('modal')) {
                    event.target.style.display = 'none';
                }
            });

            // Botón de compra en el modal (solo para clientes logueados)
            const buyButton = document.getElementById('buyButton');
            if (buyButton) {
                buyButton.addEventListener('click', openPaymentModal);
            }

            // Botón de iniciar sesión para comprar
            const loginToBuyButton = document.getElementById('loginToBuyButton');
            if (loginToBuyButton) {
                loginToBuyButton.addEventListener('click', function() {
                    window.location.href = 'auth/login.php?redirect=product';
                });
            }

            // Botón de cotizar proyecto
            const quoteButton = document.getElementById('quoteButton');
            if (quoteButton) {
                quoteButton.addEventListener('click', function() {
                    window.location.href = 'cotizar.php';
                });
            }

            // Botón de descargar vale
            document.getElementById('downloadVoucher').addEventListener('click', generateOXXOVoucher);

            // Botón de cancelar pago
            document.getElementById('cancelPayment').addEventListener('click', function() {
                closeModal('paymentModal');
            });
        });
    </script>
</body>
</html>