<?php
require_once __DIR__ . '/config.php';

function is_logged_in() {
    return isset($_SESSION['user']) && isset($_SESSION['user']['id']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function require_role($roles) {
    $user = current_user();
    if (!$user || !in_array($user['role'], (array)$roles)) {
        http_response_code(403);
        echo "Forbidden";
        exit;
    }
}

function sanitize_filename($filename) {
    return preg_replace("/[^A-Za-z0-9_\-\.]/", "_", $filename);
}
?>
