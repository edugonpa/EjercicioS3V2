<?php

require_once "../config/db.php";

class Producto {

    public static function crear($nombre) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO productos (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
    }

    public static function listar() {
        global $pdo;
        return $pdo->query("SELECT * FROM productos")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtener($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function actualizar($id, $nombre) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE productos SET nombre = ? WHERE id = ?");
        $stmt->execute([$nombre, $id]);
    }

    public static function eliminar($id) {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$id]);
    }
}