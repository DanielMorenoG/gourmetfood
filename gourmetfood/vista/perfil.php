<?php
session_start();

// Verificar si usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: Inicio_sesion.php");
    exit();
}

// Obtener datos del usuario desde sesión
$usuario = $_SESSION['usuario'];

$id_usuario = isset($usuario['id_usuario']) ? $usuario['id_usuario'] : 'Id no disponible';
$nombre = isset($usuario['nombres']) ? $usuario['nombres'] : 'Nombre no disponible';
$documento = isset($usuario['documento']) ? $usuario['documento'] : 'Documento no disponible';
$correo = isset($usuario['Correo']) ? $usuario['Correo'] : 'Correo no disponible';
$telefono = isset($usuario['telefono']) ? $usuario['telefono'] : 'Teléfono no disponible';
$rol = isset($usuario['rol']) ? $usuario['rol'] : 'Rol no disponible';
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/perfil.css">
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
                <li class="nav-item"><a class="nav-link active" href="#">Perfil</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Segunda barra -->
<nav class="navbar navbar-expand-lg navbar-dark secondary-navbar">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav2">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav2">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Perfil</a></li>
                <li class="nav-item"><a class="nav-link" href="./carrito.php">Carrito</a></li>
                <li class="nav-item"><a class="nav-link" href="./historial.php">Historial de Pedidos</a></li>
                <li class="nav-item"><a class="nav-link" href="./reservas_cliente.php">Reservas</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenedor de información del usuario -->
<div class="container contact-container mt-5">
    <div class="card shadow p-4 neon-card text-center">
        <h2 class="neon-text mb-4">¡Bienvenido, <?php echo htmlspecialchars($nombre); ?>!</h2>

        <div class="user-info">
            <h4 class="neon-text">Nombre</h4>
            <p><?php echo htmlspecialchars($nombre); ?></p>

            <h4 class="neon-text">Documento</h4>
            <p><?php echo htmlspecialchars($documento); ?></p>

            <h4 class="neon-text">Correo</h4>
            <p><?php echo htmlspecialchars($correo); ?></p>

            <h4 class="neon-text">Teléfono</h4>
            <p><?php echo htmlspecialchars($telefono); ?></p>

            <h4 class="neon-text">Rol</h4>
            <p><?php echo htmlspecialchars($rol); ?></p>
        </div>

        <div class="row justify-content-center mt-4">
            <div class="col-auto d-flex gap-2 flex-wrap">
                <a href="../controlador/acciones_usuario.php?accion=cerrar" class="btn btn-neon-red" onclick="return confirmar()">Cerrar Sesión</a>
                <a href="./editar_perfil_usuario.php?id_usuario=<?php echo htmlspecialchars($id_usuario); ?>" class="btn btn-neon-blue">Editar Perfil</a>
            </div>
        </div>

    </div>
</div>

<script>
function confirmar() {
    return confirm("¿Estás seguro de que quieres salir?");
}
</script>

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
