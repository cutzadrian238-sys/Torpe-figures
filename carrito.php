<?php
session_start();

if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = [];
}

if(isset($_POST['agregar'])){

    $producto = [
        "nombre" => $_POST['nombre'],
        "precio" => $_POST['precio'],
        "imagen" => $_POST['imagen']
    ];

    $_SESSION['carrito'][] = $producto;

    header("Location: carrito.php");
    exit();
}

if(isset($_GET['eliminar'])){

    $index = $_GET['eliminar'];

    unset($_SESSION['carrito'][$index]);

    $_SESSION['carrito'] = array_values($_SESSION['carrito']);

    header("Location: carrito.php");
    exit();
}

$conexion = new mysqli("localhost","root","","torpe");

if(isset($_POST['comprar'])){

    $nombre = $_POST['cliente_nombre'];
    $correo = $_POST['cliente_correo'];
    $telefono = $_POST['cliente_telefono'];

    $productos = "";
    $total = 0;

    foreach($_SESSION['carrito'] as $item){

        $productos .= $item['nombre']." | ";
        $total += $item['precio'];

    }

    $sql = "INSERT INTO compras
    (nombre_cliente, correo_cliente, telefono_cliente, productos, total)
    VALUES
    ('$nombre','$correo','$telefono','$productos','$total')";

    if($conexion->query($sql)){

        $_SESSION['carrito'] = [];

        echo "
        <script>
            alert('Compra registrada correctamente');
            window.location='carrito.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TORPE | Carrito</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f5f5f5;
    font-family:'Poppins',sans-serif;
    color:#111;
}

nav{
    width:100%;
    position:fixed;
    top:0;
    left:0;
    z-index:1000;
    background:rgba(17,17,17,0.95);
    padding:18px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    color:white;
    text-decoration:none;
    font-family:'Orbitron',sans-serif;
    font-size:1.8rem;
    letter-spacing:4px;
}

.nav-links{
    display:flex;
    gap:25px;
}

.nav-links a{
    color:white;
    text-decoration:none;
}

header{
    padding-top:140px;
    padding-bottom:70px;
    text-align:center;
}

header h1{
    font-size:4rem;
    font-family:'Orbitron',sans-serif;
    margin-bottom:20px;
}

.container{
    width:90%;
    max-width:1200px;
    margin:auto;
}

.carrito-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.card{
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.card img{
    width:100%;
    height:300px;
    object-fit:cover;
}

.card-content{
    padding:25px;
}

.card-content h3{
    margin-bottom:10px;
}

.precio{
    font-size:1.2rem;
    font-weight:bold;
    margin:15px 0;
}

.btn{
    display:inline-block;
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:#111;
    color:white;
    cursor:pointer;
    text-decoration:none;
    text-align:center;
    font-weight:600;
}

.btn:hover{
    background:#222;
}

.total{
    margin-top:50px;
    background:white;
    padding:35px;
    border-radius:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.total h2{
    margin-bottom:20px;
}

.formulario{
    margin-top:30px;
}

.formulario input{
    width:100%;
    padding:15px;
    border:none;
    border-radius:15px;
    background:#f1f1f1;
    margin-bottom:20px;
}

footer{
    margin-top:80px;
    padding:35px;
    background:#111;
    color:white;
    text-align:center;
}

.vacio{
    text-align:center;
    padding:100px 20px;
    font-size:1.2rem;
}

</style>
</head>
<body>

<nav>

<a href="index.html" class="logo">TORPE</a>

<div class="nav-links">
    <a href="https://sites.google.com/view/torpefigurescoleccion/p%C3%A1gina-principal">Inicio</a>
    <a href="catalogo.html">Catálogo</a>
    <a href="Galeria.html">Galería</a>
    <a href="carrito.php">Carrito</a>
</div>

</nav>

<header>

<h1>TU CARRITO</h1>

<p>
Las decisiones financieras cuestionables viven aquí.
</p>

</header>

<div class="container">

<?php

if(count($_SESSION['carrito']) > 0){

?>

<div class="carrito-grid">

<?php

$total = 0;

foreach($_SESSION['carrito'] as $index => $producto){

$total += $producto['precio'];

?>

<div class="card">

<img src="<?php echo $producto['imagen']; ?>">

<div class="card-content">

<h3><?php echo $producto['nombre']; ?></h3>

<div class="precio">
$<?php echo number_format($producto['precio'],2); ?> MXN
</div>

<a class="btn" href="carrito.php?eliminar=<?php echo $index; ?>">
Eliminar
</a>

</div>

</div>

<?php } ?>

</div>

<div class="total">

<h2>
Total: $<?php echo number_format($total,2); ?> MXN
</h2>

<form method="POST" class="formulario">

<input
type="text"
name="cliente_nombre"
placeholder="Tu nombre"
required
>

<input
type="email"
name="cliente_correo"
placeholder="Tu correo"
required
>

<input
type="text"
name="cliente_telefono"
placeholder="Tu teléfono"
>

<button class="btn" type="submit" name="comprar">
Finalizar Compra
</button>

</form>

</div>

<?php } else { ?>

<div class="vacio">

<h2>Tu carrito está vacío</h2>

<p>
Todavía no has agregado figuras para destruir tu presupuesto.
</p>

</div>

<?php } ?>

</div>

<footer>
© 2026 TORPE | Carrito Geek
</footer>

</body>
</html>