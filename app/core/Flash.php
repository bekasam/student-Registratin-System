<?php

class Flash {

    public static function set($key, $message) {
        Auth::start();
        $_SESSION['flash'][$key] = $message;
    }

    public static function get($key) {
        Auth::start();

        if (!empty($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }

        return null;
    }
}
