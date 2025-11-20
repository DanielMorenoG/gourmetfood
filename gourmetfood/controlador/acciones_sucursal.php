<?php

// Incluimos el archivo que tiene el controlador de sucursales
require_once "../controlador/sucursal_controlador.php";

// Creamos una instancia del controlador de sucursales
$controlador = new Sucursal_controlador();

// Capturamos la acción que nos llega por la URL (por ejemplo ?accion=listar)
$accion = $_GET['accion'] ?? '';

// Dependiendo de la acción que recibamos, hacemos algo
switch ($accion) {

    case 'listar':
        // Listar todas las sucursales
        $controlador->listar_sucursales();
        break;

    case 'sucursal_id':
        // Obtener información de una sucursal específica
        $id_sucursal = $_GET['id_sucursal'] ?? null;

        if ($id_sucursal) {
            // Si nos dan id, buscamos esa sucursal
            $resultado = $controlador->obtener_sucursal_id($id_sucursal);
            print_r($resultado); // Mostrar los resultados
        } else {
            // Si no nos dan id, avisamos
            echo "Falta el parámetro id_sucursal";
        }
        break;

    case 'crear':
        // Crear una nueva sucursal
        $controlador->crear_sucursal();
        break;

    case 'editar':
        // Editar una sucursal existente
        $controlador->editar_sucursal();
        break;

    case 'eliminar':
        // Eliminar una sucursal
        $controlador->eliminar_sucursal();
        break;

    default:
        // Si la acción no es válida, avisamos
        echo "Acción no válida.";
        break;
}

?>
