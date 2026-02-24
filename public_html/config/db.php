<?php
// config/db.php

// Detect kung LOCAL (XAMPP) or LIVE (Hostinger)
$isLocal = strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
        || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false;

if ($isLocal) {
    // 👉 LOCAL (XAMPP)
    $host = '127.0.0.1';           // usually localhost or 127.0.0.1

    // ❗ Palitan mo kung iba talaga DB name mo sa XAMPP
    // Halimbawa kung "trimex_archive_db" ang gamit mo doon:
    // $db = 'trimex_archive_db';
    $db   = 'trimex_archive';

    $user = 'root';                // default XAMPP
    $pass = '';                    // default XAMPP (walang password)
} else {
    // 👉 LIVE (HOSTINGER)
    $host = 'localhost';
    $db   = 'u737380647_trimex_archive';
    $user = 'u737380647_admin_user';
    $pass = 'GjQ:D?q0R';
}

$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('Database connection failed: ' . $e->getMessage());
}
