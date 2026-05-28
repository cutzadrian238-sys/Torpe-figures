<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conexion = new mysqli("localhost", "root", "", "torpe");

if($conexion->connect_error){

    die("conexion fallida: " . $conexion->connect_error);

}

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$producto = $_POST['producto'];

$sql = "INSERT INTO reservas(nombre, correo, producto)
VALUES ('$nombre','$correo','$producto')";

if($conexion->query($sql)){

    echo "ok";

}else{

    echo "error sql: " . $conexion->error;

}

$conexion->close();

?>