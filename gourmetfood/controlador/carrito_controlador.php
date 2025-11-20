<?php
// Iniciamos la sesión para poder usar datos del usuario
session_start();

// Incluimos el modelo del carrito
require_once "../modelo/carrito.php";

// Creamos una instancia del carrito
$carrito = new Carrito_modelo();

// Obtenemos el ID del usuario de la sesión
$id_usuario = $_SESSION["usuario"]["id_usuario"] ?? null;

// Si no hay usuario logueado, respondemos con error en JSON y detenemos el script
if (!$id_usuario) {
    echo json_encode(["status" => "error", "msg" => "Debes iniciar sesión"]);
    exit;
}

// ==========================
// AGREGAR PRODUCTO AL CARRITO
// ==========================
if ($_POST["accion"] == "agregar") {

    $id_menu = $_POST["id"];               // ID del producto
    $cantidad = (int)$_POST["cantidad"];   // Cantidad que quiere agregar

    // Llamamos al método agregar del carrito
    $carrito->agregar($id_usuario, $id_menu, $cantidad);

    // Respondemos que se agregó correctamente
    echo json_encode(["status" => "ok", "msg" => "Producto añadido"]);
    exit;
}

// ==========================
// ELIMINAR PRODUCTO DEL CARRITO
// ==========================
if ($_POST["accion"] == "eliminar") {

    $id_menu = $_POST["id"];               // ID del producto a eliminar

    // Llamamos al método eliminar del carrito
    $carrito->eliminar($id_usuario, $id_menu);

    // Respondemos que se eliminó correctamente
    echo json_encode(["status" => "ok"]);
    exit;
}

// ==========================
// VACIAR TODO EL CARRITO
// ==========================
if ($_POST["accion"] == "vaciar") {

    // Llamamos al método vaciar del carrito
    $carrito->vaciar($id_usuario);

    // Respondemos que se vació correctamente
    echo json_encode(["status" => "ok"]);
    exit;
}
?>
