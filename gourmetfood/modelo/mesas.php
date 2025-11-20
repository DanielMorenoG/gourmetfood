<?php
require_once "../configuracion/conexion.php";

class Mesas{
    private $db;

    public function __construct() {
       // Conectamos con la base de datos usando la clase Database
       $this->db = Database::connect();
    }

    // ==========================
    // Listar mesas de una sucursal específica
    // ==========================
    public function listar_mesas($id_sucursal) {
        // Este SQL une la tabla de sucursales con la de mesas para traer:
        // id de la mesa, número, estado, nombre de la sucursal y su id
        $sql = "SELECT mesa.id_mesa, mesa.numero_mesa, mesa.estado, sucursal.nombre, sucursal.id_sucursal
                FROM sucursal
                INNER JOIN mesa ON mesa.sucursal_id = sucursal.id_sucursal
                WHERE sucursal.id_sucursal = :id_sucursal";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_sucursal' => $id_sucursal]);

        // Devuelve un array con todas las mesas de esa sucursal
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
