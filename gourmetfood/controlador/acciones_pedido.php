<?php
// Incluimos el archivo que tiene el controlador de pedidos
require_once "../controlador/pedido_controlador.php";

// Creamos una instancia del controlador de pedidos
$controlador = new Pedido_controlador();

// Capturamos la acción que nos llega por la URL (por ejemplo ?accion=listar)
$accion = $_GET['accion'] ?? '';

// Dependiendo de la acción que recibamos, hacemos algo
switch ($accion) {

    case 'listar':
        // Listar todos los pedidos
        $resu = $controlador->listar_pedidos();
        // Mostrar el resultado de forma legible
        echo '<pre>';
        print_r($resu);
        echo '</pre>';
        break;

    case 'listar_pedidos_usuario':
        // Listar pedidos de un usuario específico
        $id_usuario = $_GET['id_usuario'] ?? 0; // 0 si no envían id
        $resu = $controlador->listar_pedidos_usuario($id_usuario);
        // Mostrar el resultado de forma legible
        echo '<pre>';
        print_r($resu);
        echo '</pre>';
        break;

    case 'crear':
        // Crear un nuevo pedido
        $controlador->crear_pedido();
        // Redirigir a la página de historial de pedidos
        header("Location: ../vista/historial.php");
        exit();
        break;

    case 'editar_esta_entregado':
        // Cambiar el estado del pedido a entregado o editarlo
        $controlador->editar_pedido();
        break;

    case 'eliminar':
        // Borrar un pedido
        $controlador->eliminar_pedido();
        break;

    default:
        // Si la acción no existe, avisamos
        echo "Acción no válida.";
        break;
}
?>
