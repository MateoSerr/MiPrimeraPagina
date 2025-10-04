<?php
/**
 * Configuración de sesiones
 * Este archivo debe incluirse ANTES de session_start()
 */

// Configuración de sesiones
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Cambiar a 1 en producción con HTTPS
ini_set('session.cookie_lifetime', 3600); // Sesión expira en 1 hora de inactividad
ini_set('session.gc_maxlifetime', 3600); // 1 hora
ini_set('session.name', 'TIENDA_SESSION'); // Nombre personalizado para la cookie de sesión
?>
