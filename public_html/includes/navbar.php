<?php
// includes/navbar.php

$u = current_user();

// Detect local vs live
$isLocal = strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
        || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false;

$base = $isLocal ? '/trimex_archive/public' : '';
?>
<nav class="navbar navbar-expand-lg" style="background-color: var(--main-red);">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="<?= $base ?>/index.php">Research Archive</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <!-- LEFT NAV -->
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="<?= $base ?>/index.php">Home</a>
        </li>

        <?php if ($u): ?>
          <!-- Upload + My Uploads -->
          <li class="nav-item">
            <a class="nav-link text-white" href="<?= $base ?>/upload.php">Upload</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" href="<?= $base ?>/my_uploads.php">My Uploads</a>
          </li>

          <!-- Approvals -->
          <?php if (in_array($u['role'], ['faculty','admin'])): ?>
            <li class="nav-item">
              <a class="nav-link text-white" href="<?= $base ?>/approvals.php">Approvals</a>
            </li>
          <?php endif; ?>

          <!-- Admin-only -->
          <?php if ($u['role'] === 'admin'): ?>
            <li class="nav-item">
              <a class="nav-link text-white" href="<?= $base ?>/admin.php">Admin</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="<?= $base ?>/users.php">Users</a>
            </li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>

      <!-- RIGHT NAV (NO LOGIN/REGISTER ANYMORE) -->
      <ul class="navbar-nav ms-auto">
        <?php if ($u): ?>
          <!-- Logged-in dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
              <?= htmlspecialchars(($u['name'] ?? $u['email']) . " (" . $u['role'] . ")") ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= $base ?>/logout.php">Logout</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
