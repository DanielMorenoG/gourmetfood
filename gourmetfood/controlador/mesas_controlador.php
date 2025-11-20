<?php

// Si la sesión no está iniciada, la iniciamos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluimos la conexión a la base de datos y el modelo de mesas
require_once "../configuracion/conexion.php";
require_once "../modelo/mesas.php";

class Mesas_Controlador{
    private $modelo_mesas;

    public function __construct(){
        // Creamos una instancia del modelo de mesas para usar sus funciones
        $this->modelo_mesas = new Mesas();
    }

    // ==========================
    // Listar todas las mesas de una sucursal
    // ==========================
    public function listar_mesas($id_sucursal){
        // Llama al modelo para obtener las mesas de la sucursal indicada
        $resultado = $this->modelo_mesas->listar_mesas($id_sucursal); // ✔ Pasamos el parámetro
        return $resultado;
    }
}
?>
