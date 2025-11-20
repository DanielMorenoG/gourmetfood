<?php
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

$id_sucursal = $_GET['id_sucursal'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesas | GourmetFood</title>
    <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/mesas.css">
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
                <li class="nav-item"><a class="nav-link active" href="./sucursales.php">Sucursales</a></li>
                <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                <?php if($rol === 'Administrador'): ?>
                    <li class="nav-item"><a class="nav-link" href="./perfil_admin.php">Perfil</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenedor de mesas -->
<div class="contenedor_mesas container">
    <h1 class="neon-text text-center mb-4">Seleccione su mesa</h1>
    <div id="caja_mesas" class="d-flex flex-wrap justify-content-center gap-3"></div>
    <button class="boton_siguiente mt-4" onclick="Finalizar_Seleccion()">Siguiente</button>
</div>

<!-- Footer -->
<footer class="text-center footer-style neon-footer mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 footer-col neon-text">
                <h4>Contacto</h4>
                <p>
                    <b>Correo:</b> contacto@gourmetfood.com<br>
                    <b>Celular:</b> 316 4020478<br>
                    <b>Teléfono:</b> (061) 01001 678594
                </p>
            </div>
            <div class="col-md-4 footer-col neon-text">
                <h4>Punto de venta</h4>
                <p>
                    <b>Bogotá:</b> Cra. 7 #158 - 03<br>
                    <b>Lunes - Viernes:</b> 7am - 4pm<br>
                    <b>Sábado:</b> 7am - 2pm
                </p>
            </div>
            <div class="col-md-4 footer-col neon-text">
                <h4>Nuestras redes</h4>
                <ul class="list-inline d-flex justify-content-center align-items-center">
                    <li><img src="./img/feis.png" alt="feis"></li>
                    <li><img src="./img/insta.png" alt="insta"></li>
                    <li><img src="./img/wasat.png" alt="wasat"></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
<script>
const id_sucursal = <?= json_encode($id_sucursal) ?>;
const caja = document.getElementById("caja_mesas");
const mesas_seleccionadas = [];
let mesasBD = [];

// Traer mesas ocupadas desde BD
fetch(`../controlador/acciones_mesas.php?accion=listar&id_sucursal=${id_sucursal}&t=${Date.now()}`)
.then(res => res.json())
.then(data => {
    mesasBD = data.map(m => Number(m.numero_mesa));
    cargarMesas();
});

// Generar mesas
function cargarMesas() {
    let html = "";
    for (let i = 1; i <= 30; i++) {
        const ocupada = mesasBD.includes(i);
        html += `<div class="mesa ${ocupada ? 'ocupada' : ''}" onclick="Seleccionar(this, ${i}, ${ocupada})">${i}</div>`;
    }
    caja.innerHTML = html;
}

// Seleccionar mesas
function Seleccionar(div, numero, ocupada) {
    if (ocupada) { alert("Esta mesa ya fue reservada."); return; }
    div.classList.toggle("seleccionada");
    if(div.classList.contains("seleccionada")) mesas_seleccionadas.push(numero);
    else mesas_seleccionadas.splice(mesas_seleccionadas.indexOf(numero), 1);
}

// Finalizar selección
function Finalizar_Seleccion() {
    if(mesas_seleccionadas.length === 0){ alert("Seleccione al menos una mesa"); return; }
    const mesasStr = mesas_seleccionadas.join(",");
    window.location.href = `../vista/reservas.php?id_sucursal=${id_sucursal}&mesas=${encodeURIComponent(mesasStr)}`;
}
</script>

</body>
</html>
