<?php
require_once __DIR__ . '/../core/Database.php';

class Section {

    public static function forCourse($courseId) {
        $db = Database::getInstance()->pdo;
        $stmt = $db->prepare("SELECT * FROM sections WHERE course_id = ?");
        $stmt->execute([$courseId]);
        return $stmt->fetchAll();
    }

public static function find($sectionId) {
    $db = Database::getInstance()->pdo;
    $stmt = $db->prepare("SELECT * FROM sections WHERE id = ?");
    $stmt->execute([$sectionId]);
    return $stmt->fetch();
}

public static function enrollmentCount($sectionId) {
    $db = Database::getInstance()->pdo;
    $stmt = $db->prepare(
        "SELECT COUNT(*) FROM enrollments WHERE section_id = ?"
    );
    $stmt->execute([$sectionId]);
    return (int)$stmt->fetchColumn();
}

}
