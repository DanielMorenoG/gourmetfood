<?php
$total = $_GET['total'];
session_start();

// Verificar si usuario está logueado
if (!isset($_SESSION['usuario'])) {
    echo "<script>
        alert('No has iniciado sesión');
        window.location.href = '../vista/sucursales.php';
    </script>";
    return;
}

$usuario = $_SESSION['usuario'];
$rol = $usuario['rol'] ?? 'Invitado';
$id_usuario = $usuario['id_usuario'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas | GourmetFood</title>
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="./css/pago.css">
<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
<script src="./Js/jquery-3.7.1.min.js"></script>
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
                <li class="nav-item"><a class="nav-link active" href="">Perfil</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Formulario de compra -->
<div class="container compra-container">
    <div class="card shadow compra-card p-4">
        <h2 class="text-center neon-text mb-4">Datos de compra</h2>

        <?php if(isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><a href="./historial.php">Ver Pedidos</a></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <form action="../controlador/acciones_pedido.php?accion=crear" method="POST">
            <input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">

            <div class="table-responsive">
                <table class="table table-dark table-striped neon-table">
                    <thead>
                        <tr>
                            <th>Total de la compra</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold neon-text fs-4">
                                $<?= number_format($total, 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-dark table-striped neon-table">
                    <thead>
                        <tr>
                            <th>Pago</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="radio" name="opcion" value="opcion1">Contra entrega</td>
                            <td><input type="radio" name="opcion" value="opcion2" id="op1">Pagar online</td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-dark table-striped forma_pago" style="display: none;">
                    <thead>
                        <tr><th>Tarjeta</th><th></th></tr>
                    </thead>
                    <tbody>
                        <tr class="d-flex">
                            <td><input type="radio" name="tarjeta" value="debito">Débito</td>
                            <td><input type="radio" name="tarjeta" value="credito">Crédito</td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-dark table-striped forma_pago" style="display: none;">
                    <thead>
                        <tr><th>Otros métodos</th><th></th><th></th></tr>
                    </thead>
                    <tbody>
                        <tr class="d-flex">
                            <td><input type="radio" name="otros" value="paypal">PayPal</td>
                            <td><input type="radio" name="otros" value="apple">Apple Pay</td>
                            <td><input type="radio" name="otros" value="google">Google Pay</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mb-3 mt-3">
                <label for="direccion" class="form-label neon-text">Dirección de entrega:</label>
                <input type="text" class="form-control neon-input" id="direccion" name="direccion" placeholder="Ingrese una dirección" required>
            </div>

            <div class="text-center">
                <button type="button" id="btnFinal" class="btn btn-neon">Finalizar Compra</button>
                <button type="button" class="btn btn-neon-cancel" onclick="return confirmar()">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal -->
<div class="modal" id="myModal">
    <div class="modal-dialog mx-auto d-block">
      <div class="modal-content modal-neon">
        <div class="modal-header neon-text">
          <h4 class="modal-title">Compra exitosa</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body neon-text">
          Le llegará un correo de confirmación.<hr>¡Gracias por confiar en nosotros!
        </div>
      </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $("#op1").click(function(){ $(".forma_pago").toggle(500); });
});

document.getElementById('btnFinal').addEventListener('click', function(){
    const direccion = document.getElementById('direccion').value.trim();
    if(direccion === ""){ alert("Por favor ingresa una dirección"); return; }
    var modal = new bootstrap.Modal(document.getElementById('myModal'));
    modal.show();
    setTimeout(() => document.querySelector('form').submit(), 2000);
});
</script>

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

</body>
</html>
