<?php
// src/auth.php
require_once __DIR__ . '/../config/config.php';

function is_logged_in() {
    return isset($_SESSION['user']);
}
function current_user() {
    return $_SESSION['user'] ?? null;
}
function require_login() {
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}
function require_admin() {
    if (!is_logged_in() || ($_SESSION['user']['role'] ?? '') !== 'admin') {
        header('HTTP/1.1 403 Forbidden');
        echo "Forbidden";
        exit;
    }
}