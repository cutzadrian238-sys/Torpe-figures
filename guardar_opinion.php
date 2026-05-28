<?php

$conexion = new mysqli("localhost", "root", "", "torpe");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$correo = $_POST['correo'];
$comentario = $_POST['comentario'];

$sql = "INSERT INTO opiniones (correo, comentario)
VALUES ('$correo', '$comentario')";

if ($conexion->query($sql) === TRUE) {

    header("Location: Opiniones.php?success=1");

} else {

    echo "Error: " . $conexion->error;

}

$conexion->close();

?>