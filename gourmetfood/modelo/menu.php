<?php

require_once "../configuracion/conexion.php";

class Menu{
    private $db;

    public function __construct() {
       // Conectamos a la base de datos
       $this->db = Database::connect();
    }

    // ==========================
    // Listar todo el menú
    // ==========================
    public function listar_menu() {
        // Trae todos los platos junto con el tipo de menú al que pertenecen
        $sql = "SELECT * FROM menu 
                INNER JOIN tipo_menu ON menu.Tipo_Menuid_tipo_menu=tipo_menu.id_tipo_menu 
                ORDER BY menu.id_menu ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        // Devuelve un array con todos los platos
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================
    // Crear un nuevo plato
    // ==========================
    public function crear_plato($nombre, $descripcion, $imagen, $precio, $tipo_menu) {
        $sql = "INSERT INTO menu (nombre, descripcion, imagen, precio, Tipo_Menuid_tipo_menu) 
                VALUES (:nombre, :descripcion, :imagen, :precio, :tipo_menu)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre, 
            ':descripcion' => $descripcion, 
            ':imagen' => $imagen, 
            ':precio' => $precio, 
            ':tipo_menu' => $tipo_menu
        ]);

        return true;
    }

    // ==========================
    // Obtener un plato por su ID
    // ==========================
    public function obtener_plato_id($id_menu) {
        $sql = "SELECT * FROM menu WHERE id_menu = :id_menu";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_menu' => $id_menu]);

        // Devuelve un array con la información del plato
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================
    // Editar un plato existente
    // ==========================
    public function editar_plato($id_menu, $nombre, $descripcion, $imagen, $precio, $tipo_menu){
        $sql = "UPDATE menu 
                SET nombre = :nombre, descripcion = :descripcion, imagen = :imagen, precio = :precio, Tipo_Menuid_tipo_menu = :tipo_menu 
                WHERE id_menu = :id_menu";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':imagen' => $imagen,
            ':precio' => $precio,
            ':tipo_menu' => $tipo_menu,
            ':id_menu' => $id_menu
        ]);

        return true;
    }

    // ==========================
    // Eliminar un plato
    // ==========================
    public function eliminar_plato($id_menu){
        $sql = "DELETE FROM menu WHERE id_menu = :id_menu";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_menu' => $id_menu]);

        return true;
    }
}
?>
