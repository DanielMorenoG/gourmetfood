<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['usuario'])) {
        header("Location: Inicio_sesion.php");
        exit();
    }

    require_once "../controlador/reservas_controlador.php";
    $reservas_controlador = new Reservas_controlador();
    $lista_reservas = $reservas_controlador->listar_reservas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/panelreservas.css">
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
                <li class="nav-item"><a class="nav-link" href="./panel_sucursal.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Reservas</a></li>
                <li class="nav-item"><a class="nav-link" href="./panel_pedidos.php">Pedidos</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenedor principal -->
<div class="container mt-4">
    <h2 class="text-center neon-text mb-4">Reservas</h2>

    <?php
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success neon-text">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
            unset($_SESSION['success_message']);
        }

        if (empty($lista_reservas)) {
            echo '<h3 class="text-center neon-text">No hay reservas</h3>';
        } else {
            foreach($lista_reservas as $r){
                // Escapar todos los datos para seguridad
                $id_reserva = htmlspecialchars($r['id_reserva']);
                $codigo_reserva = htmlspecialchars($r['codigo_reserva']);
                $fecha = htmlspecialchars($r['fecha']);
                $hora = htmlspecialchars($r['hora']);
                $nombres = htmlspecialchars($r['nombres']);
                $correo = htmlspecialchars($r['Correo']);
                $telefono = htmlspecialchars($r['telefono']);
                $sucursal_nombre = htmlspecialchars($r['sucursal_nombre']);
                $sucursal_direccion = htmlspecialchars($r['sucursal_direccion']);
                
                echo '
                    <div class="card shadow p-4 neon-card mb-3">
                        <h4 class="neon-text">Reserva: ' . $codigo_reserva . '</h4>
                        <h6 class="neon-text">Fecha: ' . $fecha . ' | Hora: ' . $hora . '</h6>
                        <hr>
                        <div class="row justify-content-center mb-2">
                            <div class="col-auto">
                                <button class="btn btn-neon" onclick="mostrarInfo(' . $id_reserva . ')">Ver más</button>
                            </div>
                        </div>
                        <div id="masInfo_' . $id_reserva . '" style="display:none;">
                            <h5 class="neon-text">Datos Usuario</h5>
                            <table class="table table-dark neon-table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Teléfono</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>' . $nombres . '</td>
                                        <td>' . $correo . '</td>
                                        <td>' . $telefono . '</td>
                                    </tr>
                                </tbody>
                            </table>
                            <h5 class="neon-text">Datos Sucursal</h5>
                            <table class="table table-dark neon-table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Dirección</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>' . $sucursal_nombre . '</td>
                                        <td>' . $sucursal_direccion . '</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row justify-content-center mt-2">
                            <div class="col-auto">
                                <button class="btn btn-neon-red" onclick="eliminarReserva(\'' . $id_reserva . '\', \'' . addslashes($nombres) . '\')">Cancelar</button>
                            </div>
                        </div>
                    </div>
                ';
            }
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
    function mostrarInfo(id_reserva) {
        const div = document.getElementById("masInfo_" + id_reserva);
        if (div) {
            div.style.display = div.style.display === "none" ? "block" : "none";
        }
    }
    
    function eliminarReserva(id_reserva, nombre) {
        if(confirm(`¿Estás seguro de cancelar la reserva de ${nombre}?`)) {
            window.location.href = "../controlador/acciones_reserva.php?accion=cancelar&id_reserva=" + id_reserva;
        }
    }
</script>
</body>
</html>