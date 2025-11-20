<?php
require_once "../controlador/sucursal_controlador.php";

$sucursal_controlador = new Sucursal();
$id_sucursal = $_GET['id_sucursal'];
$sucursal = $sucursal_controlador->obtener_sucursal_id($id_sucursal);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Sucursal - GourmetFood</title>
    
    <!-- Bootstrap -->
    <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">

    <!-- CSS PALETA E -->
    <link rel="stylesheet" href="./css/editarsucursal.css">
</head>
<body>

    <!-- Navbar principal -->
    <nav class="navbar navbar-expand-lg navbar-dark main-navbar">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="./img/gourmetfood.png" alt="GourmetFood Logo" class="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="./sucursal.php">Sucursales</a></li>
                    <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                    <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Navbar secundaria -->
    <nav class="navbar navbar-expand-lg navbar-dark sub-navbar">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSub">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSub">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="./perfil_admin.php">Perfil</a></li>
                    <li class="nav-item"><a class="nav-link" href="./panel_usuarios.php">Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link" href="./panel_menu.php">Menú</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Sucursales</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Formulario de edición de sucursal -->
    <div class="container contact-container">
        <div class="card card-glass shadow p-4">
            <h2 class="text-center mb-4">Editar Sucursal</h2>

            <?php
                if (isset($_SESSION['success_message'])) {
                    echo '<div class="alert alert-success">Sucursal actualizada correctamente - <a href="./panel_sucursal.php">Ir a Panel Sucursal</a></div>';
                    unset($_SESSION['success_message']);
                }
            ?>

            <form action="../controlador/acciones_sucursal.php?accion=editar" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_sucursal" value="<?php echo $sucursal[0]['id_sucursal']; ?>">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $sucursal[0]['nombre']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo $sucursal[0]['direccion']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagen actual:</label>
                    <img src="../uploads/<?php echo $sucursal[0]['imagen']; ?>" class="img-fluid" alt="" style="width:80px; height:80px; object-fit:contain; border-radius:8px;">
                </div>

                <div class="mb-3">
                    <label for="imagen" class="form-label">Nueva Imagen:</label>
                    <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
                </div>

                <div class="mb-3">
                    <label for="total_mesas" class="form-label">Total Mesas:</label>
                    <input type="number" class="form-control" id="total_mesas" name="total_mesas" value="<?php echo $sucursal[0]['total_mesas']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="mesas_disponibles" class="form-label">Mesas Disponibles:</label>
                    <input type="number" class="form-control" id="mesas_disponibles" name="mesas_disponibles" value="<?php echo $sucursal[0]['mesas_disponibles']; ?>" required>
                </div>

                <button type="submit" onclick="return confirmar_edicion()" class="btn btn-neon w-100">Editar</button>
                <button type="button" onclick="cancelar_edicion()" class="btn btn-danger w-100 mt-2">Cancelar</button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-style text-center">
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
                        <li><img src="./img/feis.png" alt="Facebook"></li>
                        <li><img src="./img/insta.png" alt="Instagram"></li>
                        <li><img src="./img/wasat.png" alt="WhatsApp"></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>

<script>
function cancelar_edicion() {
    if(confirm("¿Estás seguro de quieres dejar de editar?")){
        window.location.href = "./panel_sucursal.php";
    }
}

function confirmar_edicion() {
    return confirm("¿Estás seguro de quieres editar esta sucursal?");
}
</script>
</body>
</html>
