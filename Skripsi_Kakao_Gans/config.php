<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'diagnosa_kakao_gans');

// Koneksi Database
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }
    
    return $conn;
}

// Start session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk cek login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk cek role admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Fungsi untuk cek role petani
function isPetani() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'petani';
}

// Fungsi untuk redirect jika tidak login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
}

// Fungsi untuk redirect jika bukan admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: index.php');
        exit();
    }
}

// Fungsi untuk redirect jika bukan petani
function requirePetani() {
    requireLogin();
    if (!isPetani()) {
        header('Location: index.php');
        exit();
    }
}

// Path Python
define('PYTHON_PATH', 'python');// Sesuaikan dengan path Python di sistem Anda
define('MODEL_SCRIPT', __DIR__ . '/model/predict.py');

// Base URL
define('BASE_URL', 'http://localhost/skripsi_kakao_gans/');
?>