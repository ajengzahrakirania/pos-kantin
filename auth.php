<?php
// includes/auth.php - session guard
if (session_status() === PHP_SESSION_NONE) session_start();

function wajib_login() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: /pos-kantin/login.php?pesan=belum_login");
        exit;
    }
}

function wajib_role($role) {
    wajib_login();
    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        die("403 - Akses ditolak. Halaman ini khusus " . htmlspecialchars($role) . ".");
    }
}
