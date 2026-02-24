<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$isLocal = strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
        || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false;

if ($isLocal) {
    require_once __DIR__ . '/../includes/auth.php';
} else {
    require_once __DIR__ . '/includes/auth.php';
}

include $PROJECT_ROOT . '/includes/header.php';
include $PROJECT_ROOT . '/includes/navbar.php';

require_login();
$u = current_user();


if (($u['role'] ?? '') === 'admin') {
    $stmt = $pdo->query("
        SELECT r.*, u.name AS uploader_name, u.role AS uploader_role
        FROM research r
        JOIN users u ON u.id = r.user_id
        ORDER BY r.created_at DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name AS uploader_name, u.role AS uploader_role
        FROM research r
        JOIN users u ON u.id = r.user_id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$u['id']]);
}
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-4">
  <h4 class="fw-bold mb-3">My Uploads</h4>

  <div class="list-group">
    <?php foreach ($rows as $r): ?>
      <?php
        $status = strtolower($r['status'] ?? 'pending');
        $statusClass =
          $status === 'approved' ? 'text-success' :
          ($status === 'rejected' ? 'text-danger' : 'text-muted');
      ?>
      <a href="research_view.php?id=<?= (int)$r['id'] ?>"
         class="list-group-item list-group-item-action">

        <div class="d-flex w-100 justify-content-between">
          <h6 class="mb-1"><?= e($r['title']) ?></h6>
          <small class="<?= $statusClass ?>"><?= strtoupper($status) ?></small>
        </div>

        <small class="d-block text-muted">
          <?= e($r['authors'] ?? '') ?>
        </small>

        <small class="d-block text-muted">
          Program: <?= e($r['program'] ?? 'N/A') ?> • Year: <?= e($r['year'] ?? 'N/A') ?>
        </small>

        <small class="d-block text-muted">
          Uploader: <?= e($r['uploader_name'] ?? 'Unknown') ?>
          <?php if (!empty($r['uploader_role'])): ?>
            (<?= e($r['uploader_role']) ?>)
          <?php endif; ?>
        </small>
      </a>
    <?php endforeach; ?>

    <?php if (!$rows): ?>
      <div class="text-muted p-3">No uploads yet.</div>
    <?php endif; ?>
  </div>
</div>

<?php include $PROJECT_ROOT . '/includes/footer.php'; ?>
