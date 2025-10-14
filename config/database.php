<?php
/**
 * Configuración de la base de datos
 */

// Configuración de la base de datos
define('DB_HOST', '66.225.201.137');
define('DB_NAME', 'qwsuvdzd_impresion3dGDL');
define('DB_USER', 'qwsuvdzd_impresion3dGDL');
define('DB_PASS', 'G4dalaja02554*');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('SITE_URL', 'http://localhost/TiendaEnLinea-main');
define('SITE_NAME', 'Impresión 3D GDL');
define('ADMIN_EMAIL', 'admin@impresion3dgdl.com');

// La configuración de sesiones se maneja en config/session.php

/**
 * Conexión a la base de datos
 */
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $this->connection = new PDO($dsn, DB_USER, DB_PASS);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
}

// Función helper para obtener la conexión
function getDB() {
    return Database::getInstance()->getConnection();
}
?>
