<?php
// public/users.php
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


// Only admin allowed
if (($u['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$msg = '';
$err = '';

// Handle role update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid  = (int)($_POST['id'] ?? 0);
    $role = $_POST['role'] ?? '';

    if ($uid > 0 && in_array($role, ['student','faculty','admin'], true)) {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $uid]);
        $msg = 'Role updated successfully.';
    } else {
        $err = 'Invalid input.';
    }
}

// Get all users (simple, no created_at needed to avoid column issues)
$stmt = $pdo->query("
    SELECT id, name, email, role
    FROM users
    ORDER BY id DESC
");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-4">
  <h4 class="fw-bold mb-3">Users Management</h4>

  <?php if ($msg): ?>
    <div class="alert alert-success py-2"><?= e($msg) ?></div>
  <?php endif; ?>

  <?php if ($err): ?>
    <div class="alert alert-danger py-2"><?= e($err) ?></div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <?php if (!$users): ?>
        <div class="text-muted">No users found.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead>
              <tr>
                <th style="width:60px;">ID</th>
                <th>Name</th>
                <th>Email</th>
                <th style="width:200px;">Role</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $usr): ?>
              <tr>
                <td><?= (int)$usr['id'] ?></td>
                <td><?= e($usr['name'] ?? '') ?></td>
                <td><?= e($usr['email'] ?? '') ?></td>
                <td>
                  <form method="post" class="d-flex gap-2">
                    <input type="hidden" name="id" value="<?= (int)$usr['id'] ?>">
                    <select name="role" class="form-select form-select-sm">
                      <option value="student" <?= $usr['role']==='student'?'selected':''; ?>>Student</option>
                      <option value="faculty" <?= $usr['role']==='faculty'?'selected':''; ?>>Faculty</option>
                      <option value="admin"   <?= $usr['role']==='admin'  ?'selected':''; ?>>Admin</option>
                    </select>
                    <button class="btn btn-sm btn-primary">Save</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include $PROJECT_ROOT . '/includes/footer.php'; ?>
