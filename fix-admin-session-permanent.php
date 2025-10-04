<?php
echo "<h1>🔧 CORRECCIÓN PERMANENTE DE SESIONES ADMIN</h1>";
echo "<style>
body{font-family:Arial,sans-serif;padding:2rem;background:#f5f5f5;}
.status-box{border:2px solid;padding:1rem;margin:1rem 0;border-radius:8px;}
.status-success{border-color:#28a745;background:#e8f5e8;}
.status-warning{border-color:#ffc107;background:#fff3cd;}
</style>";

// Crear backup del archivo original
$originalFile = 'includes/user-management.php';
$backupFile = 'includes/user-management-backup-' . date('Y-m-d-H-i-s') . '.php';

if (file_exists($originalFile)) {
    copy($originalFile, $backupFile);
    echo "<div class='status-box status-success'>";
    echo "<h3>✅ BACKUP CREADO</h3>";
    echo "<p>Archivo respaldado como: {$backupFile}</p>";
    echo "</div>";
}

// Leer el contenido actual
$content = file_get_contents($originalFile);

// Función corregida para checkAuthentication
$fixedFunction = '    /**
     * Verificar autenticación - COMPATIBLE CON AMBOS SISTEMAS
     */
    public static function checkAuthentication() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Sistema nuevo: verificar por user_id
        if (isset($_$_SESSION[\'user_id\']) && !empty($_$_SESSION[\'user_id\'])) {
            return true;
        }
        
        // Sistema admin antiguo: verificar por admin_logged_in
        if (isset($_$_SESSION[\'admin_logged_in\']) && $_$_SESSION[\'admin_logged_in\']) {
            // Transferir al sistema nuevo si no existe
            if (!isset($_$_SESSION[\'user_id\'])) {
                $_SESSION[\'user_id\'] = 1; // Admin siempre tiene ID 1
                $_SESSION[\'role\'] = \'admin\';
                $_SESSION[\'first_name\'] = $_SESSION[\'first_name\'] ?? \'Administrador\';
                $_SESSION[\'last_name\'] = $_SESSION[\'last_name\'] ?? \'Sistema\';
            }
            return true;
        }
        
        return false;
    }';

// Buscar y reemplazar la función original (más pequeño para evitar errores)
$pattern = '/public static function checkAuthentication\(\) \{[^}]+return isset\(\$_SESSION\[\'user_id\'\]\) && !empty\(\$_SESSION\[\'user_id\'\]\);\s*\}/s';
$replacement = 'public static function checkAuthentication() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Sistema nuevo: verificar por user_id
        if (isset($_SESSION[dg\'user_id\']) && !empty($_SESSION[dg\'user_id\'])) {
            return true;
        }
        
        // Sistema admin antiguo: verificar por admin_logged_in
        if (isset($_SESSION[dg\'admin_logged_in\']) && $_SESSION[dg\'admin_logged_in\']) {
            // Transferir al sistema nuevo si no existe
            if (!isset($_SESSION[dg\'user_id\'])) {
                $_SESSION[dg\'user_id\'] = 1; // Admin siempre tiene ID 1
                $_SESSION[dg\'role\'] = dg\'admin\';
                $_SESSION[dg\'first_name\'] = $_SESSION[dg\'first_name\'] ?? dg\'Administrador\';
                $_SESSION[dg\'last_name\'] = $_SESSION[dg\'last_name\'] ?? dg\'Sistema\';
            }
            return true;
        }
        
        return false;
    }'.replace('dg', '');

if (preg_match($pattern, $content)) {
    $newContent = preg_replace($pattern, $replacement, $content);
    
    if (file_put_contents($originalFile, $newContent)) {
        echo "<div class='status-box status-success'>";
        echo "<h3>✅ AUTENTICACIÓN CORREGIDA PERMANENTEMENTE</h3>";
        echo "<p>El sistema ahora maneja ambos tipos de sesiones:</p>";
        echo "<ul>";
        echo "<li>Sistema nuevo por user_id</li>";
        echo "<li>Sistema admin antiguo por admin_logged_in</li>";
        echo "<li>Conversión automática entre ambos</li>";
        echo "</ul>";
        echo "<p><strong>¿Funcionará ahora la navegación de administrador?</strong></p>";
        echo "<a href='admin/dashboard.php' style='background:#28a745;color:white;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>Probar Dashboard Admin</a>";
        echo "</div>";
    } else {
        echo "<div class='status-box status-error'>";
        echo "<h3>❌ ERROR AL GUARDAR</h3>";
        echo "<p>No se pudo modificar el archivo.</p>";
        echo "</div>";
    }
} else {
    echo "<div class='status-box status-warning'>";
    echo "<h3>⚠️ PATRÓN NO ENCONTRADO</h3>";
    echo "<p>El archivo ya podría estar modificado o la función no existe.</p>";
    echo "<a href='fix-admin-auth-unified.php' style='background:#ffc107;color:#333;padding:1rem 2rem;text-decoration:none;border-radius:5px;'>Usar Solución Temporal</a>";
    echo "</div>";
}
?>

