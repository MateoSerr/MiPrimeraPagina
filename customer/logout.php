<?php
require_once '../includes/user-management.php';

// Logout y redirigir
UserManager::logout();
header('Location: ../index.php?message=logout_success');
exit;
?>





