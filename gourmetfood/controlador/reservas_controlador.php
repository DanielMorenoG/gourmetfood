<?php

// Si la sesión no está iniciada, la iniciamos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluimos la conexión a la base de datos y el modelo de reservas
require_once "../configuracion/conexion.php";
require_once "../modelo/reservas.php";

class Reservas_controlador{
    private $modelo_reserva;

    public function __construct(){
        // Creamos una instancia del modelo Reservas
        $this->modelo_reserva = new Reservas();
    }

    // ==========================
    // Listar todas las reservas
    // ==========================
    public function listar_reservas() {
        // Antes de listar, eliminamos reservas pasadas
        $this->modelo_reserva->eliminar_reserva_pasadas();
        return $this->modelo_reserva->listar_reservas();
    }

    // ==========================
    // Listar reservas de un usuario específico
    // ==========================
    public function listar_reservas_usuario($id_usuario) {
        // Primero eliminamos reservas pasadas
        $this->modelo_reserva->eliminar_reserva_pasadas();
        return $this->modelo_reserva->listar_reservas_usuario($id_usuario);
    }

    // ==========================
    // Crear una nueva reserva
    // ==========================
    public function crear_reserva() {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $fecha = $_POST['fecha'];
            $hora = $_POST['hora'];
            $Usuarioid_usuario = $_POST['id_usuario'];
            $Sucursalid_sucursal = $_POST['id_sucursal'];
            $mesas = isset($_POST['mesas']) ? $_POST['mesas'] : []; // Array de mesas seleccionadas

            $reserva = new Reservas();
            $reserva->crear_reserva($fecha, $hora, $Usuarioid_usuario, $Sucursalid_sucursal, $mesas);

            // Guardamos mensaje de éxito y redirigimos
            session_start();
            $_SESSION['success_message'] = true;
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else { 
            echo "No se pudo realizar la reserva";
        }
    }

    // ==========================
    // Eliminar o cancelar una reserva
    // ==========================
    public function eliminar_reserva($id_reserva) {
        $this->modelo_reserva->eliminar_reserva($id_reserva);

        // Guardamos mensaje de éxito y redirigimos
        session_start();
        $_SESSION['success_message'] = true;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}
?>
