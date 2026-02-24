<?php
// includes/auth.php

// Secure session settings
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_httponly', 1);

session_start();

// Habang nagde-debug, naka-on errors
ini_set('display_errors', 1);
error_reporting(E_ALL);

/*
 * PROJECT ROOT
 *
 * LOCAL (XAMPP):
 *   C:\xampp\htdocs\trimex_archive\includes\auth.php
 *   dirname(__DIR__) = C:\xampp\htdocs\trimex_archive
 *
 * LIVE (HOSTINGER):
 *   /home/.../public_html/includes/auth.php
 *   dirname(__DIR__) = /home/.../public_html
 */
$PROJECT_ROOT = dirname(__DIR__);

// Load DB + helpers + roles
require_once $PROJECT_ROOT . '/config/db.php';
require_once $PROJECT_ROOT . '/includes/helpers.php';
if (file_exists($PROJECT_ROOT . '/includes/roles.php')) {
    require_once $PROJECT_ROOT . '/includes/roles.php';
}

/**
 * 1) LOGIN BRIDGE – tinatawag ng login.php via fetch()
 *    JS sends: firebase_email
 *    If user exists sa `users` table:
 *       -> set $_SESSION['user_id']
 *       -> echo "OK"
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['firebase_email'])) {
    $email = trim($_POST['firebase_email'] ?? '');

    if ($email === '') {
        echo "NO_EMAIL";
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // create PHP session
        $_SESSION['user_id'] = $user['id'];
        echo "OK";
    } else {
        // may Firebase account pero wala sa `users` table
        echo "NO_ACCOUNT";
    }
    exit;
}

/**
 * Kunin current logged-in user (from MySQL session)
 */
function current_user() {
    global $pdo;

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$u) {
        unset($_SESSION['user_id']);
        return null;
    }

    return $u;
}

/**
 * Require login
 */
function require_login() {
    $u = current_user();
    if (!$u) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Logout helper
 */
function logout_user() {
    $_SESSION = [];
    if (session_id() !== '' || isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    session_destroy();
}
