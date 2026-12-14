<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Sambungan database gagal.");
}

$conn->set_charset("utf8mb4");

// Fungsi keselamatan
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Pilihan sumber data
$view = $_GET['view'] ?? 'form';

$allowed_views = ['form', 'session', 'cookies', 'mysql'];

if (!in_array($view, $allowed_views, true)) {
    $view = 'form';
}

// Mesej
$mesej = $_SESSION['mesej'] ?? '';
$ralat = $_SESSION['ralat'] ?? [];
$field_errors = $_SESSION['field_errors'] ?? [];

unset(
    $_SESSION['mesej'],
    $_SESSION['ralat'],
    $_SESSION['field_errors']
);

// Data Session
$data_session = $_SESSION['permohonan'] ?? [];

// Data Cookies
$data_cookie = [];

if (isset($_COOKIE['permohonan_cookie'])) {
    $decoded = json_decode(
        $_COOKIE['permohonan_cookie'],
        true
    );

    if (is_array($decoded)) {
        $data_cookie = $decoded;
    }
}

// Data MySQL
$data_mysql = [];

$stmt = $conn->prepare(
    "SELECT * FROM permohonan_biasiswa WHERE id = 1 LIMIT 1"
);

if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result) {
        $data_mysql = $result->fetch_assoc() ?: [];
    }

    $stmt->close();
}

// Pilih data untuk dipaparkan dalam borang
$borang_data = [];

switch ($view) {
    case 'session':
        $borang_data = $data_session;
        break;

    case 'cookies':
        $borang_data = $data_cookie;
        break;

    case 'mysql':
        $borang_data = $data_mysql;
        break;

    default:
        $borang_data = !empty($data_session)
            ? $data_session
            : [];
        break;
}

// Paparkan borang
require 'borang.view.php';

$conn->close();
?>