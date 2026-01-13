<?php
require_once __DIR__ . '/../core/Database.php';

class User {

    public static function students() {
        $db = Database::getInstance()->pdo;
        return $db->query(
            "SELECT * FROM users WHERE role='student'"
        )->fetchAll();
    }

    public static function find($id) {
        $db = Database::getInstance()->pdo;
        $stmt = $db->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function update($id, $data) {
        $db = Database::getInstance()->pdo;

        $stmt = $db->prepare("
            UPDATE users SET
                name = ?,
                student_id = ?,
                department = ?,
                phone = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $data['name'],
            $data['student_id'],
            $data['department'],
            $data['phone'],
            $id
        ]);
    }

    public static function disable($id) {
        $db = Database::getInstance()->pdo;
        $db->prepare(
            "UPDATE users SET status='disabled' WHERE id=?"
        )->execute([$id]);
    }

    public static function enable($id) {
        $db = Database::getInstance()->pdo;
        $db->prepare(
            "UPDATE users SET status='active' WHERE id=?"
        )->execute([$id]);
    }
}
