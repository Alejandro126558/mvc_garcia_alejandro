<?php
require_once 'config/database.php';

class Mascota {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function getAll() {
        $sql = "SELECT m.*, d.nombre AS nombre_dueno 
                FROM mascotas m 
                INNER JOIN duenos d ON m.dueno_id = d.id 
                ORDER BY m.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM mascotas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function save($nombre, $especie, $raza, $dueno_id) {
        $stmt = $this->db->prepare("INSERT INTO mascotas (nombre, especie, raza, dueno_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$nombre, $especie, $raza, $dueno_id]);
    }

    public function update($id, $nombre, $especie, $raza, $dueno_id) {
        $stmt = $this->db->prepare("UPDATE mascotas SET nombre = ?, especie = ?, raza = ?, dueno_id = ? WHERE id = ?");
        return $stmt->execute([$nombre, $especie, $raza, $dueno_id, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM mascotas WHERE id = ?");
        return $stmt->execute([$id]);
    }
}