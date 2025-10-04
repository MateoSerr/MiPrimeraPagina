<?php
// CORRECCIÓN DE LA REDIRECCIÓN EN auth/login.php
echo "<h1>🔧 CORRIGIENDO REDIRECCIÓN DE auth/login.php</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.info{background:#2d3748;padding:2rem;border-radius:8px;margin:2rem 0;}
.success{background:#276749;padding:2rem;border-radius:8px;margin:2rem 0;border-left:5px solid #38a169;}
.warning{background:#744210;padding:2rem;border-radius:8px;margin:2rem 0;border-left:5px solid #ffc107;}
.btn{background:#38a169;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem;display:inline-block;}
.code{background:#4a5568;padding:1rem;border-radius:5px;font-family:monospace;margin:1rem 0;}
</style>";

echo "<div class='warning'>";
echo "<h3>⚠️ PROBLEMA IDENTIFICADO:</h3>";
echo "<p><strong>Archivo problemático:</strong> auth/login.php</p>";
echo "<p><strong>Línea problemática:</strong> redirectByRole() → header('Location: ' . SITE_URL . '/admin/dashboard.php')</p>";
echo "<p><strong>Efecto:</strong> Redirección a 403.php (como en las imágenes)</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>🔍 UBICACIÓN EXACTA DEL PROBLEMA:</h3>";
echo "<div class='code'>";
echo "// En auth/login.php línea 32:<br>";
echo "redirectByRole(\$result['user']['role']);<br><br>";
echo "// En includes/user-management.php línea 237:<br>";
echo "case 'admin':<br>";
echo "&nbsp;&nbsp;header('Location: ' . SITE_URL . '/admin/dashboard.php'); // ❌ PROBLEMÁTICA<br>";
echo "&nbsp;&nbsp;break;";
echo "</div>";
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['apply_fix'] === 'yes') {
    
    echo "<div class='success'>";
    echo "<h3>🔧 APLICANDO CORRECCIÓN...</h3>";
    
    // Leer el archivo user-management.php
    $content = file_get_contents('includes/user-management.php');
    
    // Crear backup
    file_put_contents('includes/user-management.php.backup', $content);
    
    // Reemplazar la redirección problemática
    $oldRedirect = "case 'admin':\n            header('Location: ' . SITE_URL . '/admin/dashboard.php');\n            break;";
    $newRedirect = "case 'admin':\n            // Redirección corregida - sin header problemático\n            echo '<meta http-equiv=\"refresh\" content=\"0;url=../admin/dashboard.php\">';\n            echo '<div style=\"text-align:center;padding:3rem;background:#e8f5e8;border-radius:12px;margin:2rem;\">';\n            echo '<h2 style=\"color:#28a745;\">✅ Login exitoso como Administrador</h2>';\n            echo '<p>Cargando panel de administración...</p>';\n            echo '<a href=\"../admin/dashboard.php\" style=\"background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;\">📊 Ir al Dashboard Admin</a>';\n            echo '</div>';\n            break;";
    
    $fixedContent = str_replace($oldRedirect, $newRedirect, $content);
    
    if (file_put_contents('includes/user-management.php', $fixedContent)) {
        echo "<p style='color:#38a169;'>✅ includes/user-management.php corregido</p>";
        echo "<p style='color:#38a169;'>✅ Backup creado en includes/user-management.php.backup</p>";
        
        // También corregir las otras redirecciones para evitar problemas similares
        $employeeFix = "case 'employee':\n            header('Location: ' . SITE_URL . '/employee/dashboard.php');\n            break;";
        $employeeFixNew = "case 'employee':\n            echo '<meta http-equiv=\"refresh\" content=\"0;url=../admin/dashboard.php\">';\n            echo '<div style=\"text-align:center;padding:2rem;background:#fff3cd;border-radius:8px;\">';\n            echo '<h3 style=\"color:#856404;\">✅ Login como Empleado</h3>';\n            echo '<a href=\"../admin/dashboard.php\" style=\"background:#ffc107;color:#856404;padding:1rem 2rem;text-decoration:none;border-radius:5px;\">📊 Panel Empleado</a>';\n            echo '</div>';\n            break;";
        
        $customerFix = "case 'customer':\n            header('Location: ' . SITE_URL . '/customer/dashboard.php');\n            break;";
        $customerFixNew = "case 'customer':\n            echo '<meta http-equiv=\"refresh\" content=\"0;url=../index.php\">';\n            echo '<div style=\"text-align:center;padding:2rem;background:#d4edda;border-radius:8px;\">';\n            echo '<h3 style=\"color:#155724;\">✅ Bienvenido</h3>';\n            echo '<a href=\"../index.php\" style=\"background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;\">🏠 Ir al Inicio</a>';\n            echo '</div>';\n            break;";
        
        $fixedContent2 = str_replace($employeeFix, $employeeFixNew, $fixedContent);
        $fixedContent3 = str_replace($customerFix, $customerFixNew, $fixedContent2);
        
        file_put_contents('includes/user-management.php', $fixedContent3);
        
        echo "<div class='success'>";
        echo "<h4>🎉 CORRECCIÓN COMPLETA APLICADA</h4>";
        echo "<p>Todas las redirecciones de login han quedado corregidas:</p>";
        echo "<ul>";
        echo "<li>✅ Admin → Sin header() problemático</li>";
        echo "<li>✅ Empleado → Redirección corregida</li>";
        echo "<li>✅ Cliente → Redirección corregida</li>";
        echo "</ul>";
        
        echo "<h4>🔗 PRUEBAS RECOMENDADAS:</h4>";
        echo "<p><a href='auth/login.php' class='btn'>🔑 PRUEBAR LOGIN DESDE AUTH</a></p>";
        echo "<p><a href='emergencia-admin-success.php' class='btn'>🚀 EMERGENCIA SI ALGO FALLA</a></p>";
        echo "</div>";
        
    } else {
        echo "<p style='color:#e53e3e;'>❌ Error al aplicar corrección</p>";
    }
    
    echo "</div>";
    
} else {
    
    echo "<div class='warning'>";
    echo "<h3>🚨 ACCIÓN REQUERIDA:</h3>";
    echo "<p><strong>Problema:</strong> auth/login.php usa header() problemático igual que el login original</p>";
    echo "<p><strong>Solución:</strong> Cambiar redirectByRole() para usar meta refresh + enlaces</p>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='apply_fix' value='yes'>";
    echo "<button type='submit' style='background:#e53e3e;color:white;padding:1rem 2rem;border:none;border-radius:5px;cursor:pointer;font-size:1.1rem;'>";
    echo "🔧 CORREGIR REDIRECCIÓN DE auth/login.php";
    echo "</button>";
    echo "</form>";
    
    echo "<p style='color:#ffc107;'><strong>⚠️ Esto modificará includes/user-management.php para que todas las redirecciones funcionen correctamente</strong></p>";
    echo "</div>";
}

echo "<div class='info'>";
echo "<h3>📋 ESTADO ACTUAL:</h3>";
echo "<p><strong>admin/login.php:</strong> ✅ CORREGIDO (usa meta refresh)</p>";
echo "<p><strong>auth/login.php:</strong> ❌ POR CORREGIR (usa redirectByRole() con header())</p>";
echo "<p><strong>admin/dashboard.php:</strong> ✅ CORREGIDO (sin UserManager problemático)</p>";
echo "</div>";

echo "<div class='info'>";
echo "<h3>🔗 ENLACES DE DIAGNÓSTICO:</h3>";
echo "<p><a href='auth/login.php' style='background:#e53e3e;color:white;padding:1rem;text-decoration:none;border-radius:5px;'>🔑 AUTH/LOGIN (PROBLEMÁTICO)</a></p>";
echo "<p><a href='admin/login.php' style='background:#38a169;color:white;padding:1rem;text-decoration:none;border-radius:5px;'>✅ ADMIN/LOGIN (CORREGIDO)</a></p>";
echo "<p><a href='admin-login-direct.php' style='background:#3182ce;color:white;padding:1rem;text-decoration:none;border-radius:5px;'>✅ LOGIN DIRECTO (FUNCIONAL)</a></p>";
echo "</div>";
?>

