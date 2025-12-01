<?php
session_start();
if (!isset($_SESSION["nombre"])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perfil</title>
</head>
<body>
    <h1>Bienvenido, <?php echo $_SESSION["nombre"]; ?></h1>
    <p>Tu seguro asignado es ID: <?php echo $_SESSION["seguro"]; ?></p>

    <a href="logout.php">Cerrar sesión</a>
</body>
</html>
