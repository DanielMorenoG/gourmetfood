<?php
require_once "../controlador/usuario_controlador.php";

$usuario_controlador = new Usuario_controlador();
$id_usuario = $_GET['id_usuario'];
$usuario = $usuario_controlador->obtener_usuario_id($id_usuario);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - GourmetFood</title>
    
    <!-- Bootstrap -->
    <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
    
    <!-- CSS PALETA E -->
    <link rel="stylesheet" href="./css/gourmetfood.css">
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
                    <li class="nav-item"><a class="nav-link active" href="#">Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link" href="./panel_menu.php">Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="./panel_sucursal.php">Sucursales</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Formulario de edición de usuario -->
    <div class="container contact-container">
        <div class="card card-glass shadow p-4">
            <h2 class="text-center mb-4">Editar Usuario</h2>

            <?php
                if (isset($_SESSION['success_message'])) {
                    echo '<div class="alert alert-success">Usuario actualizado correctamente - <a href="./panel_usuarios.php">Ir a Panel Usuarios</a></div>';
                    unset($_SESSION['success_message']);
                }
            ?>

            <form action="../controlador/acciones_usuario.php?accion=editar" method="POST">
                <input type="hidden" name="id_usuario" value="<?php echo $usuario[0]['id_usuario']; ?>">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $usuario[0]['nombres']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="documento" class="form-label">Documento:</label>
                    <input type="number" class="form-control" id="documento" name="documento" value="<?php echo $usuario[0]['documento']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="rol" class="form-label">Rol:</label>
                    <select name="rol" id="rol" class="form-control" required>
                        <option value="" hidden>Seleccionar</option>
                        <option value="Cliente" <?php if($usuario[0]['rol'] == 'Cliente') echo 'selected'; ?>>Cliente</option>
                        <option value="Admin" <?php if($usuario[0]['rol'] == 'Admin') echo 'selected'; ?>>Administrador</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo:</label>
                    <input type="email" class="form-control" id="correo" name="correo" value="<?php echo $usuario[0]['Correo']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="contrasena" class="form-label">Contraseña:</label>
                    <input type="password" class="form-control" id="contrasena" name="contrasena" value="<?php echo $usuario[0]['contrasena']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono:</label>
                    <input type="number" class="form-control" id="telefono" name="telefono" value="<?php echo $usuario[0]['telefono']; ?>" required>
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
        window.location.href = "./panel_usuarios.php";
    }
}
function confirmar_edicion() {
    return confirm("¿Estás seguro de quieres editar este usuario?");
}
</script>
</body>
</html>
