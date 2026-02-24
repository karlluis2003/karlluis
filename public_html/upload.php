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


$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title    = trim($_POST['title']    ?? '');
    $authors  = trim($_POST['authors']  ?? '');
    $program  = trim($_POST['program']  ?? '');
    $year     = trim($_POST['year']     ?? '');
    $abstract = trim($_POST['abstract'] ?? '');

    if ($title === '')    $errors[] = 'Title is required.';
    if ($authors === '')  $errors[] = 'Authors are required.';
    if ($program === '')  $errors[] = 'Program is required.';
    if ($year === '')     $errors[] = 'Year is required.';
    if ($abstract === '') $errors[] = 'Abstract is required.';

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Research file is required.';
    }

    if (!$errors) {
        $file      = $_FILES['file'];
        $origName  = $file['name'];
        $ext       = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowed   = ['pdf','doc','docx'];

        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'File must be PDF or Word document.';
        } else {
            $uploadDir = $PROJECT_ROOT . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newName  = 'res_' . uniqid('', true) . '.' . $ext;
            $destPath = $uploadDir . $newName;

            if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                $errors[] = 'Failed to move uploaded file.';
            } else {
                $relPath = 'uploads/' . $newName;

                $stmt = $pdo->prepare("
                    INSERT INTO research
                      (title, authors, program, year, abstract, file_path, user_id, status, created_at)
                    VALUES (?,?,?,?,?,?,?,?,NOW())
                ");
                $stmt->execute([
                    $title,
                    $authors,
                    $program,
                    $year,
                    $abstract,
                    $relPath,
                    $u['id'],
                    'pending',
                ]);

                $success = 'Research uploaded successfully and is now pending approval.';
            }
        }
    }
}
?>

<div class="container my-4" style="max-width: 700px;">
  <div class="card shadow-sm">
    <div class="card-body">
      <h4 class="fw-bold mb-3">Upload Research</h4>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
      <?php endif; ?>

      <?php if ($errors): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $er): ?>
              <li><?= e($er) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" class="row g-3">

        <div class="col-12">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control"
                 value="<?= e($_POST['title'] ?? '') ?>" required>
        </div>

        <div class="col-12">
          <label class="form-label">Authors</label>
          <input type="text" name="authors" class="form-control"
                 value="<?= e($_POST['authors'] ?? '') ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Program</label>
          <input type="text" name="program" class="form-control"
                 value="<?= e($_POST['program'] ?? '') ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Year</label>
          <input type="text" name="year" class="form-control"
                 value="<?= e($_POST['year'] ?? '') ?>" required>
        </div>

        <div class="col-12">
          <label class="form-label">Abstract</label>
          <textarea name="abstract" rows="4" class="form-control" required><?= e($_POST['abstract'] ?? '') ?></textarea>
        </div>

        <div class="col-12">
          <label class="form-label">Research File (PDF/DOC/DOCX)</label>
          <input type="file" name="file" class="form-control" required>
        </div>

        <div class="col-12 text-end">
          <button class="btn btn-primary">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include $PROJECT_ROOT . '/includes/footer.php'; ?>
