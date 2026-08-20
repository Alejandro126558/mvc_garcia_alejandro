<?php
require_once 'config/database.php';

class Dueno {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM duenos ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM duenos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function save($nombre, $telefono, $email) {
        $stmt = $this->db->prepare("INSERT INTO duenos (nombre, telefono, email) VALUES (?, ?, ?)");
        return $stmt->execute([$nombre, $telefono, $email]);
    }

    public function update($id, $nombre, $telefono, $email) {
        $stmt = $this->db->prepare("UPDATE duenos SET nombre = ?, telefono = ?, email = ? WHERE id = ?");
        return $stmt->execute([$nombre, $telefono, $email, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM duenos WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
