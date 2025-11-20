<?php

// Incluimos la conexión a la base de datos y el modelo de pedidos
require_once "../configuracion/conexion.php";
require_once "../modelo/pedido.php";

class Pedido_controlador{
    private $modelo_pedido;

    public function __construct(){
        // Creamos una instancia del modelo Pedido para usar sus funciones
        $this->modelo_pedido = new Pedido();
    }

    // ==========================
    // Listar todos los pedidos
    // ==========================
    public function listar_pedidos() {
        return $this->modelo_pedido->listar_pedidos();
    }

    // ==========================
    // Listar pedidos de un usuario específico
    // ==========================
    public function listar_pedidos_usuario($id_usuario) {
        return $this->modelo_pedido->listar_pedidos_usuario($id_usuario);
    }

    // ==========================
    // Crear un nuevo pedido
    // ==========================
    public function crear_pedido() {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $direccion = $_POST['direccion'];
            $id_usuario = $_POST['id_usuario'];

            $pedido = new Pedido();
            $pedido->crear_pedido($direccion, $id_usuario);

            // Guardar mensaje de éxito y redirigir
            session_start();
            $_SESSION['success_message'] = true;
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else { 
            echo "No se pudo realizar el pedido";
        }
    }

    // ==========================
    // Editar un pedido (por ejemplo marcarlo como entregado)
    // ==========================
    public function editar_pedido(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id_pedido = $_POST['id_pedido'];

            $pedido = new Pedido();
            $pedido->editar_pedido($id_pedido);

            // Guardar mensaje de éxito y redirigir
            session_start();
            $_SESSION['success_message'] = true;
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else { 
            echo "No se pudo editar ";
        }
    }

    // ==========================
    // Eliminar un pedido
    // ==========================
    public function eliminar_pedido(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id_pedido = $_POST['id_pedido'];

            $pedido = new Pedido();
            $pedido->eliminar_pedido($id_pedido);

            // Guardar mensaje de éxito y redirigir
            session_start();
            $_SESSION['success_message'] = true;
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else { 
            echo "No se pudo eliminar el pedido";
        }
    }
}
?>
