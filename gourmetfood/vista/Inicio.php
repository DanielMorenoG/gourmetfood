<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - GourmetFood</title>
    <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/inicio.css"> <!-- PALETA E -->
    <script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <script src="./Js/jquery-3.7.1.min.js"></script>
</head>
<body class="body-neon">

<!-- Navbar principal -->
<nav class="navbar navbar-expand-lg navbar-dark main-navbar">
    <div class="container">
        <a class="navbar-brand" href="#">GourmetFood</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./sobre.php">Sobre nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="./contacto.php">Contacto</a></li>
                <li class="nav-item"><a class="nav-link" href="./reservas.php">Reservas</a></li>
                <li class="nav-item"><a class="nav-link" href="./menu_online.php">Ordena Online</a></li>
                <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Navbar secundaria -->
<nav class="navbar navbar-expand-lg navbar-dark sub-navbar">
    <div class="container">
        <div class="collapse navbar-collapse" id="navbarNav2">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="./menu_online.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./carrito.php">Carrito</a></li>
                <li class="nav-item"><a class="nav-link" href="./historial.php">Historial de Pedidos</a></li>
                <li class="nav-item" id="bot_per"><a class="nav-link" href="#">Perfil</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Perfil -->
<div id="perfil" class="container perfil-card" style="display: none;">
    <div class="d-flex align-items-center gap-4 p-4">
        <img class="rounded-pill perfil-img" src="./img/perfil.png" alt="perfil">
        <div>
            <h2>Roberto Gomez</h2>
            <hr class="hr-neon">
            <p>Usuario antiguo</p>
        </div>
    </div>
</div>

<!-- Carrusel -->
<div id="carruselInicio" class="carousel slide my-5" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./img/carrusel1.jpg" class="d-block w-100 carousel-img" alt="Slide 1">
    </div>
    <div class="carousel-item">
      <img src="./img/carrusel2.jpg" class="d-block w-100 carousel-img" alt="Slide 2">
    </div>
    <div class="carousel-item">
      <img src="./img/carrusel3.jpg" class="d-block w-100 carousel-img" alt="Slide 3">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carruselInicio" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carruselInicio" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
  </button>
</div>

<!-- Llamado a la acción -->
<div class="container cta-card text-center mb-5">
    <h1>¡Entra Ya!</h1>
    <h2>Y</h2>
    <h1>¡Disfruta de nuestros servicios online!</h1>
</div>

<!-- Footer -->
<footer class="footer-style">
    <div class="container">
        <div class="row">
            <div class="col-md-4 footer-col">
                <h4>Contacto</h4>
                <p>
                    <b>Correo:</b> gourmetfood@restaurante.com<br>
                    <b>Celular:</b> 316 4020478<br>
                    <b>Teléfono:</b> (061) 01001 678594
                </p>
            </div>
            <div class="col-md-4 footer-col">
                <h4>Punto de venta</h4>
                <p>
                    <b>Bogotá:</b> Cra. 7 #158 - 03<br>
                    <b>Lunes - Viernes:</b> 7am - 4pm<br>
                    <b>Sábado:</b> 7am - 2pm
                </p>
            </div>
            <div class="col-md-4 footer-col">
                <h4>Nuestras redes</h4>
                <ul class="list-inline social-icons">
                    <li><img src="./img/feis.png" alt="feis"></li>
                    <li><img src="./img/insta.png" alt="insta"></li>
                    <li><img src="./img/wasat.png" alt="wasat"></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<script>
    $(document).ready(function(){
        $("#bot_per").click(function(){
            $("#perfil").toggle(800);
        });
    });
</script>

</body>
</html>
