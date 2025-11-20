<?php
session_start();

// Verificar si usuario está logueado
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
    $rol = isset($usuario['rol']) ? $usuario['rol'] : 'Rol no disponible';
}

require_once "../controlador/sucursal_controlador.php";            
$sucursal_controlador = new Sucursal_controlador();
$lista_sucursal = $sucursal_controlador->listar_sucursales();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sucursales | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/sucursales.css">
<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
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
                <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo ($rol === 'Administrador') ? './perfil_admin.php' : './perfil.php'; ?>">Perfil</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Tarjetas de Sucursales -->
<div class="container mt-5">
    <h1 class="text-center neon-text mb-4">Sucursales</h1>
    <div class="row justify-content-center">
        <?php foreach ($lista_sucursal as $s): ?>
            <div class="col-md-8 mb-4">
                <div class="card card-neon d-flex flex-row align-items-stretch shadow-sm">
                    <div class="img-container">
                        <img src="../uploads/<?php echo htmlspecialchars($s['imagen']); ?>" 
                             alt="Imagen de sucursal" class="img-fluid">
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <h4 class="neon-text"><?php echo htmlspecialchars($s['nombre']); ?></h4>
                        <h5 class="text-info"><?php echo htmlspecialchars($s['direccion']); ?></h5>
                        <a href="./mesas.php?id_sucursal=<?php echo htmlspecialchars($s['id_sucursal']); ?>" 
                           class="btn btn-info btn-neon mx-auto mt-2">Reservar</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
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
                    <li><img src="../vista/img/feis.png" alt="Facebook"></li>
                    <li><img src="../vista/img/insta.png" alt="Instagram"></li>
                    <li><img src="../vista/img/wasat.png" alt="Whatsapp"></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
