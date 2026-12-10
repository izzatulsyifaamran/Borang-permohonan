<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "Borang Permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Fungsi keselamatan
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Pastikan borang dihantar menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$no_kp = trim($_POST['no_kp'] ?? '');
$no_pendaftaran = trim($_POST['no_pendaftaran'] ?? '');
$jantina = trim($_POST['jantina'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$jenis_biasiswa = trim($_POST['jenis_biasiswa'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');
$program = trim($_POST['program'] ?? '');
$semester = trim($_POST['semester'] ?? '');
$cgpa = trim($_POST['cgpa'] ?? '');

// Simpan input semasa ke dalam session supaya tidak hilang jika berlaku ralat
$_SESSION['permohonan'] = [
    'nama' => $nama,
    'no_kp' => $no_kp,
    'no_pendaftaran' => $no_pendaftaran,
    'jantina' => $jantina,
    'telefon' => $telefon,
    'jenis_biasiswa' => $jenis_biasiswa,
    'sebab' => $sebab,
    'program' => $program,
    'semester' => $semester,
    'cgpa' => $cgpa
];

// Senarai ralat
$errors = [];

// Semak ruangan kosong
if (
    $nama === '' ||
    $no_kp === '' ||
    $no_pendaftaran === '' ||
    $jantina === '' ||
    $telefon === '' ||
    $jenis_biasiswa === '' ||
    $sebab === '' ||
    $program === '' ||
    $semester === '' ||
    $cgpa === ''
) {
    $errors[] = "Sila lengkapkan semua ruangan borang.";
}

// Semak jantina
if (!in_array($jantina, ['Lelaki', 'Perempuan'], true)) {
    $errors[] = "Sila pilih jantina yang sah.";
}

// Semak semester
if (
    !filter_var($semester, FILTER_VALIDATE_INT) ||
    (int)$semester < 1 ||
    (int)$semester > 6
) {
    $errors[] = "Semester mestilah antara 1 hingga 6.";
}

// Semak CGPA
if (!is_numeric($cgpa) || (float)$cgpa < 0 || (float)$cgpa > 4) {
    $errors[] = "CGPA mestilah antara 0.00 hingga 4.00.";
}

// Semak jenis biasiswa
$senarai_biasiswa = [
    'Biasiswa Kecemerlangan Akademik',
    'Biasiswa Bantuan Kewangan',
    'Biasiswa B40',
    'Biasiswa Yayasan',
    'Lain-lain'
];
if (!in_array($jenis_biasiswa, $senarai_biasiswa, true)) {
    $errors[] = "Sila pilih jenis biasiswa yang sah.";
}

// Semak program
$senarai_program = [
    'Diploma Teknologi Maklumat',
    'Diploma Teknologi Digital',
    'Diploma Kejuruteraan',
    'Diploma Perakaunan',
    'Lain-lain'
];
if (!in_array($program, $senarai_program, true)) {
    $errors[] = "Sila pilih program pengajian yang sah.";
}

// Jika terdapat ralat
if (!empty($errors)) {
    $conn->close();
    ?>
    <!DOCTYPE html>
    <html lang="ms">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ralat Permohonan</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background: #fff0f5;
                font-family: Arial, sans-serif;
            }
            .result-card {
                max-width: 650px;
                margin: 80px auto;
                padding: 30px;
                background: white;
                border-radius: 15px;
                box-shadow: 0 4px 15px rgba(214, 51, 132, 0.12);
            }
            h2 {
                color: #d63384;
                font-weight: bold;
            }
            .btn-pink {
                background: #d63384;
                color: white;
            }
            .btn-pink:hover {
                background: #b82b70;
                color: white;
            }
        </style>
    </head>
    <body>
    <div class="container">
        <div class="result-card">
            <h2>Permohonan Tidak Berjaya</h2>
            <p>Sila semak maklumat berikut:</p>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a href="index.php" class="btn btn-pink">
                Kembali ke Borang
            </a>
        </div>
    </div>
    </body>
    </html>
    <?php
    exit();
}

// Tukar jenis data
$semester = (int)$semester;
$cgpa = (float)$cgpa;

// SQL untuk menyimpan data
$sql = "INSERT INTO permohonan_biasiswa
(
    nama,
    no_kp,
    no_pendaftaran,
    jantina,
    telefon,
    jenis_biasiswa,
    sebab,
    program,
    semester,
    cgpa
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Sediakan prepared statement
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Ralat SQL: " . e($conn->error));
}

// Masukkan data menggunakan bind_param
$stmt->bind_param(
    "ssssssssid",
    $nama,
    $no_kp,
    $no_pendaftaran,
    $jantina,
    $telefon,
    $jenis_biasiswa,
    $sebab,
    $program,
    $semester,
    $cgpa
);

// Jalankan arahan SQL
if ($stmt->execute()) {
    // SIMPAN DATA DALAM SESSION
    $_SESSION['permohonan'] = [
        'nama' => $nama,
        'no_kp' => $no_kp,
        'no_pendaftaran' => $no_pendaftaran,
        'jantina' => $jantina,
        'telefon' => $telefon,
        'jenis_biasiswa' => $jenis_biasiswa,
        'sebab' => $sebab,
        'program' => $program,
        'semester' => $semester,
        'cgpa' => $cgpa
    ];

    // SIMPAN DATA DALAM COOKIES
    $cookie_data = [
        'nama' => $nama,
        'no_pendaftaran' => $no_pendaftaran,
        'jenis_biasiswa' => $jenis_biasiswa
    ];
    setcookie(
        "permohonan_cookie",
        json_encode($cookie_data),
        [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );

    // Mesej berjaya
    $_SESSION['mesej'] = "Permohonan biasiswa berjaya dihantar dan disimpan!";
    $stmt->close();
    $conn->close();

    // Kembali ke halaman utama
    header("Location: index.php");
    exit();
} else {
    $ralat = $stmt->error;
    $stmt->close();
    $conn->close();
    ?>
    <!DOCTYPE html>
    <html lang="ms">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ralat Database</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background: #fff0f5;
                font-family: Arial, sans-serif;
            }
            .result-card {
                max-width: 650px;
                margin: 80px auto;
                padding: 30px;
                background: white;
                border-radius: 15px;
                box-shadow: 0 4px 15px rgba(214, 51, 132, 0.12);
            }
            h2 {
                color: #d63384;
            }
        </style>
    </head>
    <body>
    <div class="container">
        <div class="result-card">
            <h2>Permohonan Tidak Berjaya</h2>
            <div class="alert alert-danger mt-3">
                Ralat semasa menyimpan data:
                <?= e($ralat) ?>
            </div>
            <a href="index.php" class="btn btn-secondary">
                Kembali ke Borang
            </a>
        </div>
    </div>
    </body>
    </html>
    <?php
}
?>