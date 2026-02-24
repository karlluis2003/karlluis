<?php
// public/research_view.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Detect kung LOCAL (XAMPP) or LIVE (Hostinger)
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

// ========================= GET RESEARCH =========================
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Invalid research ID.</div></div>';
    include $PROJECT_ROOT . '/includes/footer.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT r.*,
           u.name  AS uploader_name,
           u.email AS uploader_email,
           u.role  AS uploader_role
    FROM research r
    LEFT JOIN users u ON r.user_id = u.id
    WHERE r.id = ?
    LIMIT 1
");
$stmt->execute([$id]);
$research = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$research) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Research not found.</div></div>';
    include $PROJECT_ROOT . '/includes/footer.php';
    exit;
}

// Variables
$title        = $research['title']        ?? '';
$authors      = $research['authors']      ?? '';
$program      = $research['program']      ?? '';
$year         = $research['year']         ?? '';
$abstract     = $research['abstract']     ?? '';
$status       = $research['status']       ?? 'pending';
$filePath     = $research['file_path']    ?? '';   // Ex: uploads/filename.pdf
$createdAt    = $research['created_at']   ?? '';
$uploaderName = $research['uploader_name'] ?: ($research['uploader_email'] ?? 'Unknown');
$uploaderRole = $research['uploader_role'] ?? '';

?>
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      <div class="card shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-4">

          <!-- TITLE -->
          <h2 class="fw-bold" style="color:#a50000;"><?= e($title) ?></h2>

          <!-- META INFO -->
          <div class="mt-3" style="line-height:1.6;">
            <p><strong>Authors:</strong> <?= e($authors) ?></p>
            <p><strong>Program:</strong> <?= e($program) ?></p>
            <p><strong>Year:</strong> <?= e($year) ?></p>

            <p>
              <strong>Uploaded by:</strong>
              <?= e($uploaderName) ?>
              <?= $uploaderRole ? "(".e($uploaderRole).")" : "" ?>
            </p>

            <p><strong>Uploaded on:</strong> <?= e($createdAt) ?></p>

            <p>
              <strong>Status:</strong>
              <?php
                $badge = $status === 'approved' ? 'bg-success' :
                         ($status === 'rejected' ? 'bg-danger' : 'bg-secondary');
              ?>
              <span class="badge <?= $badge ?>">
                <?= strtoupper(e($status)) ?>
              </span>
            </p>
          </div>

          <!-- ABSTRACT -->
          <h4 class="mt-4">Abstract</h4>
          <p class="mt-2" style="text-align: justify;"><?= nl2br(e($abstract)) ?></p>

          <!-- BUTTONS -->
          <?php if ($filePath): ?>
            <div class="mt-4 d-flex gap-2">
                <!-- VIEW BUTTON (RED) -->
                <button type="button"
                        class="btn"
                        style="background-color:#a50000; color:white; border:1px solid #a50000;"
                        data-bs-toggle="modal"
                        data-bs-target="#filePreviewModal">
                  View File
                </button>

                <!-- DOWNLOAD BUTTON (RED) -->
                <a href="download.php?id=<?= (int)$research['id'] ?>"
                   class="btn"
                   style="background-color:#a50000; color:white; border:1px solid #a50000;">
                  Download File
                </a>
            </div>
          <?php endif; ?>

        </div>
      </div>

    </div>
  </div>
</div>

<?php if ($filePath): ?>
<!-- =================== CENTERED MODAL (PDF PREVIEW) =================== -->
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"
       style="max-width:1100px; width:90%;">
    <div class="modal-content" style="height:90vh;">
      
      <div class="modal-header">
        <h5 class="modal-title"><?= e($title) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-0 d-flex justify-content-center align-items-center"
           style="height: calc(90vh - 56px);">
        <div style="width:100%; height:100%; max-width:1000px; margin:0 auto;">
          <iframe 
              src="<?= e($filePath) ?>" 
              style="width:100%; height:100%; border:none;">
          </iframe>
        </div>
      </div>

    </div>
  </div>
</div>
<?php endif; ?>

<?php include $PROJECT_ROOT . '/includes/footer.php'; ?>
