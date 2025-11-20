<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: Inicio_sesion.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$id_usuario = isset($usuario['id_usuario']) ? $usuario['id_usuario'] : 'ID no disponible';

// Obtener reservas del usuario
require_once "../controlador/reservas_controlador.php";
$reservas_controlador = new Reservas_controlador();
$lista_reservas = $reservas_controlador->listar_reservas_usuario($id_usuario);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/reservas.css">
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
                <li class="nav-item"><a class="nav-link" href="./sucursales.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Reservas</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Segunda barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark sub-navbar">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav2">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav2">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>
                <li class="nav-item"><a class="nav-link" href="./carrito.php">Carrito</a></li>
                <li class="nav-item"><a class="nav-link" href="./historial.php">Historial de Pedidos</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Reservas</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenedor reservas -->
<div class="container contact-container mt-5">
<?php
if (empty($lista_reservas)) {
    echo '<h2 class="text-center mb-4 neon-text">No tienes reservas</h2>';
} else {
    foreach ($lista_reservas as $r) {
        echo '
        <div class="card shadow p-4 neon-card mb-4">
            <h2 class="text-center mb-3 neon-text">Reserva: '.$r['codigo_reserva'].'</h2>
            <h4 class="text-center mb-2 neon-text">Fecha: '.$r['fecha'].'</h4>
            <h4 class="text-center mb-4 neon-text">Hora: '.$r['hora'].'</h4>
            <div class="row justify-content-center">
                <div class="col-auto">
                    <a href="#" class="btn btn-danger btn-neon-red" onclick="eliminarReserva('.$r['id_reserva'].')">Cancelar</a>
                </div>
            </div>
        </div>';
    }

    echo '
    <script>
        function eliminarReserva(id_reserva) {
            if (confirm("¿Estás seguro de eliminar esta reserva?")) {
                window.location.href = "../controlador/acciones_reserva.php?accion=cancelar&id_reserva=" + id_reserva;
            }
        }
    </script>';
}
?>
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
