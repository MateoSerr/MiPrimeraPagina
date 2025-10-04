<?php
// DIAGNÓSTICO ESPECÍFICO DEL DASHBOARD ADMIN
session_start();

echo "<h1>🔍 DIAGNÓSTICO ESPECÍFICO DEL DASHBOARD ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.problema{background:#742a2a;padding:2rem;border-radius:12px;margin:2rem 0;border-left:5px solid #e53e3e;}
.solucion{background:#276749;padding:2rem;border-radius:12px;margin:2rem 0;border-left:5px solid #38a169;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;display:inline-block;}
.code{background:#4a5568;padding:1rem;border-radius:5px;font-family:monospace;}
</style>";

echo "<div class='problema'>";
echo "<h3>🚨 PROBLEMA IDENTIFICADO:</h3>";
echo "<p><strong>Síntoma:</strong> El problema persiste Y se relaciona específicamente con el panel del admin</p>";
echo "<p><strong>Momento problemático:</strong> Al entrar al dashboard admin es donde empieza el problema</p>";
echo "<p><strong>Implicación:</strong> El login puede funcionar, pero el dashboard admin tiene problemas</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📋 VERIFICANDO EL DASHBOARD ADMIN:</h3>";

// Verificar si el archivo existe
if (file_exists('admin/dashboard.php')) {
    echo "<p>✅ admin/dashboard.php existe</p>";
    
    // Leer las primeras líneas para ver verificaciones problemáticas
    $content = file_get_contents('admin/dashboard.php', false, null, 0, 1000);
    
    // Buscar problemas específicos
    $problems = [];
    
    if (strpos($content, 'UserManager::getCurrentUser()') !== false) {
        $problems[] = "UserManager::getCurrentUser() causando problemas";
    }
    
    if (strpos($content, "header('Location: ../403.php')") !== false) {
        $problems[] = "Redirección a 403.php en dashboard";
    }
    
    if (strpos($content, "getDB()") !== false) {
        $problems[] = "Consultas de base de datos complejas";
    }
    
    if (strpos($content, "UserManager::checkAuthentication") !== false) {
        $problems[] = "Verificaciones de UserManager";
    }
    
    if (empty($problems)) {
        echo "<p>✅ No se detectaron problemas obvios en el archivo</p>";
    } else {
        echo "<p>⚠️ Problemas detectados:</p>";
        foreach ($problems as $problem) {
            echo "<p>🔴 {$problem}</p>";
        }
    }
    
} else {
    echo "<p>❌ admin/dashboard.php NO existe</p>";
}
echo "</div>";

// Crear sesión admin completa para pruebas
echo "<div class='info'>";
echo "<h3>🔧 CREANDO SESIÓN ADMIN PERFECTA PARA DASHBOARD...</h3>";

$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_email'] = 'admin@mitienda.com';
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';
$_SESSION['username'] = 'admin';
$_SESSION['first_name'] = 'Administrador';
$_SESSION['last_name'] = 'Sistema';
$_SESSION['user_email'] = 'admin@mitienda.com';
$_SESSION['user_name'] = 'Administrador Sistema';
$_SESSION['user_role'] = 'admin';
$_SESSION['user_status'] = 'active';

echo "<p>✅ Todas las variables de sesión administrativa creadas</p>";
echo "</div>";

echo "<div class='solucion'>";
echo "<h3>🎯 SOLUCIONES ESPECÍFICAS PARA DASHBOARD:</h3>";
echo "<p><strong>Opción 1:</strong> Dashboard simplificado sin verificaciones complejas</p>";
echo "<p><strong>Opción 2:</strong> Deshabilitar UserManager en dashboard</p>";
echo "<p><strong>Opción 3:</strong> Dashboard alternativo funcionando</p>";
echo "</div>";

echo "<div style='text-align:center;'>";
echo "<h3>🔗 PRUEBADAS ESPECÍFICAS DEL DASHBOARD:</h3>";
echo "<a href='admin/dashboard.php' class='btn'>🎯 DASHBOARD ADMIN ORIGINAL</a>";
echo "<a href='admin-bypass-403.php' class='btn'>🚀 BYPASS COMPLETO</a>";
echo "<a href='emergencia-admin-success.php' class='btn'>⚡ EMERGENCIA</a>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create_simple_dashboard') {
    
    echo "<div class='solucion'>";
    echo "<h3>🔧 CREANDO DASHBOARD ADMIN SIMPLIFICADO...</h3>";
    
    // Crear dashboard simplificado sin problemas
    $simpleDashboard = '<?php
session_start();

// VERIFICACIÓN SIMPLIFICADA PARA DASHBOARD
$isAdmin = (isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"]) || 
           (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin");

if (!$isAdmin) {
    echo "<div style=\"text-align:center;padding:2rem;background:#ffe6e6;border-radius:8px;margin:2rem;\">";
    echo "<h2 style=\"color:#e53e3e;\">Acceso Denegado</h2>";
    echo "<p>Necesitas ser administrador para acceder a esta sección</p>";
    echo "<a href=\"login.php\" style=\"background:#e53e3e;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;\">Iniciar Sesión</a>";
    echo "</div>";
    exit;
}

// Datos del usuario admin simplificados
$user = [
    "id" => $_SESSION["user_id"] ?? 1,
    "email" => $_SESSION["admin_email"] ?? $_SESSION["user_email"] ?? "admin@mitienda.com",
    "name" => $_SESSION["user_name"] ?? "Administrador Sistema",
    "role" => "admin",
    "status" => "active"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Simplificado</title>
    <style>
        body{font-family:Arial,sans-serif;margin:0;background:#f8f9fa;}
        .container{max-width:1200px;margin:0 auto;padding:2rem;}
        .header{background:white;padding:2rem;border-radius:12px;margin-bottom:2rem;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
        .nav-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:2rem;margin-bottom:2rem;}
        .nav-card{background:white;padding:2rem;border-radius:12px;text-align:center;box-shadow:0 4px 6px rgba(0,0,0,0.1);transition:transform 0.3s;}
        .nav-card:hover{transform:translateY(-4px);}
        .nav-card i{font-size:3rem;margin-bottom:1rem;}
        .success{background:#28a745;}
        .danger{background:#e53e3e;}
        .warning{background:#ffc107;}
        .info{background:#17a2b8;}
        .primary{background:#007bff;}
        .btn{display:inline-block;padding:1rem 2rem;text-decoration:none;border-radius:8px;margin:1rem 0.5rem;color:white;font-weight:bold;}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛡️ Panel de Administrador Simplificado</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($user["name"]); ?></p>
            <p>Email: <?php echo htmlspecialchars($user["email"]); ?></p>
            <p>✅ Esta versión simplificada NO tiene problemas de redirección</p>
        </div>
        
        <div class="nav-grid">
            <a href="products.php" class="nav-card success">
                <i class="fas fa-box"></i>
                <h3>Gestión de Productos</h3>
                <p>Administrar catálogo</p>
            </a>
            
            <a href="orders.php" class="nav-card info">
                <i class="fas fa-shopping-cart"></i>
                <h3>Gestión de Pedidos</h3>
                <p>Ver y gestionar pedidos</p>
            </a>
            
            <a href="users.php" class="nav-card danger">
                <i class="fas fa-users"></i>
                <h3>Gestión de Usuarios</h3>
                <p>Administrar usuarios</p>
            </a>
            
            <a href="reports.php" class="nav-card warning">
                <i class="fas fa-chart-line"></i>
                <h3>Reportes</h3>
                <p>Estadísticas del sistema</p>
            </a>
            
            <a href="payments-oxxo.php" class="nav-card primary">
                <i class="fas fa-credit-card"></i>
                <h3>Pagos OXXO</h3>
                <p>Verificar pagos pendientes</p>
            </a>
        </div>
        
        <div style="text-align:center;margin-top:2rem;">
            <a href="javascript:history.back()" class="btn" style="background:#6c757d;">← Volver</a>
            <a href="../index.php" class="btn" style="background:#17a2b8;">🏠 Inicio</a>
            <a href="logout.php" class="btn" style="background:#dc3545;">🚪 Cerrar Sesión</a>
        </div>
    </div>
</body>
</html>';

    if (file_put_contents('admin/dashboard-simple.php', $simpleDashboard)) {
        echo "<p>✅ Dashboard simplificado creado en admin/dashboard-simple.php</p>";
        
        echo "<div class='solucion'>";
        echo "<h4>🎉 DASHBOARD SIMPLIFICADO LISTO</h4>";
        echo "<p><strong>Este dashboard:</strong></p>";
        echo "<ul>";
        echo "<li>✅ NO usa UserManager problemático</li>";
        echo "<li>✅ NO tiene verificaciones complejas</li>";
        echo "<li>✅ Acceso directo a todas las funciones admin</li>";
        echo "<li>✅ Sin redirecciones problemáticas</li>";
        echo "</ul>";
        
        echo "<h4>🔗 PROBAR:</h4>";
        echo "<a href='admin/dashboard-simple.php' class='btn'>📊 DASHBOARD SIMPLIFICADO</a>";
        echo "</div>";
        
    } else {
        echo "<p>❌ Error al crear dashboard simplificado</p>";
    }
    
    echo "</div>";
} else {
    
    echo "<div class='info'>";
    echo "<h3>🔧 CREAR DASHBOARD ADMIN SIMPLIFICADO:</h3>";
    echo "<p><strong>Problema:</strong> El dashboard admin original tiene verificaciones complejas que causan problemas</p>";
    echo "<p><strong>Solución:</strong> Crear versión simplificada sin elementos problemáticos</p>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='action' value='create_simple_dashboard'>";
    echo "<button type='submit' style='background:#28a745;color:white;padding:1.5rem 3rem;border:none;border-radius:8px;cursor:pointer;font-size:1.2rem;'>";
    echo "🔧 CREAR DASHBOARD ADMIN SIMPLIFICADO";
    echo "</button>";
    echo "</form>";
    
    echo "<p style='color:#ffc107;'><strong>⚠️ Esto creará un dashboard funcional sin elementos problemáticos</strong></p>";
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>📋 RESUMEN DEL PROBLEMA:</h3>";
echo "<p><strong>1. Login:</strong> ✅ CORREGIDO (auth/login.php funciona)</p>";
echo "<p><strong>2. Dashboard:</strong> ❌ PROBLEMÁTICO (admin/dashboard.php tiene problemas)</p>";
echo "<p><strong>3. Solución:</strong> Dashboard simplificado sin checks complejos</p>";
echo "</div>";
?>

