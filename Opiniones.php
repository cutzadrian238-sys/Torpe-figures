<?php
$mensaje = "";

if(isset($_GET['success'])){
  $mensaje = "✅ Opinión publicada correctamente";
}

if(isset($_GET['error'])){
  $mensaje = "❌ Error al publicar la opinión";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>TORPE | Opiniones</title>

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
      font-family:'Poppins',sans-serif;
      background:#f5f5f5;
      color:#1a1a1a;
      overflow-x:hidden;
    }

    .navbar{
      width:100%;
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:20px 8%;
      background:rgba(255,255,255,0.95);
      backdrop-filter:blur(10px);
      position:fixed;
      top:0;
      left:0;
      z-index:1000;
      box-shadow:0 5px 15px rgba(0,0,0,0.05);
    }

    .logo{
      font-size:1.8rem;
      font-family:'Orbitron',sans-serif;
      font-weight:700;
      letter-spacing:4px;
      color:#111;
    }

    .nav-links{
      display:flex;
      list-style:none;
      gap:25px;
    }

    .nav-links a{
      text-decoration:none;
      color:#222;
      font-weight:500;
      transition:0.3s ease;
      position:relative;
    }

    .nav-links a:hover{
      color:#000;
    }

    .nav-links a::after{
      content:'';
      position:absolute;
      left:0;
      bottom:-6px;
      width:0%;
      height:2px;
      background:#111;
      transition:0.3s ease;
    }

    .nav-links a:hover::after{
      width:100%;
    }

    header{
      min-height:70vh;
      display:flex;
      justify-content:center;
      align-items:center;
      text-align:center;
      padding:140px 40px 40px;

      background:
      linear-gradient(rgba(255,255,255,0.82),rgba(255,255,255,0.92)),
      url('https://preview.redd.it/my-entire-warhammer-collection-ive-been-into-the-hobby-for-v0-reuju8z067l61.jpg?width=640&crop=smart&auto=webp&s=e99f898933f8f912de3eddad6aa3bad810762d7e');

      background-size:cover;
      background-position:center;
    }

    .hero h1{
      font-size:4rem;
      font-family:'Orbitron',sans-serif;
      letter-spacing:8px;
      margin-bottom:20px;
      color:#111;
    }

    .hero p{
      max-width:850px;
      margin:auto;
      line-height:1.9;
      color:#303030;
      font-size:1.1rem;
    }

    section{
      padding:90px 8%;
    }

    .section-title{
      text-align:center;
      margin-bottom:60px;
    }

    .section-title h2{
      font-size:2.7rem;
      font-family:'Orbitron',sans-serif;
      margin-bottom:15px;
    }

    .section-title p{
      max-width:700px;
      margin:auto;
      color:#303030;
      line-height:1.8;
    }

    .opiniones-grid{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
      gap:35px;
    }

    .opinion-card{
      background:white;
      border-radius:25px;
      padding:35px;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
      transition:0.35s ease;
    }

    .opinion-card:hover{
      transform:translateY(-10px);
      box-shadow:0 20px 40px rgba(0,0,0,0.15);
    }

    .stars{
      font-size:1.4rem;
      margin-bottom:20px;
    }

    .opinion-card p{
      color:#303030;
      line-height:1.9;
      margin-bottom:25px;
    }

    .cliente{
      display:flex;
      align-items:center;
      gap:15px;
    }

    .cliente img{
      width:65px;
      height:65px;
      border-radius:50%;
      object-fit:cover;
    }

    .cliente h3{
      font-size:1.1rem;
      margin-bottom:5px;
    }

    .cliente span{
      color:#555;
      font-size:0.9rem;
    }

    .stats{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
      gap:25px;
      margin-top:70px;
    }

    .stat-box{
      background:white;
      border-radius:25px;
      padding:35px;
      text-align:center;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
    }

    .stat-box h3{
      font-size:2.5rem;
      margin-bottom:10px;
      font-family:'Orbitron',sans-serif;
    }

    .stat-box p{
      color:#444;
    }

    .login-box{
      max-width:700px;
      margin:auto;
      background:white;
      padding:50px;
      border-radius:25px;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
    }

    .form-group{
      margin-bottom:25px;
    }

    .form-group label{
      display:block;
      margin-bottom:10px;
      font-weight:600;
    }

    .form-group input,
    .form-group textarea{
      width:100%;
      padding:16px;
      border:none;
      border-radius:15px;
      background:#f1f1f1;
      font-size:1rem;
      font-family:'Poppins',sans-serif;
    }

    .form-group textarea{
      height:160px;
      resize:none;
    }

    .btn{
      width:100%;
      padding:18px;
      border:none;
      border-radius:40px;
      background:#111;
      color:white;
      font-size:1rem;
      font-weight:600;
      cursor:pointer;
      transition:0.3s ease;
    }

    .btn:hover{
      background:#222;
      transform:translateY(-3px);
    }

    .mensaje{
      width:80%;
      margin:30px auto;
      padding:18px;
      border-radius:18px;
      text-align:center;
      font-weight:600;
      background:#111;
      color:white;
    }

    footer{
      margin-top:60px;
      padding:35px;
      background:#111;
      color:#f0f0f0;
      text-align:center;
    }

    @media(max-width:900px){

      .navbar{
        flex-direction:column;
        gap:15px;
        padding:20px;
      }

      .nav-links{
        flex-wrap:wrap;
        justify-content:center;
        gap:15px;
      }

    }

    @media(max-width:768px){

      .hero h1{
        font-size:2.7rem;
      }

      .section-title h2{
        font-size:2rem;
      }

      .login-box{
        padding:35px;
      }

    }

  </style>

