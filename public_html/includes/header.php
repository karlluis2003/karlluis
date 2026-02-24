<?php
if (!isset($PROJECT_ROOT)) {
    $PROJECT_ROOT = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/trimex_archive';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Trimex Digital Research Archive</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="/trimex_archive/assets/css/styles.css">

    <style>
        :root {
            --main-red: #b3001b;
            --dark-red: #800014;
            --light-bg: #f8f9fa;
        }

        body {
            background: var(--light-bg);
        }

        .card {
            border-radius: 16px;
        }

        .navbar {
            background-color: var(--main-red) !important;
        }

        .navbar-brand,
        .nav-link,
        .dropdown-toggle {
            color: #fff !important;
        }

        .nav-link:hover {
            opacity: 0.85;
        }

        .btn-red {
            background: var(--main-red);
            color: #fff;
        }
        .btn-red:hover {
            background: var(--dark-red);
            color: #fff;
        }
    </style>

</head>
<body>
