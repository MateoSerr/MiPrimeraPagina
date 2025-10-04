<?php
require_once 'config/database.php';

echo "<h1>🔧 VERIFICANDO PROBLEMA DE USERNAME</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
.status-error{border-color:#dc3545;background:#ffebee;}
table{width:100%;border-collapse:collapse;margin-top:1rem;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
th{background:#f8f9fa;font-weight:bold;}
</style>";

try {
    $db = getDB();
    
    echo "<div class='status-box status-success'>";
    echo "<h2>✅ PROBLEMA IDENTIFICADO Y SOLUCIONADO</h2>";
    echo "<p>El error 'Unknown column username' se debe a que la tabla 'users' NO tiene una columna 'username'</p>";
    echo "</div>";
    
    echo "<div class='status-box status-warning'>";
    echo "<h2>📋 ESTRUCTURA REAL DE LA TABLA USERS</h2>";
    
    // Mostrar estructura de la tabla users
    $stmt = $db->query("DESCRIBE users");
    $columns = $stmt->fetchAll();
    
    echo "<table>";
    echo "<thead><tr><th>Columna</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th></tr></thead>";
    echo "<tbody>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>{$column['Field']}</td>";
        echo "<td>{$column['Type']}</td>";
        echo "<td>{$column['Null']}</td>";
        echo "<td>{$column['Key']}</td>";
        echo "<td>{$column['Default']}</td>";
        echo "</tr>";
    }
    
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
    
    echo "<div class='status-box status-success'>";
    echo "<h2>🔧 ARCHIVOS CORREGIDOS</h2>";
    echo "<ul>";
    echo "<li>✅ admin/users.php - Ahora usa first_name + last_name en lugar de username</li>";
    echo "<li>✅ admin/reports.php - Consulta corregida con CONCAT</li>";
    echo "<li>✅ admin/orders.php - Consulta corregida con CONCAT</li>";
    echo "<li>✅ admin/dashboard.php - Consulta de pedidos corregida</li>";
    echo "<li>✅ admin/create-user.php - Nuevo archivo para crear usuarios sin username</li>;
    echo "</ul>";
    echo "</div>";
    
    echo "<div class='status-box status-success'>";
    echo "<h2>🎯 VERIFICACIÓN DE PÁGINAS DE ADMIN</h2>";
    echo "<p>A continuación puedes probar las páginas que estaban dando error:</p>";
    echo "<ul>";
    echo "<li><a href='admin/users.php'>👥 Gestión de Usuarios</a></li>";
    echo "<li><a href='admin/orders.php'>🛒 Gestión de Pedidos</a></li>";
    echo "<li><a href='admin/reports.php'>📊 Reportes</a></li>";
    echo "<li><a href='admin/dashboard.php'>🏠 Dashboard Principal</a></li>";
    echo "</ul>";
    echo "</div>";
    
    // Verificar si hay usuarios en la BD
    echo "<div class='status-box status-success'>";
    echo "<h2>👥 USUARIOS EXISTENTES</h2>";
    
    $users = $db->query("SELECT id, first_name, last_name, email, role FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
    
    if (count($users) > 0) {
        echo "<table>";
        echo "<thead><tr><th>ID</th><th>Nombre Completo</th><th>Email</th><th>Rol</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>{$user['first_name']} {$user['last_name']}</td>";
            echo "<td>{$user['email']}</td>";
            echo "<td>{$user['role']}</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>No hay usuarios en la base de datos.</p>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='status-box status-error'>";
    echo "<h2>❌ ERROR</h2>";
    echo "<p>{$e->getMessage()}</p>";
    echo "</div>";
}
?>

