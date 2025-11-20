<?php

// Incluimos la conexión a la base de datos y el modelo de menú
require_once "../configuracion/conexion.php";
require_once "../modelo/menu.php";

class Menu_controlador{
    private $modelo_menu;

    public function __construct(){
        // Creamos una instancia del modelo de menú para usar sus funciones
        $this->modelo_menu = new Menu();
    }

    // ==========================
    // Listar todos los platos del menú
    // ==========================
    public function listar_menu(){
        // Llama al modelo para obtener todos los platos
        $resultado = $this->modelo_menu->listar_menu();
        return $resultado;
    }

    // ==========================
    // Obtener un plato por su ID
    // ==========================
    public function obtener_plato_id($id_menu){
        $menu = new Menu();
        return $menu->obtener_plato_id($id_menu);
    }

    // ==========================
    // Crear un nuevo plato
    // ==========================
    public function crear_plato(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            $tipo_menu = $_POST['tipo_menu'];

            // Crear carpeta "uploads" si no existe
            $carpeta = "../uploads/";
            if (!file_exists($carpeta)) {
                mkdir($carpeta, 0777, true);
            }

            // Guardar la imagen con un nombre único
            $nombreImagen = time() . "_" . basename($_FILES['imagen']['name']);
            $rutaImagen = $carpeta . $nombreImagen;

            // Validar tamaño máximo de 2 MB
            $tamanoMaximo = 2 * 1024 * 1024; // 2 MB
            if ($_FILES['imagen']['size'] > $tamanoMaximo) {
                die("La imagen supera el tamaño máximo permitido (2 MB)");
            }

            // Mover la imagen al servidor
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen)) {
                // Guardar la información del plato en la base de datos
                $menu = new Menu();
                $menu->crear_plato($nombre, $descripcion, $nombreImagen, $precio, $tipo_menu);

                // Guardar mensaje de éxito y redirigir
                session_start();
                $_SESSION['success_message'] = true;
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            } else {
                echo "Error al subir la imagen";
            }
        } else {
            echo "No se pudo crear el plato";
        }
    }

    // ==========================
    // Editar un plato existente
    // ==========================
    public function editar_plato(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id_menu = $_POST['id_menu'];
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            $tipo_menu = $_POST['tipo_menu'];

            // Crear carpeta "uploads" si no existe
            $carpeta = "../uploads/";
            if (!file_exists($carpeta)) {
                mkdir($carpeta, 0777, true);
            }

            // Guardar la nueva imagen
            $nombreImagen = time() . "_" . basename($_FILES['imagen']['name']);
            $rutaImagen = $carpeta . $nombreImagen;

            // Validar tamaño máximo
            $tamanoMaximo = 2 * 1024 * 1024; // 2 MB
            if ($_FILES['imagen']['size'] > $tamanoMaximo) {
                die("La imagen supera el tamaño máximo permitido (2 MB)");
            }

            // Mover imagen al servidor y actualizar la base de datos
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen)) {
                $menu = new Menu();
                $menu->editar_plato($id_menu, $nombre, $descripcion, $nombreImagen, $precio, $tipo_menu);

                session_start();
                $_SESSION['success_message'] = true;
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            } else {
                echo "Error al subir la imagen";
            }
        } else { 
            echo "No se pudo editar ";
        }
    }

    // ==========================
    // Eliminar un plato
    // ==========================
    public function eliminar_plato(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id_menu = $_POST['id_menu'];

            $menu = new Menu();
            
            // Obtener datos del plato para borrar la imagen si existe
            $plato = $menu->obtener_plato_id($id_menu);
            if ($plato && !empty($plato['imagen'])) {
                $rutaImagen = "../uploads/" . $plato['imagen'];
                if (file_exists($rutaImagen)) {
                    unlink($rutaImagen); // Borrar imagen del servidor
                }
            }

            // Eliminar plato de la base de datos
            $menu->eliminar_plato($id_menu);

            // Guardar mensaje de éxito y redirigir
            session_start();
            $_SESSION['success_message'] = true;
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else { 
            echo "No se pudo eliminar el plato";
        }
    }
}

?>
