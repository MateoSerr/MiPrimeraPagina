<?php
// COMPARACIÓN ENTRE LOGIN DIRECTO (QUE FUNCIONA) VS LOGIN ORIGINAL (QUE FALLA)
echo "<h1>🔍 COMPARACIÓN: LOGIN DIRECTO VS LOGIN ORIGINAL</h1>";
echo "<style>
body{font:Arial;padding:2rem;background:#1a202c;color:white;}
.comparison{border:2px solid #3182ce;margin:1rem 0;border-radius:8px;overflow:hidden;}
.header{background:#3182ce;padding:1rem;font-weight:bold;}
.success{background:#276749;padding:1rem;}
.error{background:#742a2a;padding:1rem;}
.warning{background:#744210;padding:1rem;}
.code{background:#4a5568;padding:1rem;font-family:monospace;margin:0.5rem 0;}
.diff{background:#4a556820;padding:1rem;border-left:4px solid #ffc107;margin:0.5rem 0;}
</style>";

echo "<div class='success'>";
echo "<h3>✅ LOGIN DIRECTO: FUNCIONA</h3>";
echo "<p>URL: admin-login-direct.php</p>";
echo "<p>Estado: <strong>FUNCIONANDO CORRECTAMENTE</strong></p>";
echo "</div>";

echo "<div class='error'>";
echo "<h3>❌ LOGIN ORIGINAL: FALLA</h3>";
echo "<p>URL: admin/login.php</p>";
echo "<p>Estado: <strong>REDIRECCIONA A 403.PHP</strong></p>";
echo "</div>";

echo "<div class='comparison'>";
echo "<div class='header'>🔍 ANALIZANDO DIFERENCIAS CLAVE</div>";
displayComparison();
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['fix_original'] === 'yes') {
    echo "<div class='warning'>";
    echo "<h3>🔧 APLICANDO CORRECCIÓN AL LOGIN ORIGINAL...</h3>";
    
    // Leer el archivo original
    $originalContent = file_get_contents('admin/login.php');
    
    // Encontrar y reemplazar la redirección problemática
    $oldRedirect = "header('Location: ' . SITE_URL . '/admin/dashboard.php');";
    $newRedirect = "// REDIRECCIÓN SIMPLIFICADA PARA EVITAR PROBLEMAS\n        echo '<meta http-equiv=\"refresh\" content=\"0;url=dashboard.php\">';\n        echo '<p>Cargando dashboard admin...</p>';";
    
    $fixedContent = str_replace($oldRedirect, $newRedirect, $originalContent);
    
    // Crear backup
    file_put_contents('admin/login.php.backup', $originalContent);
    
    // Aplicar corrección
    if (file_put_contents('admin/login.php', $fixedContent)) {
        echo "<p style='color:#38a169;'>✅ Login original corregido</p>";
        echo "<p style='color:#38a169;'>✅ Backup creado en admin/login.php.backup</p>";
        
        echo "<div class='success'>";
        echo "<h4>🎉 CORRECCIÓN APLICADA</h4>";
        echo "<p><a href='admin/login.php' style='background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>🔑 PRUEBAR LOGIN ORIGINAL CORREGIDO</a></p>";
        echo "</div>";
    } else {
        echo "<p style='color:#e53e3e;'>❌ Error al aplicar corrección</p>";
    }
    
    echo "</div>";
} else {
    
    echo "<div class='warning'>";
    echo "<h3>🔧 CORREGIR EL LOGIN ORIGINAL</h3>";
    echo "<p><strong>Problema probable:</strong> La redirección con header() y SITE_URL causa problemas</p>";
    echo "<p><strong>Solución:</strong> Cambiar por redirección HTML simple</p>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='fix_original' value='yes'>";
    echo "<button type='submit' style='background:#e53e3e;color:white;padding:1rem 2rem;border:none;border-radius:5px;cursor:pointer;'>";
    echo "🔧 CORREGIR LOGIN ORIGINAL SOLO SI TIENES RAZÓN";
    echo "</button>";
    echo "</form>";
    
    echo "<p style='color:#ffc107;'><strong>⚠️ Esto modificará admin/login.php para que use la misma lógica que el login directo funcional</strong></p>";
    echo "</div>";
}

echo "<div class='diff'>";
echo "<h3>🔗 ENLACES DE PRUEBA:</h3>";
echo "<p><a href='admin/login.php' style='background:#e53e3e;color:white;padding:1rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🔑 LOGIN ORIGINAL PROBLEMÁTICO</a></p>";
echo "<p><a href='admin-login-direct.php' style='background:#38a169;color:white;padding:1rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>✅ LOGIN DIRECTO FUNCIONAL</a></p>";
echo "<p><a href='emergencia-admin-success.php' style='background:#3182ce;color:white;padding:1rem;text-decoration:none;border-radius:5px;margin:0.5rem;'>🚀 EMERGENCIA GARANTIZADA</a></p>";
echo "</div>";

function displayComparison() {
    echo "<div style='display:grid;grid-template-columns:1fr 1fr;gap:1rem;padding:1rem;'>";
    
    echo "<div>";
    echo "<h4 style='color:#38a169;'>✅ LOGIN DIRECTO (FUNCIONA):</h4>";
    echo "<div class='code'>";
    echo "// Variables mínimas esenciales<br>";
    echo "\$_SESSION['admin_logged_in'] = true;<br>";
    echo "\$_SESSION['user_id'] = 1;<br>";
    echo "\$_SESSION['role'] = 'admin';<br>";
    echo "\$_SESSION['user_name'] = 'Administrador';<br>";
    echo "\$_SESSION['user_role'] = 'admin';<br>";
    echo "<br>";
    echo "// Sin redirección compleja<br>";
    echo "// Solo enlaces directos";
    echo "</div>";
    echo "</div>";
    
    echo "<div>";
    echo "<h4 style='color:#e53e3e;'>❌ LOGIN ORIGINAL (FALLA):</h4>";
    echo "<div class='code'>";
    echo "// Múltiples variables de sesión<br>";
    echo "\$_SESSION['admin_logged_in'] = true;<br>";
    echo "\$_SESSION['admin_email'] = \$email; // ⚠️ VARIABLE ADICIONAL<br>";
    echo "\$_SESSION['user_id'] = 1;<br>";
    echo "\$_SESSION['role'] = 'admin';<br>";
    echo "\$_SESSION['username'] = 'admin'; // ⚠️ VARIABLE ADICIONAL<br>";
    echo "... más variables ...<br>";
    echo "<br>";
    echo "header('Location: ' . SITE_URL . '/admin/dashboard.php'); // ⚠️ REDIRECCIÓN PROBLEMÁTICA";
    echo "</div>";
    echo "</div>";
    
    echo "</div>";
    
    echo "<div class='code'>";
    echo "<strong>DIFERENCIAS CLAVE:</strong><br>";
    echo "1. Login original usa header() con SITE_URL<br>";
    echo "2. Login directo muestra enlaces HTML simples<br>";
    echo "3. Login original tiene más variables de sesión que pueden causar conflicto<br>";
    echo "4. Login original redirige a dashboard que tiene UserManager::getCurrentUser() problemático";
    echo "</div>";
}
?>

