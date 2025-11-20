<?php
session_start();

// Verificar si usuario está logueado
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
    $rol = isset($usuario['rol']) ? $usuario['rol'] : 'Rol no disponible';
    $id_usuario = isset($usuario['id_usuario']) ? $usuario['id_usuario'] : 'ID no disponible';
}

$mesasStr = $_GET['mesas'] ?? '';
$id_sucursal = $_GET['id_sucursal'] ?? '';

// Convertimos el string en un array
$mesasSeleccionadas = explode(',', $mesasStr);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/reservas.css">
<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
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
                <li class="nav-item"><a class="nav-link active" href="./sucursales.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo ($rol === 'Administrador') ? './perfil_admin.php' : './perfil.php'; ?>">Perfil</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Formulario de Reserva -->
<div class="container mt-5">
    <div class="card shadow p-4 neon-card">
        <h2 class="text-center mb-4 neon-text">Datos de reserva</h2>

        <?php
        $visible = false;
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success neon-text">Reserva creada - <a href="./reservas_cliente.php" class="text-info">Ver Reserva</a></div>';
            unset($_SESSION['success_message']);
            $visible = true;
        }
        ?>

        <form action="../controlador/acciones_reserva.php?accion=crear" method="POST">
            <div class="mb-3">
                <label for="fecha" class="form-label neon-text">Fecha:</label>
                <input type="date" class="form-control" id="fecha" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="mb-3">
                <label for="hora" class="form-label neon-text">Hora:</label>
                <input type="time" class="form-control" id="hora" name="hora" required min="09:00" max="21:00">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="rememberMe">
                <label class="form-check-label neon-text" for="rememberMe">Recordarme</label>
            </div>

            <input type="hidden" name="id_usuario" value="<?php echo $id_usuario; ?>">
            <input type="hidden" name="id_sucursal" value="<?php echo $id_sucursal; ?>">
            <?php foreach($mesasSeleccionadas as $mesa): ?>
                <input type="hidden" name="mesas[]" value="<?php echo $mesa; ?>">
            <?php endforeach; ?>

            <?php if(!$visible): ?>
                <button type="submit" class="btn btn-info w-100 btn-neon">Reservar</button>
                <a href="sucursales.php" class="btn btn-danger w-100 btn-neon-red mt-2">Cancelar</a>
            <?php else: ?>
                <button type="submit" class="btn btn-info w-100 btn-neon" disabled>Reservar</button>
            <?php endif; ?>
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

</body>
</html>
