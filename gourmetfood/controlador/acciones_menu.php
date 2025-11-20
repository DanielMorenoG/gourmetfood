<?php

// Incluimos el archivo que contiene el controlador de menú
require_once "../controlador/menu_controlador.php";

// Creamos una instancia del controlador de menú para usar sus funciones
$controlador = new Menu_controlador();

// Obtenemos la acción que nos llega por la URL (por ejemplo ?accion=listar)
$accion = $_GET['accion'] ?? '';

// Dependiendo de la acción que nos envíen, hacemos algo diferente
switch ($accion) {
    
    case 'listar':
        // Si la acción es "listar", llamamos a la función que muestra todos los platos del menú
        $controlador->listar_menu();
        break;

    case 'menu_id':
        // Si la acción es "menu_id", esperamos que nos envíen un id de plato
        $id_menu = $_GET['id_menu'] ?? null;

        if ($id_menu) {
            // Si tenemos id, buscamos ese plato en específico
            $resultado = $controlador->obtener_plato_id($id_menu);
            // print_r($resultado); // Opcional: imprimir los detalles del plato
        } else {
            // Si no nos dan id, avisamos que hace falta
            echo "Falta el parámetro id_usuario.";
        }
        break;

    case 'crear':
        // Si la acción es "crear", llamamos a la función que agrega un nuevo plato
        $controlador->crear_plato();
        break;

    case 'editar':
        // Si la acción es "editar", llamamos a la función que modifica un plato existente
        $controlador->editar_plato();
        break;

    case 'eliminar':
        // Si la acción es "eliminar", llamamos a la función que borra un plato
        $controlador->eliminar_plato();
        break;

    default:
        // Si nos llega cualquier otra acción que no conocemos, avisamos
        echo "Acción no válida.";
        break;
}

?>
