<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $seguro = $_POST["seguro"];
    $empleado = $_POST["empleado"];

    $sql = "INSERT INTO usuarios (nombre, email, password, seguro_id, empleado_id) 
            VALUES ('$nombre', '$email', '$password', $seguro, $empleado)";
    
    if ($conn->query($sql)) {
        header("Location: login.html");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
