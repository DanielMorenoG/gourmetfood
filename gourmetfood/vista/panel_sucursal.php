<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sucursales | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/panelsucursal.css">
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
                <li class="nav-item"><a class="nav-link" href="./sucursales.php">Sucursal</a></li>
                <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                <li class="nav-item"><a class="nav-link active" href="./perfil.php">Perfil</a></li>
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
                <li class="nav-item"><a class="nav-link" href="./perfil_admin.php">Perfil</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_usuarios.php">Usuarios</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_reservas.php">Reservas</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_pedidos.php">Pedidos</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Tabla de sucursales -->
<div class="container mt-4">
    <div class="card shadow p-4 neon-card">
        <h2 class="neon-text mb-3">Sucursales</h2>
        <table class="table table-dark neon-table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Imagen</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    require_once "../controlador/sucursal_controlador.php";
                    $sucursal_controlador = new Sucursal_controlador();
                    $lista_sucursal = $sucursal_controlador->listar_sucursales();
                    foreach($lista_sucursal as $s){
                        echo "
                            <tr>
                                <td>{$s['id_sucursal']}</td>
                                <td>{$s['nombre']}</td>
                                <td>{$s['direccion']}</td>
                                <td>
                                    <img src='../uploads/{$s['imagen']}' alt='' class='img-fluid neon-img'>
                                </td>
                                <td>
                                    <a href='./editar_sucursal.php?id_sucursal={$s['id_sucursal']}' class='btn btn-neon'>Editar</a>
                                </td>
                                <td>
                                    <form action='../controlador/acciones_sucursal.php?accion=eliminar' method='POST'>
                                        <input type='hidden' name='id_sucursal' value='{$s['id_sucursal']}'>
                                        <button type='submit' class='btn btn-neon-red' onclick='return confirmarEliminar()'>Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        ";
                    }
                    echo '
                        <script>
                            function confirmarEliminar() {
                                return confirm("¿Estás seguro de eliminar esta sucursal?");
                            }
                        </script>
                    ';
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Formulario de registro de sucursales -->
<div class="container contact-container mt-4">
    <div class="card shadow p-4 neon-card">
        <h2 class="text-center neon-text mb-4">Registrar Sucursal</h2>
        <?php
            if (isset($_SESSION['success_message'])) {
                echo '<div class="alert alert-success neon-text">Sucursal creada</div>';
                unset($_SESSION['success_message']);
            }
        ?>
        <form action="../controlador/acciones_sucursal.php?accion=crear" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nombre" class="form-label neon-text">Nombre:</label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingrese el nombre" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="direccion" class="form-label neon-text">Dirección:</label>
                <input type="text" class="form-control" id="direccion" placeholder="Ingrese la dirección" name="direccion" required>
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label neon-text">Imagen:</label>
                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-neon w-100">Registrar</button>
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