</head>
<body>

  <nav class="navbar">

    <div class="logo">
      TORPE
    </div>

    <ul class="nav-links">

      <li><a href="https://sites.google.com/view/torpefigurescoleccion/p%C3%A1gina-principal">Inicio</a></li>
      <li><a href="catalogo.html">Catálogo</a></li>
      <li><a href="Destacadas.html">Destacadas</a></li>
      <li><a href="preventas.php">Preventas</a></li>
      <li><a href="Galeria.html">Galería</a></li>
      <li><a href="Opiniones.php">Opiniones</a></li>
      <li><a href="contacto.php">Contacto</a></li>

    </ul>

  </nav>

  <header>

    <div class="hero">

      <h1>OPINIONES TORPE</h1>

      <p>
        Porque nada genera más confianza que ver a otros coleccionistas felices…
        y financieramente destruidos después de comprar figuras.
      </p>

    </div>

  </header>

  <?php if($mensaje != ""): ?>

    <div class="mensaje">
      <?php echo $mensaje; ?>
    </div>

  <?php endif; ?>

  <section>

    <div class="section-title">

      <h2>Comparte Tu Opinión</h2>

      <p>
        Inicia sesión para dejar tu opinión sobre TORPE.
      </p>

    </div>

    <div class="login-box">

     <form action="guardar_opinion.php" method="POST">

  <div class="form-group">

    <label>Correo Electrónico</label>

    <input 
      type="email"
      name="correo"
      placeholder="ejemplo@correo.com"
      required
    >

  </div>

  <div class="form-group">

    <label>Contraseña</label>

    <input 
      type="password"
      placeholder="********"
      required
    >

  </div>

  <div class="form-group">

    <label>Tu Opinión</label>

    <textarea
      name="comentario"
      placeholder="Cuéntanos cómo TORPE destruyó elegantemente tu autocontrol financiero..."
      required
    ></textarea>

  </div>

  <button class="btn" type="submit">
    Publicar Opinión
  </button>

</form>

    </div>

  </section>

  <footer>
    <p>© 2026 TORPE | Opiniones de Clientes</p>
  </footer>

</body>
</html>