<?php

class Auth {

    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function check() {
        self::start();
        return isset($_SESSION['user_id']);
    }

    public static function userId() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role() {
        return $_SESSION['role'] ?? null;
    }

    public static function requireLogin() {
        if (!self::check()) {
            header("Location: /srs/public/?url=auth/login");
            exit;
        }
    }

    public static function requireAdmin() {
        self::requireLogin();
        if (self::role() !== 'admin') {
            die("Access denied");
        }
    }

    public static function logout() {
        self::start();
        session_destroy();
    }
}
