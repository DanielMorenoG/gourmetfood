<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Carrito | GourmetFood</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">

<!-- Estilos Futuristas (Paleta E) -->
<link rel="stylesheet" href="./css/carrito.css">

<script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
<script src="./Js/jquery-3.7.1.min.js"></script>
</head>
<body class="body-neon">

<!-- Fondo galaxia -->
<div class="bg-galaxy"></div>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg neon-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center neon-text" href="#">
            <span class="ms-2 fw-bold">GourmetFood</span>
        </a>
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

<!-- Segunda barra de navegación -->
<nav class="navbar navbar-expand-lg neon-subnav">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav2">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav2">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Carrito</a></li>
                <li class="nav-item"><a class="nav-link" href="./historial.php">Historial</a></li>
                <li class="nav-item"><a class="nav-link" href="./reservas_cliente.php">Reservas</a></li>
            </ul>
        </div>
    </div>
</nav>

<?php
require_once "../modelo/carrito.php";
$carritoModelo = new Carrito_modelo();
$id_usuario = $_SESSION["usuario"]["id_usuario"];
$carrito = $carritoModelo->listar($id_usuario);
?>

<!-- Carrito -->
<div class="container cart-container neon-card">
    <h1 class="text-center mb-4 neon-title">Carrito de Compras</h1>

    <?php if (empty($carrito)): ?>
        <h3 class="text-center text-danger neon-text">Tu carrito está vacío</h3>
    <?php else: ?>
        <?php foreach ($carrito as $item): ?>
        <div class="row mb-4 p-3 cart-item neon-card" id="item-<?php echo $item['id_menu']; ?>">
            <div class="col-md-3 text-center">
                <img src="../uploads/<?php echo $item['imagen']; ?>" class="img-fluid rounded shadow neon-img" style="width: 120px;">
                <h4 class="mt-2 neon-text"><?php echo $item['nombre']; ?></h4>
            </div>

            <div class="col-md-6">
                <h4 class="neon-text">Cantidad: <?php echo $item['cantidad']; ?></h4>
                <h5 class="precio-item neon-text"
                    data-precio="<?php echo $item['precio']; ?>"
                    data-cantidad="<?php echo $item['cantidad']; ?>">
                    Total: $
                    <?php echo number_format($item['precio'] * $item['cantidad'], 0, ',', '.'); ?>
                </h5>
            </div>

            <div class="col-md-3 text-center">
                <button class="btn neon-btn-danger eliminar" data-id="<?php echo $item['id_menu']; ?>">
                    Eliminar
                </button>
            </div>
        </div>
        <?php endforeach; ?>

        <hr class="neon-hr">

        <h3 id="totalCarrito" class="text-end neon-total">
            Total general: 
            $<?php 
                echo number_format(array_sum(array_map(fn($i)=>$i['precio']*$i['cantidad'], $carrito)), 0, ',', '.');
            ?>
        </h3>

        <div class="d-flex justify-content-end">
            <a href="./pagos.php?total=<?php echo array_sum(array_map(fn($i)=>$i['precio']*$i['cantidad'], $carrito)); ?>" 
            class="btn neon-btn">
                Hacer Compra
            </a>
        </div>

    <?php endif; ?>
</div>

<script>
function actualizarTotalCarrito() {
    let total = 0;
    document.querySelectorAll(".precio-item").forEach(pre => {
        const precio = parseInt(pre.dataset.precio);
        const cantidad = parseInt(pre.dataset.cantidad);
        total += precio * cantidad;
    });

    const totalElement = document.getElementById("totalCarrito");
    if (totalElement) {
        totalElement.textContent = "Total general: $" + total.toLocaleString();
    }
}

document.querySelectorAll(".eliminar").forEach(btn => {
    btn.addEventListener("click", () => {
        const id = btn.dataset.id;

        fetch("../controlador/carrito_controlador.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                accion: "eliminar",
                id: id
            })
        })
        .then(r => r.json())
        .then(resp => {
            if (resp.status === "ok") {
                const item = document.getElementById("item-" + id);
                if (item) item.remove();
                actualizarTotalCarrito();
                window.location.reload();
            }
        });
    });
});
</script>

</body>
</html>
