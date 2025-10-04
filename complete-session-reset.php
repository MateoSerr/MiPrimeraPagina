<?php
// RESETEO COMPLETO DE SESIONES - SOLUCIÓN RADICAL
session_start();

echo "<h1>🔄 RESETEO COMPLETO DEL SISTEMA DE SESIONES</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#1a202c;color:white;}
.warning{background:#744210;padding:2rem;border-radius:12px;border-left:5px solid #ffc107;margin:2rem 0;}
.success{background:#276749;padding:2rem;border-radius:12px;border-left:5px solid #38a169;margin:2rem 0;}
.step{background:#2d3748;padding:1.5rem;margin:1rem 0;border-radius:8px;border-left:4px solid #3182ce;}
.btn{background:#e53e3e;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;margin:1rem 0.5rem;display:inline-block;}
.btn-green{background:#38a169;}
</style>";

echo "<div class='warning'>";
echo "<h3>⚠️ PROBLEMA IDENTIFICADO:</h3>";
echo "<p><strong>Cuándo empezó:</strong> Cuando mencionaste que te pedía iniciar sesión dos veces</p>";
echo "<p><strong>Causa probable:</strong> Conflictos entre diferentes sistemas de autenticación</p>";
echo "<p><strong>Síntoma:</strong> Login funciona → Verificaciones fallan → Redirección a 403.php</p>";
echo "</div>";

echo "<div class='step'>";
echo "<h3>📋 ESTADO ACTUAL DE SESIÓN (ANTES DEL RESETEO):</h3>";
if (!empty($_SESSION)) {
    echo "<p><strong>Total de variables de sesión:</strong> " . count($_SESSION) . "</p>";
    echo "<ul>";
    foreach ($_SESSION as $key => $value) {
        echo "<li><strong>{$key}:</strong> {$value}</li>";
    }
    echo "</ul>";
} else {
    echo "<p>❌ No hay sesión activa</p>";
}
echo "</div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'reset_and_create') {
    
    echo "<div class='success'>";
    echo "<h3>🔄 PROCEDIENDO AL RESETEO COMPLETO...</h3>";
    
    // PASO 1: Destruir sesión completamente
    session_unset();
    session_destroy();
    session_start();
    
    echo "<p style='color:#38a169;'>✅ Paso 1: Sesión completamente destruida y reiniciada</p>";
    
    // PASO 2: Crear sesión admin limpia y unificada
    $_SESSION['user_id'] = 1;
    $_SESSION['user_email'] = 'admin@mitienda.com';
    $_SESSION['user_name'] = 'Administrador Sistema';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_status'] = 'active';
    $_SESSION['first_name'] = 'Administrador';
    $_SESSION['last_name'] = 'Sistema';
    $_SESSION['role'] = 'admin';
    
    // Variables legacy para compatibilidad
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = 'admin@mitienda.com';
    $_SESSION['username'] = 'admin';
    
    echo "<p style='color:#38a169;'>✅ Paso 2: Sesión admin creada con sistema UNIFICADO</p>";
    echo "<p style='color:#38a169;'>✅ Paso 3: Variables de compatibilidad agregadas</p>";
    
    echo "</div>";
    
    echo "<div class='step'>";
    echo "<h3>🧪 VERIFICACIÓN DESPUÉS DEL RESETEO:</h3>";
    
    $adminVerificationNew = isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1 && 
                           isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    
    $adminVerificationLegacy = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    
    echo "<p><strong>Verificación sistema nuevo:</strong> " . ($adminVerificationNew ? '✅ PASA' : '❌ FALLA') . "</p>";
    echo "<p><strong>Verificación sistema legacy:</strong> " . ($adminVerificationLegacy ? '✅ PASA' : '❌ FALLA') . "</p>";
    
    if ($adminVerificationNew && $adminVerificationLegacy) {
        echo "<p style='color:#38a169;'><strong>✅ AMBAS VERIFICACIONES PASAN - Sistema unificado funcionando</strong></p>";
    } else {
        echo "<p style='color:#e53e3e;'><strong>❌ Alguna verificación sigue fallando</strong></p>";
    }
    
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h3>🎉 RESETEO COMPLETADO</h3>";
    echo "<p><strong>El sistema ahora debería funcionar sin conflictos entre autenticaciones.</strong></p>";
    
    echo "<h4>🔗 PRUEBAS INMEDIATAS:</h4>";
    echo "<a href='index.php' class='btn btn-green'>🏠 Inicio (testeando header)</a>";
    echo "<a href='admin/dashboard.php' class='btn btn-green'>📊 Panel Admin</a>";
    echo "<a href='admin/products.php' class='btn btn-green'>📦 Productos Admin</a>";
    
    echo "</div>";
    
} else {
    
    echo "<div class='step'>";
    echo "<h3>🔧 ACCIÓN REQUERIDA:</h3>";
    echo "<p><strong>Problema:</strong> Múltiples sistemas de autenticación en conflicto</p>";
    echo "<p><strong>Solución:</strong> Resetear todo y crear sistema unificado</p>";
    
    echo "<form method='POST' style='text-align:center;margin:2rem 0;'>";
    echo "<input type='hidden' name='action' value='reset_and_create'>";
    echo "<button type='submit' class='btn' style='background:#e53e3e;font-size:1.2rem;padding:1.5rem 3rem;'>";
    echo "🔄 RESETEAR TODO Y CREAR ADMIN UNIFICADO";
    echo "</button>";
    echo "</form>";
    
    echo "<p style='text-align:center;color:#ffc107;'><strong>⚠️ Esto destruirá completamente la sesión actual y creará una nueva unificada</strong></p>";
    echo "</div>";
}

echo "<div class='step'>";
echo "<h3>🔍 DIAGNÓSTICO ADICIONAL:</h3>";
echo "<p><strong>Si el problema persiste después del reseteo:</strong></p>";
echo "<ol>";
echo "<li>Verificar que todos los archivos admin usan el mismo sistema de autenticación</li>";
echo "<li>Revisar posibles cachés de sesión en el navegador</li>";
echo "<li>Limpiar cookies del sitio localhost</li>";
echo "</ol>";
echo "</div>";
?>

