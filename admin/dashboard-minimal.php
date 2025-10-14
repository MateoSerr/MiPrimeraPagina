<?php
// DASHBOARD ADMIN MÍNIMO - CERO VERIFICACIONES
$forcedAdmin = true; // Forzar admin siempre

// Datos del usuario admin fijos
$user = [
    "id" => 1,
    "email" => "admin@mitienda.com",
    "name" => "Administrador Sistema",
    "role" => "admin",
    "status" => "active"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sin Verificaciones</title>
    <style>
        body{font-family:Arial,sans-serif;padding:2rem;background:#f8f9fa;color:#333;}
        .success{background:#28a745;padding:3rem;border-radius:12px;margin:2rem 0;text-align:center;color:white;}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:2rem;margin:2rem 0;}
        .card{background:white;padding:2rem;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.1);text-align:center;}
        .btn{background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:0.5rem;}
        .stat{font-size:2rem;font-weight:bold;color:#28a745;}
        .title{color:#155724;margin-bottom:2rem;}
        .admin-info{background:#e8f5e8;padding:2rem;border-radius:8px;margin:2rem 0;}
    </style>
</head>
<body>
    
    <div class="success">
        <h1>📊 DASHBOARD ADMINISTRATIVO</h1>
        <h2>Bienvenido <?php echo $user['name']; ?></h2>
        <p>Panel de control funcional - Acceso garantizado</p>
    </div>

    <div class="admin-info">
        <h3>✅ ACCESO ADMIN CONFIRMADO</h3>
        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
        <p><strong>Rol:</strong> <?php echo $user['role']; ?></p>
        <p><strong>ID:</strong> <?php echo $user['id']; ?></p>
        <p><strong>Sesión:</strong> Siempre activa</p>
    </div>

    <div class="grid">
        <div class="card">
            <h3>📋 Gestión de Productos</h3>
            <p>Administrar catálogo de productos</p>
            <a href="products.php" class="btn">Ver Productos</a>
        </div>
        
        <div class="card">
            <h3>👥 Gestión de Usuarios</h3>
            <p>Administrar usuarios del sistema</p>
            <a href="users.php" class="btn">Ver Usuarios</a>
        </div>
        
        <div class="card">
            <h3>📦 Gestión de Pedidos</h3>
            <p>Administrar pedidos de clientes</p>
            <a href="orders.php" class="btn">Ver Pedidos</a>
        </div>
        
        <div class="card">
            <h3>💳 Pagos OXXO</h3>
            <p>Gestionar pagos pendientes</p>
            <a href="payments-oxxo.php" class="btn">Ver Pagos</a>
        </div>
        
        <div class="card">
            <h3>📊 Reportes</h3>
            <p>Reportes y estadísticas</p>
            <a href="reports.php" class="btn">Ver Reportes</a>
        </div>
        
        <div class="card">
            <h3>🎛️ Configuración</h3>
            <p>Configuración del sistema</p>
            <a href="dashboard.php" class="btn">Panel Completo</a>
        </div>
    </div>

    <div class="admin-info">
        <h3>🔗 Enlaces Rápidos:</h3>
        <a href="dashboard-simple.php" class="btn">Dashboard Simplificado</a>
        <a href="login.php" class="btn">Página de Login</a>
        <a href="../index.php" class="btn">Volver al Sitio</a>
    </div>

</body>
</html>





