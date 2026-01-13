<?php
require_once __DIR__ . '/../core/Database.php';

class Report {

    public static function stats() {
        $db = Database::getInstance()->pdo;

        return [
            'students' => $db->query(
                "SELECT COUNT(*) FROM users WHERE role='student'"
            )->fetchColumn(),

            'active_students' => $db->query(
                "SELECT COUNT(*) FROM users WHERE role='student' AND status='active'"
            )->fetchColumn(),

            'disabled_students' => $db->query(
                "SELECT COUNT(*) FROM users WHERE role='student' AND status='disabled'"
            )->fetchColumn(),

            'courses' => $db->query(
                "SELECT COUNT(*) FROM courses"
            )->fetchColumn(),

            'sections' => $db->query(
                "SELECT COUNT(*) FROM sections"
            )->fetchColumn(),

            'enrollments' => $db->query(
                "SELECT COUNT(*) FROM enrollments"
            )->fetchColumn(),
        ];
    }

    public static function recentLogs($limit = 10) {
        $db = Database::getInstance()->pdo;

        $stmt = $db->prepare("
            SELECT l.action, l.created_at, u.email
            FROM logs l
            LEFT JOIN users u ON l.user_id = u.id
            ORDER BY l.created_at DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
