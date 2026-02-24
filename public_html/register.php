<?php
// public/register.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

/*
 * 1) Load auth.php (para may $pdo, $PROJECT_ROOT, helpers, session, etc.)
 *    – Gagana sa LOCAL (XAMPP) at sa LIVE (Hostinger)
 */
$isLocal = strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
        || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false;

if ($isLocal) {
    // LOCAL: /trimex_archive/public/register.php → /trimex_archive/includes/auth.php
    require_once __DIR__ . '/../includes/auth.php';
} else {
    // LIVE: /public_html/register.php → /public_html/includes/auth.php
    require_once __DIR__ . '/includes/auth.php';
}

/*
 * 2) AJAX endpoint – tawag ng JavaScript pagkatapos gumawa ng Firebase account.
 *    HINDI nagre-return ng HTML, string lang (OK / error).
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'ajax_register') {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = trim($_POST['role']  ?? '');

    if ($name === '' || $email === '' || $role === '') {
        http_response_code(400);
        echo "MISSING_FIELDS";
        exit;
    }

    try {
        // Check kung existing na sa DB
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo "EMAIL_EXISTS";
            exit;
        }

        // Alamin kung anong password column meron sa `users` table
        $cols = $pdo->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);

        $hasPass     = in_array('password', $cols, true);
        $hasPassHash = in_array('password_hash', $cols, true);

        if ($hasPass) {
            // may `password` column
            $sql    = "INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)";
            $params = [$name, $email, 'FIREBASE_USER', $role];
        } elseif ($hasPassHash) {
            // may `password_hash` column
            $sql    = "INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?,?)";
            $params = [$name, $email, 'FIREBASE_USER', $role];
        } else {
            // walang password column – Firebase only
            $sql    = "INSERT INTO users (name, email, role) VALUES (?,?,?)";
            $params = [$name, $email, $role];
        }

        $ins = $pdo->prepare($sql);
        $ins->execute($params);

        echo "OK";
    } catch (PDOException $e) {
        http_response_code(500);
        echo "DB_ERROR: " . $e->getMessage();
    }
    exit;
}

/*
 * 3) Normal page load (GET) – UI part
 */

if (current_user()) {
    header("Location: index.php");
    exit;
}

include $PROJECT_ROOT . '/includes/header.php';
include $PROJECT_ROOT . '/includes/navbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register – Trimex Research Archive</title>
</head>
<body>
<div class="container my-5" style="max-width: 500px;">
  <div class="card p-4 shadow">
    <h3 class="fw-bold mb-4 text-center">Create an Account</h3>

    <div id="msgBox"></div>

   <form id="regForm">

  <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" id="nameInput" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" id="emailInput" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <div class="input-group">
      <input type="password" id="passwordInput" class="form-control" required>
      <button class="btn btn-outline-secondary" type="button" id="togglePassword">
        <i id="eyeIcon" class="bi bi-eye-slash"></i>
      </button>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">Role</label>
    <select id="roleInput" class="form-select" required>
      <option value="" hidden>Select role</option>
      <option value="student">Student</option>
      <option value="faculty">Faculty</option>
    </select>
  </div>

  <button type="submit" class="btn w-100 mb-3"
          style="background-color:#b00020; color:#fff; border-radius:8px;">
    Register
  </button>

  <a href="login.php" class="btn w-100"
     style="background-color:#ffffff; color:#b00020; border:1px solid #b00020; border-radius:8px;">
    Already have an account? Login
  </a>

</form>

  </div>
</div>

<script>
// show / hide password
document.getElementById("togglePassword").onclick = () => {
    const p   = document.getElementById("passwordInput");
    const eye = document.getElementById("eyeIcon");
    p.type = (p.type === "password") ? "text" : "password";
    eye.classList.toggle("bi-eye");
    eye.classList.toggle("bi-eye-slash");
};
</script>

<!-- Firebase (compat) -->
<script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-auth-compat.js"></script>

<script>
// Firebase config mo
const firebaseConfig = {
  apiKey: "AIzaSyCtoYNpTVD6-fyyh_PvPzHOv0Q8TGjXyu8",
  authDomain: "trimex-archive.firebaseapp.com",
  projectId: "trimex-archive",
  storageBucket: "trimex-archive.firebasestorage.app",
  messagingSenderId: "616488088388",
  appId: "1:616488088388:web:ff4773cf2520e5d8769d11",
  measurementId: "G-5L2WR7XHD4"
};

firebase.initializeApp(firebaseConfig);
const auth = firebase.auth();

const form       = document.getElementById("regForm");
const msgBox     = document.getElementById("msgBox");
const nameField  = document.getElementById("nameInput");
const emailField = document.getElementById("emailInput");
const passField  = document.getElementById("passwordInput");
const roleField  = document.getElementById("roleInput");

form.addEventListener("submit", async (e) => {
    e.preventDefault();
    msgBox.innerHTML = "";

    const name  = nameField.value.trim();
    const email = emailField.value.trim();
    const pass  = passField.value;
    const role  = roleField.value;

    if (!name || !email || !pass || !role) {
        msgBox.innerHTML =
          `<div class="alert alert-danger">Please fill out all fields.</div>`;
        return;
    }

    try {
        // 1) Create Firebase user
        const cred = await auth.createUserWithEmailAndPassword(email, pass);

        // 2) Save to MySQL via AJAX (same file, mode = ajax_register)
        const formData = new URLSearchParams();
        formData.append("mode", "ajax_register");
        formData.append("name",  name);
        formData.append("email", email);
        formData.append("role",  role);

        const res = await fetch("register.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
            },
            body: formData.toString()
        });

        const text = await res.text();

        if (!res.ok) {
            if (text === "EMAIL_EXISTS") {
                throw new Error("Email already exists in the system.");
            } else if (text === "MISSING_FIELDS") {
                throw new Error("Please complete all fields.");
            } else if (text.startsWith("DB_ERROR")) {
                throw new Error("Database error while saving user.");
            } else {
                throw new Error("Registration failed. (" + text + ")");
            }
        }

        if (text === "OK") {
            msgBox.innerHTML =
              `<div class="alert alert-success text-center">
                  Account created successfully! Redirecting to login...
               </div>`;

            setTimeout(() => {
              window.location = "login.php";
            }, 1500);
        } else {
            throw new Error("Unexpected response: " + text);
        }

    } catch (err) {
        msgBox.innerHTML =
          `<div class="alert alert-danger">${err.message}</div>`;
    }
});
</script>
</body>
</html>
