<?php

require_once "../configuracion/conexion.php";

class Pedido{
    private $db;

    public function __construct() {
       // Conectamos con la base de datos
       $this->db = Database::connect();
    }

    // ==========================
    // Listar todos los pedidos
    // ==========================
    public function listar_pedidos() {
        // Trae todos los pedidos junto con la info del usuario que los hizo
        $sql = "SELECT * FROM pedido 
                INNER JOIN usuario on usuario.id_usuario = pedido.Usuarioid_usuario 
                ORDER BY pedido.fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        // Devuelve un array con todos los pedidos
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================
    // Listar pedidos de un usuario específico
    // ==========================
    public function listar_pedidos_usuario($id_usuario) {
        $sql = "SELECT * FROM pedido 
                INNER JOIN usuario on usuario.id_usuario = pedido.Usuarioid_usuario 
                WHERE id_usuario = :id_usuario";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_usuario' => $id_usuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================
    // Generar un código aleatorio para un pedido
    // ==========================
    private function generarCodigoPedido($longitud = 8) {
        $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $codigo = '';
        for ($i = 0; $i < $longitud; $i++) {
            $codigo .= $caracteres[random_int(0, strlen($caracteres) - 1)];
        }
        return $codigo;
    }

    // ==========================
    // Asegurarse de que el código sea único
    // ==========================
    private function generarCodigoUnico() {
        do {
            $codigo = $this->generarCodigoPedido();
            $sql = "SELECT COUNT(*) FROM pedido WHERE codigo = :codigo";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':codigo' => $codigo]);
            $count = $stmt->fetchColumn();
        } while ($count > 0);

        return $codigo;
    }

    // ==========================
    // Crear o registrar un nuevo pedido
    // ==========================
    public function crear_pedido($direccion, $id_usuario) {
        $codigo = $this->generarCodigoUnico(); // Generamos un código único
        $fecha = date("Y-m-d H:i:s"); // Fecha actual
        $estado = "En proceso"; // Estado inicial del pedido

        $sql = "INSERT INTO pedido (codigo, fecha, direccion, estado, Usuarioid_usuario)
                VALUES (:codigo, :fecha, :direccion, :estado, :id_usuario)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':codigo' => $codigo,
            ':fecha' => $fecha,
            ':direccion' => $direccion,
            ':estado' => $estado,
            ':id_usuario' => $id_usuario
        ]);
    }

    // ==========================
    // Cambiar el estado de un pedido a "Entregado"
    // ==========================
    public function editar_pedido($id_pedido){
        $estado = "Entregado";

        $sql = "UPDATE pedido SET estado = :estado WHERE id_pedido = :id_pedido";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':id_pedido', $id_pedido, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // ==========================
    // Eliminar un pedido
    // ==========================
    public function eliminar_pedido($id_pedido){
        $sql = "DELETE FROM pedido WHERE id_pedido = :id_pedido";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_pedido' => $id_pedido]);

        return true;
    }
}
?>
