<?php
// public/index.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Common loader for public pages (LOCAL + LIVE)
$isLocal = strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
        || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false;

if ($isLocal) {
    require_once __DIR__ . '/../includes/auth.php';
} else {
    require_once __DIR__ . '/includes/auth.php';
}

include $PROJECT_ROOT . '/includes/header.php';
include $PROJECT_ROOT . '/includes/navbar.php';

$u = current_user();
?>


<?php if (!$u): ?>
  <!-- GUEST VIEW: Login / Register card -->
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm" style="border-radius:16px;">
          <div class="card-body text-center py-4">
            <h3 class="mb-3">Trimex Digital Research Archive</h3>
            <p class="text-muted mb-4">
              Please log in or create an account to access the research repository.
            </p>
            <div class="d-flex justify-content-center gap-2">
              <a href="login.php"
                 class="btn"
                 style="background-color:#b00020; color:#ffffff; border-radius:8px; padding:8px 24px;">
                Login
              </a>
              <a href="register.php"
                 class="btn"
                 style="background-color:#ffffff; color:#b00020; border:1px solid #b00020; border-radius:8px; padding:8px 24px;">
                Register
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include $PROJECT_ROOT . '/includes/footer.php'; ?>
  <?php exit; ?>
<?php endif; ?>

<?php
// LOGGED-IN VIEW

$q       = $_GET['q']       ?? '';
$program = $_GET['program'] ?? '';
$year    = $_GET['year']    ?? '';

$sql = "SELECT r.*, u.name AS uploader_name, u.role AS uploader_role
        FROM research r
        LEFT JOIN users u ON u.id = r.user_id
        WHERE r.status = 'approved'";

$params = [];

if ($q !== '') {
  $sql .= " AND r.title LIKE ?";
  $params[] = "%$q%";
}

if ($program !== '') {
  $sql .= " AND r.program LIKE ?";
  $params[] = "%$program%";
}

if ($year !== '') {
  $sql .= " AND r.year = ?";
  $params[] = $year;
}

$sql .= " ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-4">

  <!-- SEARCH CARD -->
  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Trimex Digital Research Archive</h4>
      </div>

      <form class="row g-2" method="get">
        <div class="col-md-6">
          <input name="q" class="form-control" placeholder="Search title" value="<?= e($q) ?>">
        </div>
        <div class="col-md-3">
          <input name="program" class="form-control" placeholder="Program" value="<?= e($program) ?>">
        </div>
        <div class="col-md-2">
          <input name="year" class="form-control" placeholder="Year" value="<?= e($year) ?>">
        </div>
        <div class="col-md-1 d-grid">
          <!-- GO BUTTON RED -->
          <button class="btn"
                  style="background-color:#b00020; color:#ffffff; border-radius:8px; border:1px solid #b00020;">
            Go
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- LIST OF CARDS -->
  <?php if (!$rows): ?>
    <div class="alert alert-info">No approved research found.</div>
  <?php endif; ?>

  <div class="row g-3">
    <?php foreach ($rows as $r): ?>
      <div class="col-md-6">
        <div class="card h-100 shadow-sm">
          <div class="card-body">

            <!-- Title -->
            <h5 class="mb-3" style="color:#b00020; font-weight:600;">
              <?= e($r['title']) ?>
            </h5>

            <!-- Author / Program / Year -->
            <?php
              $author = $r['authors']
                        ?? $r['uploader_name']
                        ?? $r['email']
                        ?? 'Unknown';
            ?>
            <div class="mb-2 text-muted" style="line-height:1.4;">
              <div>By: <strong><?= e($author) ?></strong></div>
              <div>Program: <strong><?= e($r['program'] ?? 'N/A') ?></strong></div>
              <div>Year: <strong><?= e($r['year'] ?? 'N/A') ?></strong></div>
            </div>

            <!-- Abstract -->
            <?php
              $abs   = $r['abstract'] ?? '';
              $short = mb_substr($abs, 0, 150, 'UTF-8');
            ?>
            <p class="mb-2">
              <?= nl2br(e($short)) ?><?= mb_strlen($abs, 'UTF-8') > 150 ? '…' : '' ?>
            </p>

            <!-- VIEW BUTTON RED OUTLINE -->
            <a class="btn btn-sm"
               style="border:1px solid #b00020; color:#b00020;"
               href="research_view.php?id=<?= (int)$r['id'] ?>">
              View
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include $PROJECT_ROOT . '/includes/footer.php'; ?>
