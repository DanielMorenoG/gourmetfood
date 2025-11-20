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
<title>Inicio de Sesión - GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/iniciosesion.css"> <!-- PALETA E -->
</head>
<body class="body-neon">

<!-- Navbar principal -->
<nav class="navbar navbar-expand-lg navbar-dark main-navbar">
    <div class="container">
        <a class="navbar-brand" href="#"><b>GourmetFood</b></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./sucursales.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link active" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                <?php
                    if(isset($usuario) && $rol === 'Administrador'){
                        echo '<li class="nav-item"><a class="nav-link" href="./perfil_admin.php">Perfil</a></li>';
                    } else {
                        echo '<li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>';
                    }
                ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Formulario de login -->
<div class="container contact-container">
    <div class="card shadow p-4">
        <h2 class="text-center mb-4 text-neon">Inicio de Sesión</h2>
        <form action="../controlador/acciones_usuario.php?accion=login" method="POST">
            <div class="mb-3">
                <label for="correo" class="form-label">Correo:</label>
                <input type="email" class="form-control" id="correo" placeholder="Ingrese su correo" name="correo" required>
            </div>
            <div class="mb-3">
                <label for="contraseña" class="form-label">Contraseña:</label>
                <input type="password" class="form-control" id="contraseña" placeholder="Ingrese su contraseña" name="contraseña" required>
            </div>
            <div class="mb-3">
                <a href="./Registro.php" class="text-neon">¿No tienes cuenta?</a>
            </div>
            <button type="submit" class="btn btn-info w-100">Entrar</button>
        </form>

        <?php
            if (isset($_SESSION['error_message'])) {
                echo '<div class="alert alert-danger mt-3 text-center neon-alert">Credenciales inválidas</div>';
                unset($_SESSION['error_message']);
            }
        ?>
    </div>
</div>

<!-- Footer -->
<footer class="footer-style">
    <div class="container">
        <div class="row">
            <div class="col-md-4 footer-col text-neon">
                <h4>Contacto</h4>
                <p><b>Correo:</b> gourmetfood@restaurante.com<br>
                   <b>Celular:</b> 316 4020478<br>
                   <b>Teléfono:</b> (061) 01001 678594</p>
            </div>
            <div class="col-md-4 footer-col text-neon">
                <h4>Punto de venta</h4>
                <p><b>Bogotá:</b> Cra. 7 #158 - 03<br>
                   <b>Lunes - Viernes:</b> 7am - 4pm<br>
                   <b>Sábado:</b> 7am - 2pm</p>
            </div>
            <div class="col-md-4 footer-col text-neon">
                <h4>Nuestras redes</h4>
                <ul class="list-inline social-icons">
                    <li><img src="./img/feis.png"></li>
                    <li><img src="./img/insta.png"></li>
                    <li><img src="./img/wasat.png"></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
</body>
</html>
