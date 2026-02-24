<?php
// public/login.php

$isLocal = strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
        || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false;

if ($isLocal) {
    require_once __DIR__ . '/../includes/auth.php';
} else {
    require_once __DIR__ . '/includes/auth.php';
}

include $PROJECT_ROOT . '/includes/header.php';
include $PROJECT_ROOT . '/includes/navbar.php';

if (current_user()) {
    header("Location: index.php");
    exit;
}
?>




<div class="container my-5" style="max-width:450px;">
  <div class="card p-4 shadow">
    <h3 class="fw-bold mb-3 text-center">Login</h3>

    <div id="errorBox"></div>

    <form id="loginForm">

      <input type="email" id="emailInput" class="form-control mb-3" placeholder="Email" required>

      <div class="input-group mb-3">
        <input type="password" id="passwordInput" class="form-control" placeholder="Password" required>
        <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
          <i class="bi bi-eye-slash" id="eyeIcon"></i>
        </span>
      </div>

      <a href="#" id="forgotPassword" class="text-danger small mb-2 d-block text-end">
        Forgot Password?
      </a>

      <button type="submit" class="btn w-100 mb-3"
              style="background-color:#b00020; color:#fff; border-radius:8px;">
        Login
      </button>

      <a href="register.php" class="btn w-100"
         style="background-color:#ffffff; color:#b00020; border:1px solid #b00020; border-radius:8px;">
        Create an account
      </a>

    </form>
  </div>
</div>

<script>
// Show/Hide password
document.getElementById("togglePassword").onclick = () => {
    const p   = document.getElementById("passwordInput");
    const eye = document.getElementById("eyeIcon");
    p.type = (p.type === "password") ? "text" : "password";
    eye.classList.toggle("bi-eye");
    eye.classList.toggle("bi-eye-slash");
};
</script>

<!-- Firebase via CDN (compat) -->
<script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-auth-compat.js"></script>

<script>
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

const loginForm     = document.getElementById("loginForm");
const emailField    = document.getElementById("emailInput");
const passwordField = document.getElementById("passwordInput");
const forgotBtn     = document.getElementById("forgotPassword");
const errorBox      = document.getElementById("errorBox");

// LOGIN
loginForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const email = emailField.value.trim();
  const pass  = passwordField.value;

  errorBox.innerHTML = "";

  try {
    // 1) Firebase login
    await auth.signInWithEmailAndPassword(email, pass);

    // 2) Bridge to PHP
    const res  = await fetch("../includes/auth.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "firebase_email=" + encodeURIComponent(email)
    });

    const text = (await res.text()).trim();

    if (text !== "OK") {
      errorBox.innerHTML =
        `<div class="alert alert-danger">
           Your email is not registered in the system. Please create an account first.
         </div>`;
      await auth.signOut();
      return;
    }

    // 3) Success → go home
    window.location = "index.php";

  } catch (err) {
    errorBox.innerHTML =
      `<div class="alert alert-danger">${err.message}</div>`;
  }
});

// FORGOT PASSWORD
forgotBtn.addEventListener("click", async (e) => {
  e.preventDefault();
  const email = emailField.value.trim();
  if (!email) {
    alert("Please enter your email first.");
    return;
  }

  try {
    await auth.sendPasswordResetEmail(email);
    alert("A password reset link has been sent to your email. Please check your inbox or spam folder.");
  } catch (err) {
    alert(err.message);
  }
});
</script>
