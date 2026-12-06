<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape output (prevents XSS)
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: signin.php");
        exit();
    }
}

// $roles = array of allowed role names, e.g. ['Restaurant Owner','Rider']
function requireRole(array $roles) {
    requireLogin();
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        header("Location: home.php");
        exit();
    }
}

function isRole($role) { return ($_SESSION['role'] ?? '') === $role; }
