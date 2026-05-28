<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TORPE | Preventas</title>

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

    /* NAVBAR */

    nav{
      width:100%;
      position:fixed;
      top:0;
      left:0;
      z-index:1000;
      background:rgba(255,255,255,0.92);
      backdrop-filter:blur(10px);
      box-shadow:0 5px 15px rgba(0,0,0,0.08);
    }

    .navbar{
      width:90%;
      margin:auto;
      padding:18px 0;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }

    .logo{
      font-family:'Orbitron',sans-serif;
      font-size:1.8rem;
      color:#111;
      text-decoration:none;
      font-weight:700;
      letter-spacing:4px;
    }

    .nav-links{
      display:flex;
      gap:25px;
      flex-wrap:wrap;
    }

    .nav-links a{
      text-decoration:none;
      color:#111;
      font-weight:500;
      transition:0.3s;
      position:relative;
    }

    .nav-links a::after{
      content:'';
      position:absolute;
      left:0;
      bottom:-5px;
      width:0%;
      height:2px;
      background:#111;
      transition:0.3s;
    }

    .nav-links a:hover::after{
      width:100%;
    }

    /* HEADER */

    header{
      min-height:80vh;
      display:flex;
      justify-content:center;
      align-items:center;
      text-align:center;
      padding:120px 40px 40px;

      background:
      linear-gradient(rgba(255,255,255,0.82),rgba(255,255,255,0.9)),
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
      color:#2f2f2f;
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
      color:#111;
      margin-bottom:15px;
    }

    .section-title p{
      color:#303030;
      max-width:700px;
      margin:auto;
      line-height:1.8;
    }

    .preventa-grid{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
      gap:35px;
    }

    .card{
      background:white;
      border-radius:25px;
      overflow:hidden;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
      transition:0.35s ease;
    }

    .card:hover{
      transform:translateY(-10px);
      box-shadow:0 20px 40px rgba(0,0,0,0.15);
    }

    .card img{
      width:100%;
      height:370px;
      object-fit:cover;
    }

    .contenido{
      padding:28px;
    }

    .contenido h3{
      font-size:1.5rem;
      margin-bottom:12px;
      color:#111;
    }

    .contenido p{
      color:#303030;
      line-height:1.8;
      margin-bottom:18px;
    }

    .badge{
      display:inline-block;
      padding:8px 18px;
      border-radius:30px;
      background:#111;
      color:white;
      font-size:0.85rem;
      margin-bottom:18px;
      font-weight:600;
    }

    .precio{
      font-size:1.4rem;
      font-weight:700;
      margin-bottom:15px;
      color:#111;
    }

    .fecha{
      margin-bottom:20px;
      color:#444;
      font-weight:500;
    }

    .btn{
      display:inline-block;
      text-decoration:none;
      padding:14px 28px;
      border-radius:40px;
      background:#111;
      color:white;
      transition:0.3s ease;
      font-weight:600;
      border:none;
      cursor:pointer;
    }

    .btn:hover{
      background:#222;
      transform:translateY(-3px);
    }

    footer{
      margin-top:50px;
      background:#111;
      color:#f0f0f0;
      text-align:center;
      padding:35px;
    }

    /* MODAL */

    .modal{
      position:fixed;
      top:0;
      left:0;
      width:100%;
      height:100%;
      background:rgba(0,0,0,0.6);
      display:none;
      justify-content:center;
      align-items:center;
      z-index:9999;
      padding:20px;
    }

    .modal.active{
      display:flex;
    }

    .modal-box{
      background:white;
      width:100%;
      max-width:500px;
      padding:35px;
      border-radius:25px;
      position:relative;
      animation:popup 0.3s ease;
    }

    @keyframes popup{
      from{
        transform:scale(0.8);
        opacity:0;
      }
      to{
        transform:scale(1);
        opacity:1;
      }
    }

    .cerrar{
      position:absolute;
      top:15px;
      right:20px;
      font-size:1.8rem;
      cursor:pointer;
      color:#111;
    }

    .modal-box h2{
      margin-bottom:25px;
      font-family:'Orbitron',sans-serif;
      color:#111;
    }

    .modal-box input{
      width:100%;
      padding:14px;
      margin-bottom:18px;
      border-radius:12px;
      border:1px solid #ccc;
      font-size:1rem;
      outline:none;
    }

    .modal-box button{
      width:100%;
      padding:15px;
      border:none;
      border-radius:14px;
      background:#111;
      color:white;
      font-size:1rem;
      font-weight:600;
      cursor:pointer;
      transition:0.3s;
    }

    .modal-box button:hover{
      background:#222;
    }

    .mensaje{
      margin-top:18px;
      text-align:center;
      font-weight:600;
      color:green;
      display:none;
    }

    @media(max-width:768px){

      .navbar{
        flex-direction:column;
        gap:15px;
      }

      .nav-links{
        justify-content:center;
      }

      .hero h1{
        font-size:2.7rem;
      }

      .section-title h2{
        font-size:2rem;
      }

    }

  </style>
