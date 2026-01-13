<?php
require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Auth.php';

class HomeController {

    public function index() {
        Auth::requireLogin();
        View::render('home/index');
    }
}
