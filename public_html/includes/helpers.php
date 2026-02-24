<?php

function redirect($path) {
    header("Location: {$path}");
    exit;
}

function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function is_admin() {
    $u = current_user();
    return $u && ($u['role'] ?? '') === 'admin';
}

?>
