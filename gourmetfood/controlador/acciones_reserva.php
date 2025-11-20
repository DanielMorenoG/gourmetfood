<?php
// Incluimos el archivo que tiene el controlador de reservas
require_once "../controlador/reservas_controlador.php";

// Creamos una instancia del controlador de reservas
$controlador = new Reservas_controlador();

// Capturamos la acción que nos llega por la URL (por ejemplo ?accion=listar)
$accion = $_GET['accion'] ?? '';

// Dependiendo de la acción que recibamos, hacemos algo
switch ($accion) {

    case 'listar':
        // Listar todas las reservas
        $resu = $controlador->listar_reservas();
        // Mostrar el resultado de forma legible
        echo '<pre>';
        print_r($resu);
        echo '</pre>';
        break;

    case 'listar_reservas_usuario':
        // Listar todas las reservas de un usuario específico
        $id_usuario = $_GET['id_usuario'] ?? 0; // 0 si no envían id
        $resu = $controlador->listar_reservas_usuario($id_usuario);
        // Mostrar el resultado
        print_r($resu);
        break;

    case 'crear':
        // Crear una nueva reserva
        $controlador->crear_reserva();
        break;

    case 'cancelar':
        // Cancelar o eliminar una reserva específica
        $id_reserva = $_GET['id_reserva'] ?? 0; // 0 si no envían id
        $resu = $controlador->eliminar_reserva($id_reserva);
        break;

    default:
        // Si la acción no existe, avisamos
        echo "Acción no válida.";
        break;
}
?>
