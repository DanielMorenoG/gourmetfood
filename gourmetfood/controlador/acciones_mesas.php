<?php

// Incluimos el archivo que tiene el controlador de mesas
require_once "../controlador/mesas_controlador.php";

// Creamos una instancia del controlador de mesas para usar sus funciones
$controlador = new Mesas_Controlador();

// Capturamos la acción que nos envían por la URL (por ejemplo ?accion=listar)
$accion = $_GET['accion'] ?? '';

// Dependiendo de la acción que llegue, hacemos algo
switch ($accion) {

    case 'listar':
        // Si la acción es "listar", podemos recibir un id de sucursal
        // Si no lo envían, usamos 0 por defecto
        $id_sucursal = $_GET['id_sucursal'] ?? 0;

        // Llamamos a la función que nos devuelve las mesas de esa sucursal
        $mesas = $controlador->listar_mesas($id_sucursal);

        // Indicamos que la respuesta será en JSON
        header('Content-Type: application/json');

        // Convertimos el resultado a JSON y lo mostramos
        echo json_encode($mesas);
        break;

    default:
        // Si la acción no es "listar", avisamos que no es válida
        echo "Acción no válida.";
        break;
}

?>
