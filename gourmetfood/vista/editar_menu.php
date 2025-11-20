<?php
require_once "../controlador/menu_controlador.php";

$menu_controlador = new Menu();
$id_menu = $_GET['id_menu'];
$menu = $menu_controlador->obtener_plato_id($id_menu);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Plato - GourmetFood</title>
    
    <!-- Bootstrap -->
    <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">

    <!-- CSS PALETA E -->
    <link rel="stylesheet" href="./css/editarmenu.css">
</head>
<body>

    <!-- Barra de navegación principal -->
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

    <!-- Barra secundaria -->
    <nav class="navbar navbar-expand-lg navbar-dark secondary-navbar">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSecondary">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSecondary">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="./perfil_admin.php">Perfil</a></li>
                    <li class="nav-item"><a class="nav-link" href="./panel_usuarios.php">Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Sucursales</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Formulario de edición de platos -->
    <div class="container contact-container">
        <div class="card card-glass shadow p-4">
            <h2 class="text-center mb-4">Editar Plato</h2>

            <?php
                if (isset($_SESSION['success_message'])) {
                    echo '<div class="alert alert-success">Plato actualizado correctamente - <a href="./panel_menu.php">Ir a Panel Menú</a></div>';
                    unset($_SESSION['success_message']);
                }
            ?>

            <form action="../controlador/acciones_menu.php?accion=editar" method="POST" enctype="multipart/form-data">
                <input type='hidden' name='id_menu' value="<?php echo $menu[0]['id_menu']; ?>">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $menu[0]['nombre']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" required><?php echo $menu[0]['descripcion']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagen actual:</label>
                    <img src="../uploads/<?php echo $menu[0]['imagen']; ?>" class="img-fluid current-img" alt="">
                </div>

                <div class="mb-3">
                    <label for="imagen" class="form-label">Imagen nueva:</label>
                    <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
                </div>

                <div class="mb-3">
                    <label for="precio" class="form-label">Precio:</label>
                    <input type="number" class="form-control" id="precio" name="precio" value="<?php echo $menu[0]['precio']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="tipo_menu" class="form-label">Tipo Menú:</label>
                    <select name="tipo_menu" id="tipo_menu" class="form-control" required>
                        <option value="" hidden>Seleccionar</option>
                        <option value="1" <?php if($menu[0]['Tipo_Menuid_tipo_menu'] == '1') echo 'selected'; ?>>Entrada</option>
                        <option value="2" <?php if($menu[0]['Tipo_Menuid_tipo_menu'] == '2') echo 'selected'; ?>>Plato Fuerte</option>
                        <option value="3" <?php if($menu[0]['Tipo_Menuid_tipo_menu'] == '3') echo 'selected'; ?>>Bebida</option>
                    </select>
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
        window.location.href = "./panel_menu.php";
    }
}

function confirmar_edicion() {
    return confirm("¿Estás seguro de quieres editar este usuario?");
}
</script>
</body>
</html>
