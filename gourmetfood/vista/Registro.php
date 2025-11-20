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
<title>Registro | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/registro.css">
</head>
<body class="body-neon">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark main-navbar">
    <div class="container">
        <a class="navbar-brand" href="#">GourmetFood</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./sucursal.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link active" href="./Inicio_sesion.php">Registro / Inicio</a></li>
                <?php
                    if(isset($usuario) && isset($usuario['rol']) && $usuario['rol'] === 'Administrador'){
                        echo '<li class="nav-item"><a class="nav-link" href="./perfil_admin.php">Perfil</a></li>';
                    } else{
                        echo '<li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>';
                    }
                ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Formulario de registro -->
<div class="container contact-container mt-5">
    <div class="card shadow p-4 neon-card">
        <h2 class="text-center mb-4 neon-text">Registro de Usuario</h2>

        <?php
            if (isset($_SESSION['success_message'])) {
                echo '<div class="alert alert-success neon-text">Registro exitoso - <a href="./Inicio_sesion.php" class="neon-link">Inicia Sesion</a></div>';
                unset($_SESSION['success_message']);
            }
        ?>

        <form action="../controlador/acciones_usuario.php?accion=registrar" method="POST">
            <div class="mb-3">
                <label for="nombre" class="form-label neon-text">Nombre:</label>
                <input type="text" class="form-control neon-input" id="nombre" placeholder="Ingrese un nombre" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="documento" class="form-label neon-text">Documento:</label>
                <input type="number" class="form-control neon-input" id="documento" placeholder="Ingrese su documento" name="documento" required>
            </div>
            <div class="mb-3">
                <label for="rol" class="form-label neon-text">Rol:</label>
                <select name="rol" id="rol" class="form-control neon-input" required>
                    <option value="Cliente">Cliente</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label neon-text">Correo:</label>
                <input type="email" class="form-control neon-input" id="correo" placeholder="Ingrese su correo" name="correo" required>
            </div>
            <div class="mb-3">
                <label for="contrasena" class="form-label neon-text">Contraseña:</label>
                <input type="password" class="form-control neon-input" id="contrasena" placeholder="Ingrese la contraseña" name="contrasena" required>
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label neon-text">Telefono:</label>
                <input type="number" class="form-control neon-input" id="telefono" placeholder="Ingrese el telefono" name="telefono" required>
            </div>
            <div class="mb-3 neon-text">
                <a href="./Inicio_sesion.php" class="neon-link">¿Ya tienes cuenta?</a>
            </div>

            <button type="submit" class="btn btn-neon-blue w-100">Registrar</button>
        </form>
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
                    <li><img src="./img/feis.png" alt="feis"></li>
                    <li><img src="./img/insta.png" alt="insta"></li>
                    <li><img src="./img/wasat.png" alt="wasat"></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
</body>
</html>