</head>
<body>

  <!-- NAVBAR -->

  <nav>

    <div class="navbar">

      <a href="index.html" class="logo">TORPE</a>

      <div class="nav-links">
        <a href="https://sites.google.com/view/torpefigurescoleccion/p%C3%A1gina-principal">Inicio</a>
        <a href="catalogo.html">Catálogo</a>
        <a href="Destacadas.html">Destacados</a>
        <a href="Galeria.html">Galería</a>
        <a href="preventas.php">Preventas</a>
        <a href="Opiniones.php">Opiniones</a>
        <a href="contacto.php">Contacto</a>
      </div>

    </div>

  </nav>

  <!-- HEADER -->

  <header>

    <div class="hero">

      <h1>PREVENTAS</h1>

      <p>
        Las figuras más esperadas llegan primero a TORPE.
        Básicamente, esta sección existe para destruir tu autocontrol financiero antes de tiempo.
      </p>

    </div>

  </header>

  <!-- PREVENTAS -->

  <section>

    <div class="section-title">

      <h2>Figuras Próximamente</h2>

      <p>
        Reserva antes de que desaparezcan más rápido que tu dinero después de entrar a una tienda geek.
      </p>

    </div>

    <div class="preventa-grid">

      <!-- 1 -->
      <div class="card">
        <img src="https://m.media-amazon.com/images/I/51dKDJPPMVL.jpg">

        <div class="contenido">
          <span class="badge">Anime</span>
          <h3>Ronin Falslander</h3>
          <p>Samurái futurista con demasiada actitud.</p>
          <div class="precio">$2,899 MXN</div>
          <div class="fecha">Lanzamiento: Agosto 2026</div>
          <button class="btn reservarBtn" data-producto="Ronin Falslander">Reservar</button>
        </div>
      </div>

      <!-- 2 -->
      <div class="card">
        <img src="https://preview.redd.it/imperator-titan-v0-ol8gn6s2g5nf1.jpeg?width=4284&format=pjpg&auto=webp&s=4ec30688ba45b65e94185df0ee245f22ee97f321">

        <div class="contenido">
          <span class="badge">Warhammer 40K</span>
          <h3>Emperor Titan</h3>
          <p>Tan enorme que necesitarás otra repisa.</p>
          <div class="precio">$25,499 MXN</div>
          <div class="fecha">Lanzamiento: Septiembre 2026</div>
          <button class="btn reservarBtn" data-producto="Emperor Titan">Reservar</button>
        </div>
      </div>

      <!-- 3 -->
      <div class="card">
        <img src="https://http2.mlstatic.com/D_Q_NP_2X_992018-MLA82635485734_032025-E.webp">

        <div class="contenido">
          <span class="badge">Gaming</span>
          <h3>Caballero Oscuro</h3>
          <p>Espadas gigantes y energía de protagonista.</p>
          <div class="precio">$3,450 MXN</div>
          <div class="fecha">Lanzamiento: Julio 2026</div>
          <button class="btn reservarBtn" data-producto="Caballero Oscuro">Reservar</button>
        </div>
      </div>

      <!-- 4 -->
      <div class="card">
        <img src="https://figurascoleccionables.es/wp-content/uploads/2020/06/Figura-de-Batman-Injustice-de-Bandai-Figuras-coleccionables-de-Batman.jpg">

        <div class="contenido">
          <span class="badge">Comics</span>
          <h3>Batman Injustice</h3>
          <p>Oscuro, dramático y absolutamente épico.</p>
          <div class="precio">$2,650 MXN</div>
          <div class="fecha">Lanzamiento: Octubre 2026</div>
          <button class="btn reservarBtn" data-producto="Batman Injustice">Reservar</button>
        </div>
      </div>

      <!-- 5 -->
      <div class="card">
        <img src="https://m.media-amazon.com/images/I/51t75RJoigL.jpg">

        <div class="contenido">
          <span class="badge">Anime</span>
          <h3>2B Automata</h3>
          <p>Elegante y peligrosamente increíble.</p>
          <div class="precio">$3,199 MXN</div>
          <div class="fecha">Lanzamiento: Noviembre 2026</div>
          <button class="btn reservarBtn" data-producto="2B Automata">Reservar</button>
        </div>
      </div>

      <!-- 6 -->
      <div class="card">
        <img src="https://fymecolecciones.com/cdn/shop/files/MegaManActionFigureJadaToys0.jpg?v=1688440071&width=533">

        <div class="contenido">
          <span class="badge">Retro Gaming</span>
          <h3>Mega Man</h3>
          <p>Retro, clásico y demasiado cool.</p>
          <div class="precio">$2,350 MXN</div>
          <div class="fecha">Lanzamiento: Agosto 2026</div>
          <button class="btn reservarBtn" data-producto="Mega Man">Reservar</button>
        </div>
      </div>

      <!-- 7 -->
      <div class="card">
        <img src="https://i.ebayimg.com/images/g/OUAAAOSwPo5m4zJj/s-l960.webp">

        <div class="contenido">
          <span class="badge">Sci-Fi</span>
          <h3>Alien</h3>
          <p>Dientes, terror y caos espacial.</p>
          <div class="precio">$4,050 MXN</div>
          <div class="fecha">Lanzamiento: Diciembre 2026</div>
          <button class="btn reservarBtn" data-producto="Alien">Reservar</button>
        </div>
      </div>

      <!-- 8 -->
      <div class="card">
        <img src="https://m.media-amazon.com/images/I/51sjVM1e+WL.jpg">

        <div class="contenido">
          <span class="badge">Gaming</span>
          <h3>Jefe Maestro</h3>
          <p>Velocidad absurda y energía desbloqueada.</p>
          <div class="precio">$2,990 MXN</div>
          <div class="fecha">Lanzamiento: Julio 2026</div>
          <button class="btn reservarBtn" data-producto="Jefe Maestro">Reservar</button>
        </div>
      </div>

      <!-- 9 -->
      <div class="card">
        <img src="https://i.ebayimg.com/images/g/r4MAAeSwDN1pWiWa/s-l960.webp">

        <div class="contenido">
          <span class="badge">Manga</span>
          <h3>Sukuna</h3>
          <p>Expansiones de dominio por todos lados.</p>
          <div class="precio">$2,780 MXN</div>
          <div class="fecha">Lanzamiento: Octubre 2026</div>
          <button class="btn reservarBtn" data-producto="Sukuna">Reservar</button>
        </div>
      </div>

      <!-- 10 -->
      <div class="card">
        <img src="https://m.media-amazon.com/images/I/41DRSwnCk-L.jpg">

        <div class="contenido">
          <span class="badge">Sci-Fi</span>
          <h3>Dark Nihilus</h3>
          <p>Trauma, capa y voz grave.</p>
          <div class="precio">$3,020 MXN</div>
          <div class="fecha">Lanzamiento: Septiembre 2026</div>
          <button class="btn reservarBtn" data-producto="Dark Nihilus">Reservar</button>
        </div>
      </div>

    </div>

  </section>

  <!-- MODAL -->

  <div class="modal" id="modal">

    <div class="modal-box">

      <span class="cerrar" id="cerrar">&times;</span>

      <h2>Reservar Figura</h2>

      <form id="formReserva">

        <input type="text" name="nombre" placeholder="Tu nombre" required>

        <input type="email" name="correo" placeholder="Tu correo" required>

        <input type="hidden" name="producto" id="productoInput">

        <button type="submit">Confirmar Reserva</button>

      </form>

      <div class="mensaje" id="mensaje">
        ✅ Reserva exitosa
      </div>

    </div>

  </div>

  <footer>
    <p>© 2026 TORPE | Preventas Geek y Coleccionables Premium</p>
  </footer>

 <script>

