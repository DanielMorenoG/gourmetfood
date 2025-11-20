<?php
session_start();
require_once "../controlador/pedido_controlador.php";

$controlador = new Pedido_controlador();
$id_usuario = $_SESSION['usuario']['id_usuario'] ?? 0;
$pedidos = $controlador->listar_pedidos_usuario($id_usuario);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Historial de Pedidos - GourmetFood</title>

<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/historial.css"> <!-- Paleta E -->

</head>
<body class="body-neon">

<!-- Fondo galaxia -->
<div class="bg-galaxy"></div>

<!-- Navbar principal -->
<nav class="navbar navbar-expand-lg navbar-dark main-navbar">
    <div class="container">
        <a class="navbar-brand neon-text" href="#">GourmetFood</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./sucursales.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Perfil</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Navbar secundaria -->
<nav class="navbar navbar-expand-lg navbar-dark sub-navbar">
    <div class="container">
        <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>
            <li class="nav-item"><a class="nav-link" href="./carrito.php">Carrito</a></li>
            <li class="nav-item"><a class="nav-link active" href="#">Historial de Pedidos</a></li>
            <li class="nav-item"><a class="nav-link" href="./reservas_cliente.php">Reservas</a></li>
        </ul>
    </div>
</nav>

<!-- HISTORIAL -->
<div class="container mt-5">
    <h2 class="text-center mb-4 text-neon">Historial de Pedidos</h2>

    <?php if (empty($pedidos)): ?>
        <div class="alert neon-alert text-center">No tienes pedidos aún.</div>
    <?php endif; ?>

    <?php foreach ($pedidos as $p): 
        $cardClass = $p['estado'] == 'En proceso' ? 'card-warning-neon' : 'card-success-neon';
    ?>
        <div class="container my-4">
            <div class="card shadow-lg <?= $cardClass ?>">
                <div class="card-body p-4">
                    <h3 class="text-neon"><b>Pedido #<?= $p['codigo'] ?></b></h3>
                    <hr class="hr-neon">
                    <p class="text-neon">
                        <b>Código:</b> <?= $p['codigo'] ?><br>
                        <b>Fecha:</b> <?= $p['fecha'] ?><br>
                        <b>Estado:</b> <?= $p['estado'] ?><br>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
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

            </div>
        </div>
    </div>
</footer>

<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
</body>
</html>
