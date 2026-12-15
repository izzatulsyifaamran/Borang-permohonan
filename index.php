<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "borang_pulang");

if ($conn->connect_error) {
    die("Sambungan database gagal.");
}

$conn->set_charset("utf8mb4");

// Fungsi keselamatan
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Pilih sumber data
$view = $_GET['view'] ?? 'session';

$allowed_views = ['session', 'cookies', 'mysql'];

if (!in_array($view, $allowed_views, true)) {
    $view = 'session';
}

// Mesej ralat daripada proses.php
$ralat = $_SESSION['ralat'] ?? [];
unset($_SESSION['ralat']);

// Mesej berjaya
$mesej = $_SESSION['mesej'] ?? '';
unset($_SESSION['mesej']);

// Data Session
$data_session = $_SESSION['permohonan'] ?? [];

// Data Cookies
$data_cookie = [];

if (isset($_COOKIE['permohonan_cookie'])) {

    $data_cookie = json_decode(
        $_COOKIE['permohonan_cookie'],
        true
    );

    if (!is_array($data_cookie)) {
        $data_cookie = [];
    }
}

// Data MySQL
$data_mysql = [];

$sql = "SELECT * FROM permohonan_pulang WHERE id = 1";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $data_mysql = $result->fetch_assoc();
}

// Pilih data untuk dipaparkan dalam borang
$borang_data = [];

if ($view === 'session') {
    $borang_data = $data_session;
}

elseif ($view === 'cookies') {
    $borang_data = $data_cookie;
}

elseif ($view === 'mysql') {
    $borang_data = $data_mysql;
}

// Kekalkan input jika terdapat ralat
if (!empty($_SESSION['input_lama'])) {

    $borang_data = $_SESSION['input_lama'];

    unset($_SESSION['input_lama']);
}

// Tutup sambungan
$conn->close();

// Paparkan interface
require 'borang.view.php';