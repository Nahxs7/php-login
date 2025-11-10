<?php
// Datos de usuario simulados
$usuario = "admin";
$clave = "1234";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    if ($user === $usuario && $pass === $clave) {
        echo "<h2>Bienvenido, $user </h2>";
    } else {
        echo "<h2>Usuario o contraseña incorrectos </h2>";
        echo "<a href='index.php'>Intentar nuevamente</a>";
    }
}
?>
