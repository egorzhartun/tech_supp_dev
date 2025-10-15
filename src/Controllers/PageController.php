<?php

namespace App\Controllers;

class PageController {

    public function index() {
        require_once dirname(__DIR__) . '/views/index.php';
    }

    public function login() {
        require_once dirname(__DIR__) . '/views/login.php';
    }

    public function register() {

        require_once dirname(__DIR__) . '/Views/register.php';
    }

    public function dashboard() {
        require_once dirname(__DIR__) . '/views/dashboard.php';
    }
}
