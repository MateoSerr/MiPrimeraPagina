<?php
require_once '../config/session.php';
require_once '../config/database.php';

session_start();

// Verificar si el usuario es admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Configuración';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - Panel Admin'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .admin-container { max-width: 1200px; margin: 2rem auto; padding: 0 2rem; }
        .admin-card { background: white; border-radius: 10px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .settings-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin: 2rem 0; }
        .setting-group { border: 2px solid #eee; padding: 1.5rem; border-radius: 8px; }
        .setting-group h3 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin: 0.25rem; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-info { background: #17a2b8; color: white; }
        .btn-warning { background: #ffc107; color: black; }
        .status-indicator { padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .status-maintenance { background: #fff3cd; color: #856404; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-card">
            <h1><i class="fas fa-cog"></i> Configuración del Sistema</h1>
            <p>Ajustes del sistema y parámetros globales</p>
            
            <nav style="margin: 1rem 0;">
                <a href="dashboard.php" class="btn btn-info"><i class="fas fa-home"></i> Panel Principal</a>
                <a href="#general" class="btn btn-primary"><i class="fas fa-globe"></i> General</a>
                <a href="#email" class="btn btn-success"><i class="fas fa-envelope"></i> Email</a>
                <a href="#backup" class="btn btn-warning"><i class="fas fa-database"></i> Backup</a>
            </nav>
        </div>

        <div class="settings-grid">
            <!-- Configuración General -->
            <div class="admin-card">
                <div class="setting-group" id="general">
                    <h3><i class="fas fa-globe"></i> Configuración General</h3>
                    
                    <div class="form-group">
                        <label for="site_name">Nombre del Sitio:</label>
                        <input type="text" id="site_name" value="<?php echo SITE_NAME; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="site_url">URL del Sitio:</label>
                        <input type="url" id="site_url" value="<?php echo SITE_URL; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="currency">Moneda:</label>
                        <select id="currency">
                            <option value="USD" selected>USD ($)</option>
                            <option value="MXN">MXN ($)</option>
                            <option value="EUR">EUR (€)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="timezone">Zona Horaria:</label>
                        <select id="timezone">
                            <option value="America/Mexico_City" selected>México</option>
                            <option value="America/New_York">Nueva York</option>
                            <option value="Europe/Madrid">Madrid</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="products_per_page">Productos por Página:</label>
                        <input type="number" id="products_per_page" value="12" min="6" max="24">
                    </div>
                    
                    <button class="btn btn-success" onclick="saveGeneralSettings()">
                        <i class="fas fa-save"></i> Guardar Configuración
                    </button>
                </div>
            </div>
            
            <!-- Configuración de Email -->
            <div class="admin-card">
                <div class="setting-group" id="email">
                    <h3><i class="fas fa-envelope"></i> Configuración de Email</h3>
                    
                    <div class="form-group">
                        <label for="smtp_host">Servidor SMTP:</label>
                        <input type="text" id="smtp_host" value="<?php echo SMTP_HOST; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="smtp_port">Puerto SMTP:</label>
                        <input type="number" id="smtp_port" value="<?php echo SMTP_PORT; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="smtp_username">Usuario SMTP:</label>
                        <input type="email" id="smtp_username" value="<?php echo SMTP_USERNAME; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="from_email">Email de Origen:</label>
                        <input type="email" id="from_email" value="<?php echo FROM_EMAIL; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="from_name">Nombre de Origen:</label>
                        <input type="text" id="from_name" value="<?php echo FROM_NAME; ?>">
                    </div>
                    
                    <button class="btn btn-primary" onclick="testEmailConfig()">
                        <i class="fas fa-paper-plane"></i> Probar Configuración
                    </button>
                    
                    <button class="btn btn-success" onclick="saveEmailSettings()">
                        <i class="fas fa-save"></i> Guardar Email
                    </button>
                </div>
            </div>
            
            <!-- Estado del Sistema -->
            <div class="admin-card">
                <div class="setting-group">
                    <h3><i class="fas fa-server"></i> Estado del Sistema</h3>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Versión PHP:</strong> <?php echo PHP_VERSION; ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Servidor:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Apache'; ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Base de Datos:</strong> 
                        <span class="status-indicator status-active">Conectada</span>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Modo de Desarrollo:</strong> 
                        <?php if (APP_ENV === 'development'): ?>
                            <span class="status-indicator status-maintenance">Desarrollo</span>
                        <?php else: ?>
                            <span class="status-indicator status-active">Producción</span>
                        <?php endif; ?>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Espacio Disponible:</strong> 
                        <?php echo round((disk_free_space('.') / 1024 / 1024 / 1024), 2); ?> GB
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong>Memoria PHP:</strong> 
                        <?php echo ini_get('memory_limit'); ?>
                    </div>
                    
                    <button class="btn btn-info" onclick="refreshSystemStatus()">
                        <i class="fas fa-sync"></i> Actualizar Estado
                    </button>
                </div>
            </div>
            
            <!-- Mantenimiento -->
            <div class="admin-card">
                <div class="setting-group">
            <h3><i class="fas fa-tools"></i> Mantenimiento</h3>
            
            <div style="margin-bottom: 1rem;">
                <label for="maintenance_mode">Modo de Mantenimiento:</label>
                <select id="maintenance_mode" onchange="toggleMaintenance()">
                    <option value="0">Desactivado</option>
                    <option value="1">Activado</option>
                </select>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label>Herramientas de Limpieza:</label>
                <div>
                    <button class="btn btn-warning" onclick="clearCache()">
                        <i class="fas fa-broom"></i> Limpiar Cache
                    </button>
                </div>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label>Optimización Base de Datos:</label>
                <div>
                    <button class="btn btn-info" onclick="optimizeDatabase()">
                        <i class="fas fa-database"></i> Optimizar BD
                    </button>
                </div>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label>Logs del Sistema:</label>
                <div>
                    <button class="btn btn-primary" onclick="viewLogs()">
                        <i class="fas fa-file-alt"></i> Ver Logs
                    </button>
                </div>
            </div>
                </div>
            </div>
            
            <!-- Backup -->
            <div class="admin-card" id="backup">
                <div class="setting-group">
                    <h3><i class="fas fa-database"></i> Respaldos y Seguridad</h3>
                    
                    <div class="form-group">
                        <label for="backup_frequency">Frecuencia de Backup:</label>
                        <select id="backup_frequency">
                            <option value="daily" selected>Diario</option>
                            <option value="weekly">Semanal</option>
                            <option value="monthly">Mensual</option>
                        </select>
                    </div>
                    
                    <div style="margin: 1rem 0;">
                        <button class="btn btn-success" onclick="createBackup()">
                            <i class="fas fa-save"></i> Crear Backup Ahora
                        </button>
                        
                        <button class="btn btn-info" onclick="restoreBackup()">
                            <i class="fas fa-undo"></i> Restaurar Backup
                        </button>
                    </div>
                    
                    <div style="margin: 1rem 0;">
                        <label>Seguridad:</label>
                        <div>
                            <button class="btn btn-warning" onclick="updateSecurityKeys()">
                                <i class="fas fa-key"></i> Actualizar Llaves
                            </button>
                            
                            <button class="btn btn-danger" onclick="clearSessions()">
                                <i class="fas fa-sign-out-alt"></i> Limpiar Sesiones
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Configuración Avanzada -->
            <div class="admin-card">
                <div class="setting-group">
                    <h3><i class="fas fa-code"></i> Configuración Avanzada</h3>
                    
                    <div class="form-group">
                        <label for="upload_max_size">Tamaño Máx. Subida:</label>
                        <input type="text" id="upload_max_size" value="<?php echo ini_get('upload_max_filesize'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="execution_time">Tiempo Máx. Ejecución:</label>
                        <input type="text" id="execution_time" value="<?php echo ini_get('max_execution_time'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="error_reporting">Mostrar Errores:</label>
                        <select id="error_reporting">
                            <option value="1">Desarrollo (Mostrar todos)</option>
                            <option value="0">Producción (Ocultar)</option>
                        </select>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <label>APIs y Servicios:</label>
                        <div>
                            <button class="btn btn-info" onclick="apiSettings()">
                                <i class="fas fa-plug"></i> APIs
                            </button>
                            
                            <button class="btn btn-primary" onclick="paymentGateway()">
                                <i class="fas fa-credit-card"></i> Pasarelas Pago
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Guardar configuración general
        function saveGeneralSettings() {
            const settings = {
                site_name: document.getElementById('site_name').value,
                site_url: document.getElementById('site_url').value,
                currency: document.getElementById('currency').value,
                timezone: document.getElementById('timezone').value,
                products_per_page: document.getElementById('products_per_page').value
            };
            
            fetch('update-settings.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(settings)
            })
            .then(response => response.json())
            .then(data => {
                alert(data.success ? 'Configuración guardada' : 'Error: ' + data.message);
            });
        }
        
        // Probar configuración de email
        function testEmailConfig() {
            const emailConfig = {
                smtp_host: document.getElementById('smtp_host').value,
                smtp_port: document.getElementById('smtp_port').value,
                smtp_username: document.getElementById('smtp_username').value,
                from_email: document.getElementById('from_email').value,
                from_name: document.getElementById('from_name').value
            };
            
            fetch('test-email.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(emailConfig)
            })
            .then(response => response.json())
            .then(data => {
                alert(data.success ? 'Email de prueba enviado correctamente' : 'Error: ' + data.message);
            });
        }
        
        // Funciones de mantenimiento
        function toggleMaintenance() {
            const mode = document.getElementById('maintenance_mode').value;
            alert('Modo de mantenimiento ' + (mode === '1' ? 'activado' : 'desactivado') + '\n(Funcionalidad en desarrollo)');
        }
        
        function clearCache() {
            alert('Cache limpiado\n(Funcionalidad en desarrollo)');
        }
        
        function optimizeDatabase() {
            alert('Base de datos optimizada\n(Funcionalidad en desarrollo)');
        }
        
        function viewLogs() {
            alert('Abriendo logs del sistema\n(Funcionalidad en desarrollo)');
        }
        
        function createBackup() {
            alert('Creando backup de la base de datos\n(Funcionalidad en desarrollo)');
        }
        
        function restoreBackup() {
            alert('Restaurando desde backup\n(Funcionalidad en desarrollo)');
        }
        
        function updateSecurityKeys() {
            alert('Llaves de seguridad actualizadas\n(Funcionalidad en desarrollo)');
        }
        
        function clearSessions() {
            alert('Sesiones limpiadas\n(Funcionalidad en desarrollo)');
        }
        
        function apiSettings() {
            alert('Configuración de APIs\n(Funcionalidad en desarrollo)');
        }
        
        function paymentGateway() {
            alert('Configuración de pasarelas de pago\n(Funcionalidad en desarrollo)');
        }
        
        function refreshSystemStatus() {
            location.reload();
        }
        
        // Guardar configuración de email
        function saveEmailSettings() {
            alert('Configuración de email guardada\n(Funcionalidad en desarrollo)');
        }
    </script>
</body>
</html>





