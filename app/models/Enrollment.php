<?php
require_once __DIR__ . '/Section.php';
require_once __DIR__ . '/../core/Database.php';

class Enrollment {

public static function enroll($userId, $sectionId) {
    $db = Database::getInstance()->pdo;

    $section = Section::find($sectionId);
    $current = Section::enrollmentCount($sectionId);

    if ($current >= $section['capacity']) {
        throw new Exception("Section is full");
    }

    $stmt = $db->prepare(
        "INSERT INTO enrollments (user_id, section_id) VALUES (?, ?)"
    );

    // execute enrollment
    $stmt->execute([$userId, $sectionId]);

    //  LOG ENROLL ACTION (AFTER SUCCESS)
    $db->prepare(
        "INSERT INTO logs (user_id, action)
         VALUES (?, ?)"
    )->execute([
        $userId,
        'Enrolled in section ID ' . $sectionId
    ]);

    return true;
}



public static function drop($userId, $sectionId) {
    $db = Database::getInstance()->pdo;

    $stmt = $db->prepare(
        "DELETE FROM enrollments WHERE user_id = ? AND section_id = ?"
    );

    // execute drop
    $stmt->execute([$userId, $sectionId]);

    // LOG DROP ACTION (AFTER SUCCESS)
    $db->prepare(
        "INSERT INTO logs (user_id, action)
         VALUES (?, ?)"
    )->execute([
        $userId,
        'Dropped section ID ' . $sectionId
    ]);

    return true;
}


public static function byUser($userId) {
    $db = Database::getInstance()->pdo;

    $stmt = $db->prepare("
        SELECT 
            c.code, 
            c.title, 
            s.section_code,
            s.id AS section_id
        FROM enrollments e
        JOIN sections s ON e.section_id = s.id
        JOIN courses c ON s.course_id = c.id
        WHERE e.user_id = ?
    ");

    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}




}
