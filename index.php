<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Fungsi keselamatan
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Pilih halaman
$view = $_GET['view'] ?? 'form';

$allowed_views = ['form', 'session', 'cookies', 'mysql'];

if (!in_array($view, $allowed_views, true)) {
    $view = 'form';
}

// Mesej session
$mesej = $_SESSION['mesej'] ?? '';
$ralat = $_SESSION['ralat'] ?? [];

unset($_SESSION['mesej'], $_SESSION['ralat']);

// Data session
$data_session = $_SESSION['permohonan'] ?? [];

// Data cookies
$data_cookie = [];

if (isset($_COOKIE['permohonan_cookie'])) {
    $data_cookie = json_decode(
        $_COOKIE['permohonan_cookie'],
        true
    );
}

if (!is_array($data_cookie)) {
    $data_cookie = [];
}

// Data untuk kekalkan isi borang
// Utamakan Session, jika tiada guna Cookies
$borang_data = !empty($data_session)
    ? $data_session
    : $data_cookie;

// Data MySQL
$senarai_permohonan = [];

if ($view === 'mysql') {

    $sql = "SELECT * FROM permohonan_biasiswa ORDER BY id DESC";

    $result = $conn->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $senarai_permohonan[] = $row;
        }
    }
}

// Paparkan interface
require 'borang.view.php';

$conn->close();
?>