const modal = document.getElementById("modal");
const cerrar = document.getElementById("cerrar");
const botones = document.querySelectorAll(".reservarBtn");
const productoInput = document.getElementById("productoInput");
const form = document.getElementById("formReserva");
const mensaje = document.getElementById("mensaje");

botones.forEach(btn => {

  btn.addEventListener("click", () => {

    modal.classList.add("active");

    productoInput.value = btn.dataset.producto;

  });

});

cerrar.addEventListener("click", () => {

  modal.classList.remove("active");

});

window.addEventListener("click", (e) => {

  if(e.target === modal){

    modal.classList.remove("active");

  }

});

form.addEventListener("submit", function(e){

  e.preventDefault();

  const datos = new FormData(form);

  fetch("guardar_reserva.php", {

    method: "POST",
    body: datos

  })

  .then(res => res.text())

  .then(data => {

    console.log(data);

    if(data.trim() === "ok"){

      mensaje.innerHTML = "✅ Reserva exitosa";
      mensaje.style.display = "block";

      form.reset();

      setTimeout(() => {

        modal.classList.remove("active");

        mensaje.style.display = "none";

      }, 2500);

    }else{

      mensaje.innerHTML = "❌ Error al guardar reserva";
      mensaje.style.display = "block";
      mensaje.style.color = "red";

    }

  })

  .catch(error => {

    console.log(error);

    mensaje.innerHTML = "❌ Error de conexión";
    mensaje.style.display = "block";
    mensaje.style.color = "red";

  });

});

</script>

</body>
</html>