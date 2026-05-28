<?php

$conexion = new mysqli("localhost", "root", "", "torpe");

if($conexion->connect_error){
    die("Error de conexión");
}

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$asunto = $_POST['asunto'];
$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO contactos(nombre, correo, telefono, asunto, mensaje)
VALUES('$nombre','$correo','$telefono','$asunto','$mensaje')";

if($conexion->query($sql) === TRUE){

    header("Location: contacto.php?success=1");
    exit();

}else{

    header("Location: contacto.php?error=1");
    exit();

}

?>