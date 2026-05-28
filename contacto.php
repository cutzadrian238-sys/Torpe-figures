
<?php
$mensaje = "";

if(isset($_GET['success'])){
  $mensaje = "✅ Mensaje enviado correctamente";
}

if(isset($_GET['error'])){
  $mensaje = "❌ Error al enviar el mensaje";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TORPE | Contacto & Redes</title>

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
    }

    nav{
      width:100%;
      position:fixed;
      top:0;
      left:0;
      z-index:1000;
      background:rgba(17,17,17,0.92);
      backdrop-filter:blur(10px);
      padding:18px 8%;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }

    .logo{
      font-family:'Orbitron',sans-serif;
      font-size:1.8rem;
      color:white;
      letter-spacing:4px;
      text-decoration:none;
      font-weight:700;
    }

    .nav-links{
      display:flex;
      gap:25px;
      flex-wrap:wrap;
    }

    .nav-links a{
      color:white;
      text-decoration:none;
      font-size:0.95rem;
      font-weight:500;
      transition:0.3s ease;
      position:relative;
    }

    .nav-links a:hover{
      color:#cfcfcf;
    }

    .nav-links a::after{
      content:'';
      position:absolute;
      left:0;
      bottom:-6px;
      width:0%;
      height:2px;
      background:white;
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
      padding:40px;

      background:
      linear-gradient(rgba(255,255,255,0.82),rgba(255,255,255,0.92)),
      url('https://preview.redd.it/my-entire-warhammer-collection-ive-been-into-the-hobby-for-v0-reuju8z067l61.jpg?width=640&crop=smart&auto=webp&s=e99f898933f8f912de3eddad6aa3bad810762d7e');

      background-size:cover;
      background-position:center;

      padding-top:120px;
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
      color:#303030;
      max-width:700px;
      margin:auto;
      line-height:1.8;
    }

    .contact-grid{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
      gap:35px;
    }

    .card{
      background:white;
      border-radius:25px;
      padding:35px;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
      transition:0.35s ease;
    }

    .card:hover{
      transform:translateY(-10px);
      box-shadow:0 20px 40px rgba(0,0,0,0.15);
    }

    .card h3{
      font-size:1.5rem;
      margin-bottom:15px;
      color:#111;
    }

    .card p{
      line-height:1.9;
      color:#303030;
    }

    .socials{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
      gap:25px;
      margin-top:50px;
    }

    .social{
      background:white;
      border-radius:20px;
      padding:30px;
      text-align:center;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
      transition:0.35s ease;
    }

    .social:hover{
      transform:translateY(-8px);
      box-shadow:0 20px 40px rgba(0,0,0,0.15);
    }

    .social h3{
      margin-bottom:10px;
      font-size:1.3rem;
    }

    .social p{
      color:#444;
      line-height:1.7;
    }

    .social a{
      display:inline-block;
      margin-top:18px;
      text-decoration:none;
      background:#111;
      color:white;
      padding:12px 24px;
      border-radius:30px;
      transition:0.3s ease;
    }

    .social a:hover{
      background:#222;
    }

    .formulario{
      max-width:800px;
      margin:70px auto 0;
      background:white;
      padding:50px;
      border-radius:30px;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
    }

    .formulario input,
    .formulario textarea{
      width:100%;
      padding:16px;
      border:none;
      border-radius:15px;
      background:#f1f1f1;
      margin-bottom:25px;
      font-size:1rem;
      font-family:'Poppins',sans-serif;
    }

    .formulario textarea{
      height:180px;
      resize:none;
    }

    .formulario button{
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

    .formulario button:hover{
      background:#222;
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

      nav{
        flex-direction:column;
        gap:15px;
      }

      .nav-links{
        justify-content:center;
      }

    }

    @media(max-width:768px){

      .hero h1{
        font-size:2.7rem;
      }

      .section-title h2{
        font-size:2rem;
      }

      .formulario{
        padding:35px;
      }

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
      <a href="Destacadas.html">Destacados</a>
      <a href="preventas.php">Preventas</a>
      <a href="Opiniones.php">Opiniones</a>
      <a href="contacto.php">Contacto</a>
    </div>

  </nav>

  <header>

    <div class="hero">

      <h1>CONTACTO TORPE</h1>

      <p>
        ¿Tienes dudas, preguntas o simplemente quieres enseñarnos la figura que acabas de comprar impulsivamente?
        Escríbenos. Probablemente también estemos viendo figuras en ese momento.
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

      <h2>Contacto</h2>

      <p>
        Estamos disponibles para ayudarte con pedidos, preventas, dudas existenciales sobre coleccionismo y más.
      </p>

    </div>

    <div class="contact-grid">

      <div class="card">
        <h3>📍 Ubicación</h3>
        <p>
          Ciudad Geek #404<br>
          México<br><br>
          Sí, probablemente haya figuras hasta en la recepción.
        </p>
      </div>

      <div class="card">
        <h3>📞 Teléfono</h3>
        <p>
          +52 999 123 4567<br><br>
          Contestamos rápido… excepto cuando llega mercancía nueva.
        </p>
      </div>

      <div class="card">
        <h3>📧 Correo</h3>
        <p>
          contacto@torpe.com<br><br>
          Respondemos más rápido si el asunto dice “figuras nuevas”.
        </p>
      </div>

    </div>

    <div class="section-title" style="margin-top:90px;">

      <h2>Redes Sociales</h2>

      <p>
        Síguenos para ver nuevas figuras, preventas y publicaciones que pondrán a prueba tu autocontrol financiero.
      </p>

    </div>

    <div class="socials">

      <div class="social">
        <h3>Instagram</h3>
        <p>
          Fotos de figuras perfectamente acomodadas que jamás podrás dejar de ver.
        </p>
        <a href="#">@TORPE_STORE</a>
      </div>

      <div class="social">
        <h3>Facebook</h3>
        <p>
          Noticias, lanzamientos y memes geek porque claramente era necesario.
        </p>
        <a href="#">TORPE Official</a>
      </div>

      <div class="social">
        <h3>TikTok</h3>
        <p>
          Videos de unboxing y figuras girando cinematográficamente.
        </p>
        <a href="#">@TORPE</a>
      </div>

      <div class="social">
        <h3>Discord</h3>
        <p>
          El lugar donde los coleccionistas pierden la noción del tiempo.
        </p>
        <a href="#">Entrar al Server</a>
      </div>

    </div>

    <div class="formulario">

      <h2 style="text-align:center;margin-bottom:35px;font-family:'Orbitron',sans-serif;">
        Envíanos Un Mensaje
      </h2>

      <form action="guardar_contacto.php" method="POST">

        <input 
          type="text"
          name="nombre"
          placeholder="Tu nombre"
          required
        >

        <input 
          type="email"
          name="correo"
          placeholder="Tu correo electrónico"
          required
        >

        <input 
          type="text"
          name="telefono"
          placeholder="Tu teléfono"
        >

        <input 
          type="text"
          name="asunto"
          placeholder="Asunto del mensaje"
        >

        <textarea
          name="mensaje"
          placeholder="Escribe tu mensaje aquí... o cuéntanos qué figura arruinó tu presupuesto esta vez."
          required
        ></textarea>

        <button type="submit">
          Enviar Mensaje
        </button>

      </form>

    </div>

  </section>

  <footer>
    <p>© 2026 TORPE | Contacto & Redes Sociales</p>
  </footer>

</body>
</html>