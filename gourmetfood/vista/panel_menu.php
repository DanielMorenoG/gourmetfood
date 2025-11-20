<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/panelmenu.css">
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

<!-- Segunda barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark secondary-navbar">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav2">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav2">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="./perfil_admin.php">Perfil</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_usuarios.php">Usuarios</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_sucursal.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_reservas.php">Reservas</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_pedidos.php">Pedidos</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Tabla de menú -->
<div class="container mt-4">
    <div class="card shadow p-4 neon-card">
        <h2 class="neon-text text-center mb-4">Menú</h2>
        <div class="table-responsive">
            <table class="table table-hover table-dark neon-table">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Imagen</th>
                        <th>Precio</th>
                        <th>Tipo Menú</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    require_once "../controlador/menu_controlador.php";
                    $menu_controlador = new Menu_controlador();
                    $lista_menu = $menu_controlador->listar_menu();

                    foreach($lista_menu as $m){
                        echo "
                            <tr>
                                <td>{$m['id_menu']}</td>
                                <td>{$m['nombre']}</td>
                                <td>{$m['descripcion']}</td>
                                <td>
                                    <img src='../uploads/{$m['imagen']}' class='img-fluid menu-img' alt=''>
                                </td>
                                <td>{$m['precio']}</td>
                                <td>{$m['tipo_menu']}</td>
                                <td><a href='./editar_menu.php?id_menu={$m['id_menu']}' class='btn btn-neon'>Editar</a></td>
                                <td>
                                    <form action='../controlador/acciones_menu.php?accion=eliminar' method='POST'>
                                        <input type='hidden' name='id_menu' value='{$m['id_menu']}'>
                                        <button type='submit' class='btn btn-neon-cancel' onclick='return confirmarEliminar()'>Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        ";
                    }

                    echo "<script>
                        function confirmarEliminar() { return confirm('¿Estás seguro de eliminar este plato?'); }
                    </script>";
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Formulario para registrar plato -->
<div class="container contact-container mt-4">
    <div class="card shadow p-4 neon-card">
        <h2 class="text-center neon-text mb-4">Registrar Plato</h2>
        <?php
            if(isset($_SESSION['success_message'])){
                echo '<div class="alert alert-success">Plato creado</div>';
                unset($_SESSION['success_message']);
            }
        ?>
        <form action="../controlador/acciones_menu.php?accion=crear" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label neon-text">Nombre:</label>
                <input type="text" class="form-control neon-input" name="nombre" required>
            </div>
            <div class="mb-3">
                <label class="form-label neon-text">Descripción:</label>
                <input type="text" class="form-control neon-input" name="descripcion" required>
            </div>
            <div class="mb-3">
                <label class="form-label neon-text">Imagen:</label>
                <input type="file" class="form-control neon-input" name="imagen" accept="image/*" required>
            </div>
            <div class="mb-3">
                <label class="form-label neon-text">Precio:</label>
                <input type="number" class="form-control neon-input" name="precio" required>
            </div>
            <div class="mb-3">
                <label class="form-label neon-text">Tipo Menú:</label>
                <select name="tipo_menu" class="form-control neon-input" required>
                    <option value="" hidden>Seleccionar</option>
                    <option value="1">Entradas</option>
                    <option value="2">Platos Fuertes</option>
                    <option value="3">Bebidas</option>
                </select>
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
                <h4>Contacto</h4>
                <p>Email: contacto@gourmetfood.com<br>Celular: 316 4020478</p>
            </div>
            <div class="col-md-4">
                <h4>Punto de venta</h4>
                <p>Bogotá: Cra. 7 #158-03<br>Lun-Vie: 7am-4pm<br>Sáb: 7am-2pm</p>
            </div>
            <div class="col-md-4">
                <h4>Redes</h4>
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
