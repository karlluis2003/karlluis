<?php
// public/admin.php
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

// Only admin allowed
if (($u['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}



// Quick stats
$totalUsers    = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalResearch = (int)$pdo->query("SELECT COUNT(*) FROM research")->fetchColumn();
$pending       = (int)$pdo->query("SELECT COUNT(*) FROM research WHERE status='pending'")->fetchColumn();
$approved      = (int)$pdo->query("SELECT COUNT(*) FROM research WHERE status='approved'")->fetchColumn();

// Recent pending list
$stmt = $pdo->query("
    SELECT r.id,
           r.title,
           r.created_at,
           u.name AS uploader_name,
           u.email AS uploader_email,
           u.role AS uploader_role
    FROM research r
    JOIN users u ON u.id = r.user_id
    WHERE r.status = 'pending'
    ORDER BY r.created_at DESC
    LIMIT 10
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-4">
  <h4 class="fw-bold mb-3">Admin Dashboard</h4>

  <!-- STATS CARDS -->
  <div class="row g-3 mb-3">
    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="text-muted small">Users</div>
          <div class="h4 mb-0"><?= $totalUsers ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="text-muted small">Research (All)</div>
          <div class="h4 mb-0"><?= $totalResearch ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="text-muted small">Approved</div>
          <div class="h4 mb-0"><?= $approved ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="text-muted small">Pending</div>
          <div class="h4 mb-0"><?= $pending ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- RECENT PENDING SUBMISSIONS -->
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Recent Pending Submissions</h5>
        <a class="btn btn-sm btn-outline-primary" href="approvals.php">Go to Approvals</a>
      </div>

      <?php if (!$rows): ?>
        <div class="text-muted">No pending items.</div>
      <?php else: ?>
        <div class="list-group">
          <?php foreach ($rows as $r): ?>
            <a class="list-group-item list-group-item-action"
               href="research_view.php?id=<?= (int)$r['id'] ?>">
              <div class="d-flex w-100 justify-content-between">
                <div>
                  <div class="fw-semibold"><?= e($r['title']) ?></div>
                  <small class="d-block text-muted">
                    Uploader: <?= e($r['uploader_name'] ?? $r['uploader_email']) ?>
                    <?php if (!empty($r['uploader_role'])): ?>
                      (<?= e($r['uploader_role']) ?>)
                    <?php endif; ?>
                  </small>
                </div>
                <small class="text-muted">
                  <?= e($r['created_at'] ?? '') ?>
                </small>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include $PROJECT_ROOT . '/includes/footer.php'; ?>
