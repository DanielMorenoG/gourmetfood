<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Verificar si usuario está logueado
    if (!isset($_SESSION['usuario'])) {
        header("Location: Inicio_sesion.php");
        exit();
    }

    require_once "../controlador/pedido_controlador.php";
    $pedido_controlador = new Pedido_controlador();
    $lista_pedidos = $pedido_controlador->listar_pedidos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pedidos | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/panelpedidos.css">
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
                <li class="nav-item"><a class="nav-link" href="./panel_menu.php">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_sucursal.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_reservas.php">Reservas</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Pedidos</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenedor principal -->
<div class="container mt-4">
    <h2 class="text-center neon-text mb-4">Pedidos</h2>

    <div class="text-center m-3">
        <a href="../controlador/generar_pdf.php" class="btn btn-neon-red" target="_blank">Descargar PDF</a>
    </div>

    <?php
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success neon-text">Pedido Cancelado o Editado</div>';
            unset($_SESSION['success_message']);
        }

        if (empty($lista_pedidos)) {
            echo '<h3 class="text-center neon-text">No hay Pedidos</h3>';
        } else {
            foreach($lista_pedidos as $p){
                $deshabilitar = $p['estado'] === 'Entregado' ? 'disabled' : '';
                echo '
                    <div class="card shadow p-4 neon-card mb-3">
                        <h4 class="neon-text">Pedido: '.$p['codigo'].'</h4>
                        <h6 class="neon-text">Fecha: '.$p['fecha'].'</h6>
                        <h6 class="neon-text">Estado: '.$p['estado'].'</h6>
                        <hr>
                        <div class="row justify-content-center mb-2">
                            <div class="col-auto">
                                <button class="btn btn-neon" onclick="Mostrar('.$p['id_pedido'].')">Ver más</button>
                            </div>
                        </div>
                        <div id="masInfo_'.$p['id_pedido'].'" style="display:none;">
                            <h5 class="neon-text">Datos Usuario</h5>
                            <table class="table table-dark neon-table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Teléfono</th>
                                        <th>Dirección</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>'.$p['nombres'].'</td>
                                        <td>'.$p['Correo'].'</td>
                                        <td>'.$p['telefono'].'</td>
                                        <td>'.$p['direccion'].'</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row justify-content-center mt-2">
                            <form class="col-auto" method="POST" action="../controlador/acciones_pedido.php?accion=editar_esta_entregado"
                                onsubmit="return editar_estado(\''.$p['id_pedido'].'\', \''.addslashes($p['nombres']).'\')">
                                <input type="hidden" name="id_pedido" value="'.$p['id_pedido'].'">
                                <button type="submit" class="btn btn-neon-green" '.$deshabilitar.'>Entregado</button>
                            </form>
                            <form class="col-auto" method="POST" action="../controlador/acciones_pedido.php?accion=eliminar"
                                onsubmit="return eliminarReserva(\''.$p['id_pedido'].'\', \''.addslashes($p['nombres']).'\')">
                                <input type="hidden" name="id_pedido" value="'.$p['id_pedido'].'">
                                <button type="submit" class="btn btn-neon-red">Eliminar</button>
                            </form>
                        </div>
                    </div>
                ';
            }

            echo '
                <script>
                    function Mostrar(id_reserva) {
                        const div = document.getElementById("masInfo_" + id_reserva);
                        div.style.display = div.style.display === "none" ? "block" : "none";
                    }
                    function eliminarReserva(id_pedido, nombre) {
                        return confirm(`¿Estás seguro de cancelar el pedido de ${nombre}?`);
                    }
                    function editar_estado(id_pedido, nombre) {
                        return confirm(`¿Estás seguro de editar el pedido de ${nombre}?`);
                    }
                </script>
            ';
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
