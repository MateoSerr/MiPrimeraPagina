<?php
/**
 * Configuración general de la aplicación
 */

// Configuración de la aplicación
define('APP_NAME', 'Mi Tienda Online');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // development, production

// Configuración de URLs
define('SITE_URL', 'http://localhost/TiendaEnLinea-main');
define('ADMIN_URL', SITE_URL . '/admin');

// Configuración de archivos
define('UPLOAD_PATH', __DIR__ . '/../assets/images/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Configuración de paginación
define('PRODUCTS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Configuración de sesiones
define('SESSION_LIFETIME', 3600); // 1 hora
define('REMEMBER_ME_LIFETIME', 30 * 24 * 3600); // 30 días

// Configuración de seguridad
define('CSRF_TOKEN_LIFETIME', 3600);
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutos

// Configuración de email
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'tu-email@gmail.com');  // ← CAMBIA POR TU GMAIL
define('SMTP_PASSWORD', 'tu-contraseña-de-app'); // ← CAMBIA POR TU CONTRASEÑA DE APP
define('FROM_EMAIL', 'tu-email@gmail.com');      // ← CAMBIA POR TU GMAIL
define('FROM_NAME', 'Mi Tienda Online');

// Configuración de caché
define('CACHE_ENABLED', false);
define('CACHE_LIFETIME', 3600);

// Configuración de logs
define('LOG_ENABLED', true);
define('LOG_PATH', __DIR__ . '/../logs/');
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR

// Configuración de moneda
define('CURRENCY_CODE', 'USD');
define('CURRENCY_SYMBOL', '$');
define('CURRENCY_DECIMAL_PLACES', 2);

// Configuración de envío
define('FREE_SHIPPING_MINIMUM', 100);
define('SHIPPING_COST', 0);
define('SHIPPING_DAYS', '2-3');

// Configuración de impuestos
define('TAX_RATE', 16); // 16%

// Configuración de productos
define('MAX_CART_QUANTITY', 99);
define('FEATURED_PRODUCTS_LIMIT', 6);
define('RELATED_PRODUCTS_LIMIT', 4);

// Configuración de reseñas
define('REVIEWS_ENABLED', true);
define('REVIEWS_MODERATION', true);

// Configuración de wishlist
define('WISHLIST_ENABLED', true);
define('MAX_WISHLIST_ITEMS', 50);

// Configuración de cupones
define('COUPONS_ENABLED', true);
define('COUPON_CODE_LENGTH', 8);

// Configuración de notificaciones
define('EMAIL_NOTIFICATIONS', true);
define('SMS_NOTIFICATIONS', false);

// Configuración de API
define('API_ENABLED', false);
define('API_RATE_LIMIT', 100); // requests per hour

// Configuración de mantenimiento
define('MAINTENANCE_MODE', false);
define('MAINTENANCE_MESSAGE', 'El sitio está en mantenimiento. Volveremos pronto.');

// Configuración de backup
define('BACKUP_ENABLED', true);
define('BACKUP_FREQUENCY', 'daily'); // daily, weekly, monthly
define('BACKUP_RETENTION_DAYS', 30);

// Configuración de analytics
define('GOOGLE_ANALYTICS_ID', '');
define('FACEBOOK_PIXEL_ID', '');

// Configuración de redes sociales
define('FACEBOOK_URL', '');
define('TWITTER_URL', '');
define('INSTAGRAM_URL', '');
define('YOUTUBE_URL', '');

// Configuración de SEO
define('DEFAULT_META_TITLE', 'Mi Tienda Online - Los Mejores Productos');
define('DEFAULT_META_DESCRIPTION', 'Descubre los mejores productos en nuestra tienda online. Calidad garantizada y envío gratis.');
define('DEFAULT_META_KEYWORDS', 'tienda online, productos, compras, envío gratis');

// Configuración de idiomas
define('DEFAULT_LANGUAGE', 'es');
define('SUPPORTED_LANGUAGES', ['es', 'en']);

// Configuración de zonas horarias
define('DEFAULT_TIMEZONE', 'America/Mexico_City');

// Configuración de errores
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Configurar zona horaria
date_default_timezone_set(DEFAULT_TIMEZONE);

// Configurar límites de PHP
ini_set('memory_limit', '256M');
ini_set('max_execution_time', 300);
ini_set('max_input_time', 300);
ini_set('post_max_size', '10M');
ini_set('upload_max_filesize', '5M');

// Función para obtener configuración
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

// Función para verificar si estamos en modo mantenimiento
function isMaintenanceMode() {
    return getConfig('MAINTENANCE_MODE', false);
}

// Función para verificar si estamos en desarrollo
function isDevelopment() {
    return getConfig('APP_ENV', 'production') === 'development';
}

// Función para verificar si estamos en producción
function isProduction() {
    return getConfig('APP_ENV', 'development') === 'production';
}
?>
