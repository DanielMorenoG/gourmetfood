<?php
session_start();

// Verificar si usuario está logueado
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
    $rol = isset($usuario['rol']) ? $usuario['rol'] : 'Rol no disponible';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GourmetFood</title>
<link rel="stylesheet" href="./vista/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./vista/css/index.css">
<script src="./vista/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="body-neon">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark main-navbar">
    <div class="container">
        <a class="navbar-brand neon-text" href="#">GourmetFood</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="./vista/menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./vista/sucursales.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./vista/Inicio_sesion.php">Inicio de sesión</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo ($rol === 'Administrador') ? './vista/perfil_admin.php' : './vista/perfil.php'; ?>">Perfil</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Carrusel -->
<div class="container mt-5">
    <div id="demo" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="./vista/img/Carrusel1.jpg" alt="imagen1" class="d-block w-100 carousel-img">
            </div>
            <div class="carousel-item">
                <img src="./vista/img/Carrusel2.jpg" alt="imagen2" class="d-block w-100 carousel-img">
            </div>
            <div class="carousel-item">
                <img src="./vista/img/Carrusel3.jpg" alt="imagen3" class="d-block w-100 carousel-img">
            </div>
            <div class="carousel-item">
                <img src="./vista/img/carrusel4.jpg" alt="imagen4" class="d-block w-100 carousel-img">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>        
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>

<!-- Footer -->
<footer class="footer-style neon-footer mt-5">
    <div class="container text-center neon-text">
        <div class="row">
            <div class="col-md-4">
                <h5>Contacto</h5>
                <p>Email: contacto@gourmetfood.com<br>Celular: 316 4020478</p>
            </div>
            <div class="col-md-4">
                <h5>Punto de venta</h5>
                <p>Bogotá: Cra. 7 #158-03<br>Lun-Vie: 7am-4pm<br>Sáb: 7am-2pm</p>
            </div>
            <div class="col-md-4">
                <h5>Redes</h5>
                <ul class="list-inline d-flex justify-content-center gap-2">
                    <li><img src="./vista/img/feis.png" alt="Facebook"></li>
                    <li><img src="./vista/img/insta.png" alt="Instagram"></li>
                    <li><img src="./vista/img/wasat.png" alt="Whatsapp"></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
