<?php
require_once __DIR__ . '/../core/Database.php';

class Course {

    public static function availableForStudent($userId) {
    $db = Database::getInstance()->pdo;

    $stmt = $db->prepare("
        SELECT c.*
        FROM courses c
        WHERE c.id NOT IN (
            SELECT s.course_id
            FROM enrollments e
            JOIN sections s ON e.section_id = s.id
            WHERE e.user_id = ?
        )
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}
    public static function all() {
        $db = Database::getInstance()->pdo;
        return $db->query("SELECT * FROM courses")->fetchAll();
    }

    public static function search($keyword) {
        $db = Database::getInstance()->pdo;
        $stmt = $db->prepare(
            "SELECT * FROM courses WHERE code LIKE ? OR title LIKE ?"
        );
        $q = "%$keyword%";
        $stmt->execute([$q, $q]);
        return $stmt->fetchAll();
    }
}
