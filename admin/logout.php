<?php
require_once '../config/session.php';

session_start();

// Destruir todas las sesiones de administrador
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_email']);
unset($_SESSION['user_id']);
unset($_SESSION['role']);
unset($_SESSION['username']);
unset($_SESSION['first_name']);
unset($_SESSION['last_name']);

// Redirigir al login
header('Location: login.php');
exit;
?>
