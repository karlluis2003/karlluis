<?php
// public/approvals.php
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

$role = $u['role'] ?? '';
if (!in_array($role, ['faculty', 'admin'], true)) {
    header("Location: index.php");
    exit;
}


// Handle approve / reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['research_id'], $_POST['action'])) {
    $id     = (int) $_POST['research_id'];
    $action = $_POST['action'];

    if ($id > 0 && in_array($action, ['approve', 'reject'], true)) {
        $newStatus = ($action === 'approve') ? 'approved' : 'rejected';

        $stmt = $pdo->prepare("UPDATE research SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $id]);

        // Optional: you can add flash via GET parameter
        header("Location: approvals.php?msg=" . urlencode("Research has been {$newStatus}."));
        exit;
    }
}

// Get pending research list
$stmt = $pdo->query("
    SELECT r.*, u.name AS uploader_name, u.role AS uploader_role
    FROM research r
    JOIN users u ON u.id = r.user_id
    WHERE r.status = 'pending'
    ORDER BY r.created_at DESC
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$msg = $_GET['msg'] ?? '';
?>

<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">
      Approvals
      <?php if ($role === 'faculty'): ?>
        <small class="text-muted" style="font-size: 0.8rem;">(Faculty)</small>
      <?php elseif ($role === 'admin'): ?>
        <small class="text-muted" style="font-size: 0.8rem;">(Admin)</small>
      <?php endif; ?>
    </h4>
  </div>

  <?php if ($msg): ?>
    <div class="alert alert-success alert-sm py-2"><?= e($msg) ?></div>
  <?php endif; ?>

  <?php if (!$rows): ?>
    <div class="alert alert-info">No pending submissions at the moment.</div>
  <?php else: ?>
    <div class="list-group">
      <?php foreach ($rows as $r): ?>
        <div class="list-group-item">
          <div class="d-flex w-100 justify-content-between">
            <div>
              <h5 class="mb-1" style="color:#b00020; font-weight:600;">
                <?= e($r['title']) ?>
              </h5>
              <small class="d-block text-muted">
                Authors: <?= e($r['authors'] ?? 'N/A') ?>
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
              <small class="d-block text-muted">
                Submitted on: <?= e($r['created_at'] ?? '') ?>
              </small>
            </div>
            <div class="text-end">
              <a href="research_view.php?id=<?= (int)$r['id'] ?>"
                 class="btn btn-sm btn-outline-secondary mb-2" target="_blank">
                View
              </a>

              <form method="post" class="d-inline">
                <input type="hidden" name="research_id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="action" value="approve">
                <button class="btn btn-sm btn-success"
                        onclick="return confirm('Approve this research?');">
                  Approve
                </button>
              </form>

              <form method="post" class="d-inline">
                <input type="hidden" name="research_id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="action" value="reject">
                <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Reject this research?');">
                  Reject
                </button>
              </form>
            </div>
          </div>

          <?php if (!empty($r['abstract'])): ?>
            <p class="mb-1 mt-2">
              <?php
                $abs   = $r['abstract'] ?? '';
                $short = mb_substr($abs, 0, 180, 'UTF-8');
                echo nl2br(e($short));
                if (mb_strlen($abs, 'UTF-8') > 180) echo '…';
              ?>
            </p>
          <?php endif; ?>

        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php include $PROJECT_ROOT . '/includes/footer.php'; ?>
