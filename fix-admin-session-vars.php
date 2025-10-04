<?php
session_start();

// Corrección de variables de sesión para compatibilidad con UserManager
echo "<h1>🔧 CORRECCIÓN DE VARIABLES DE SESIÓN ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status{background:white;padding:1rem;margin:1rem 0;border-radius:8px;border-left:4px solid #007bff;}
.green{border-left-color:#28a745;background:#e8f5e8;}
.red{border-left-color:#dc3545;background:#ffebee;}
.fix{padding:1rem;margin:1rem 0;background:#fff3cd;border:1px solid #ffc107;border-radius:8px;}
.table{bounds-collapse;collapse;width:100%;margin:1rem 0;}
.th,.td{padding:12px;border:1px solid #ddd;text-align:left;}
.th{background:#f8f9fa;font-weight:bold;}
</style>";

echo "<div class='status'>";
echo "<h3>📋 VARIABLES DE SESIÓN ACTUALES:</h3>";
if (!empty($_SESSION)) {
    echo "<table class='table'>";
    echo "<tr><th class='th'>Variable</th><th class='th'>Valor</th></tr>";
    foreach ($_SESSION as $key => $value) {
        $color = '';
        if (strpos($key, 'admin_') === 0 || $key === 'user_id' || $key === 'role') {
            $color = "style='background:#e8f5e8;'";
        }
        echo "<tr {$color}><td class='td'>\$_SESSION['{$key}']</td><td class='td'>{$value}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>❌ No hay sesión activa</p>";
}
echo "</div>";

echo "<div class='fix'>";
echo "<h3>🔧 PROBLEMA IDENTIFICADO:</h3>";
echo "<p><strong>UserManager busca variables diferentes a las que crea el login de admin:</strong></p>";
echo "<ul>";
echo "<li>❌ UserManager busca: \$_SESSION['user_email'] → Admin crea: \$_SESSION['admin_email']</li>";
echo "<li>❌ UserManager busca: \$_SESSION['user_name'] → Admin crea: \$_SESSION['username']</li>";
echo "<li>❌ UserManager busca: \$_SESSION['user_role'] → Admin crea: \$_SESSION['role']</li>";
echo "<li>❌ UserManager busca: \$_SESSION['user_status'] → Admin NO crea esta variable</li>";
echo "</ul>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'fix_variables') {
    
    echo "<div class='status green'>";
    echo "<h3>🔧 APLICANDO CORRECCIONES...</h3>";
    
    // Crear variables compatibles con UserManager
    if (isset($_SESSION['admin_email'])) {
        $_SESSION['user_email'] = $_SESSION['admin_email'];
        echo "<p>✅ Creado user_email = admin_email</p>";
    }
    
    if (isset($_SESSION['username'])) {
        $_SESSION['user_name'] = $_SESSION['username'];
        echo "<p>✅ Creado user_name = username</p>";
    } elseif (isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
        $_SESSION['user_name'] = $_SESSION['first_name'] . ' ' . $_SESSION['last_name'];
        echo "<p>✅ Creado user_name = first_name + last_name</p>";
    }
    
    if (isset($_SESSION['role'])) {
        $_SESSION['user_role'] = $_SESSION['role'];
        echo "<p>✅ Creado user_role = role</p>";
    }
    
    // Crear user_status por defecto
    $_SESSION['user_status'] = 'active';
    echo "<p>✅ Creado user_status = 'active'</p>";
    
    echo "</div>";
    
    echo "<div class='status'>";
    echo "<h3>✅ VARIABLES CORREGIDAS:</h3>";
    echo "<table class='table'>";
    echo "<tr><th class='th'>Variable</th><th class='th'>Valor</th></tr>";
    foreach ($_SESSION as $key => $value) {
        echo "<tr><td class='td'>\$_SESSION['{$key}']</td><td class='td'>{$value}</td></tr>";
    }
    echo "</table>";
    echo "</div>";
    
    echo "<div class='status green'>";
    echo "<h3>🎉 CORRECCIÓN APLICADA EXITOSAMENTE</h3>";
    echo "<p><a href='admin/dashboard.php' style='background:#007bff;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>📊 PRUEBA EL DASHBOARD ADMIN</a></p>";
    echo "</div>";
    
} else {
    
    echo "<div class='fix'>";
    echo "<h3>🔧 APLICAR CORRECCIÓN:</h3>";
    echo "<form method='POST'>";
    echo "<input type='hidden' name='action' value='fix_variables'>";
    echo "<button type='submit' style='background:#28a745;color:white;padding:1rem 2rem;border:none;border-radius:5px;cursor:pointer;'>🔧 Corregir Variables de Sesión</button>";
    echo "</form>";
    echo "</div>";
    
    echo "<div class='status'>";
    echo "<h3>🔗 ENLACES PARA COMPARAR:</h3>";
    echo "<p><a href='admin/dashboard.php'>🎯 Dashboard Admin (actual)</a></p>";
    echo "<p><a href='debug-admin-login-exact.php'>🔍 Debug Login Exacto</a></p>";
    echo "</div>";
}
?>

