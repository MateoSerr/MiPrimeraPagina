<?php
echo "<h1>✅ PRUEBA SIMPLE</h1>";
echo "<p>Si puedes ver esto, PHP está funcionando correctamente.</p>";
echo "<p>Fecha y hora actual: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>Directorio actual: " . __DIR__ . "</p>";
echo "<p>Archivos PHP disponibles:</p>";
echo "<ul>";
foreach (glob("*.php") as $file) {
    echo "<li>" . basename($file) . "</li>";
}
echo "</ul>";
echo "<p><a href='admin/login.php'>Ir a login admin</a></p>";
?>

