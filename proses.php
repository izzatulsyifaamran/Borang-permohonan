<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    $_SESSION['ralat'] = ["Sambungan database gagal."];
    header("Location: index.php");
    exit();
}

$conn->set_charset("utf8mb4");

// Pastikan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Ambil data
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

// Data borang
$data = [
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

// Simpan session
$_SESSION['permohonan'] = $data;

// Validasi PHP
$errors = [];

foreach ($data as $value) {
    if ($value === '') {
        $errors[] = "Sila lengkapkan semua ruangan.";
        break;
    }
}

if (!in_array($jantina, ['Lelaki', 'Perempuan'], true)) {
    $errors[] = "Jantina tidak sah.";
}

$senarai_biasiswa = [
    'Biasiswa Kecemerlangan Akademik',
    'Biasiswa Bantuan Kewangan',
    'Biasiswa B40',
    'Biasiswa Yayasan',
    'Lain-lain'
];

if (!in_array($jenis_biasiswa, $senarai_biasiswa, true)) {
    $errors[] = "Jenis biasiswa tidak sah.";
}

$senarai_program = [
    'Diploma Teknologi Maklumat',
    'Diploma Teknologi Digital',
    'Diploma Kejuruteraan',
    'Diploma Perakaunan',
    'Lain-lain'
];

if (!in_array($program, $senarai_program, true)) {
    $errors[] = "Program pengajian tidak sah.";
}

if (
    filter_var($semester, FILTER_VALIDATE_INT) === false ||
    (int)$semester < 1 ||
    (int)$semester > 6
) {
    $errors[] = "Semester mestilah antara 1 hingga 6.";
}

if (
    !is_numeric($cgpa) ||
    (float)$cgpa < 0 ||
    (float)$cgpa > 4
) {
    $errors[] = "CGPA mestilah antara 0.00 hingga 4.00.";
}

// Jika terdapat ralat
if (!empty($errors)) {

    $_SESSION['ralat'] = $errors;

    $_SESSION['field_errors'] = [];

    foreach ($data as $field => $value) {
        if ($value === '') {
            $_SESSION['field_errors'][$field] =
                "Ruangan ini wajib diisi.";
        }
    }

    $conn->close();

    header("Location: index.php");
    exit();
}

$semester = (int)$semester;
$cgpa = (float)$cgpa;

// Mulakan transaksi
$conn->begin_transaction();

try {

    // Semak rekod ID 1
    $semak = $conn->query(
        "SELECT id FROM permohonan_biasiswa
         WHERE id = 1"
    );

    if (!$semak) {
        throw new Exception("Gagal menyemak rekod.");
    }

    if ($semak->num_rows > 0) {

        // UPDATE rekod sedia ada
        $sql = "UPDATE permohonan_biasiswa SET
            nama = ?,
            no_kp = ?,
            no_pendaftaran = ?,
            jantina = ?,
            telefon = ?,
            jenis_biasiswa = ?,
            sebab = ?,
            program = ?,
            semester = ?,
            cgpa = ?
            WHERE id = 1";

    } else {

        // INSERT rekod pertama
        $sql = "INSERT INTO permohonan_biasiswa
        (
            id,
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
        VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    }

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception("Gagal menyediakan SQL.");
    }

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

    if (!$stmt->execute()) {
        throw new Exception("Gagal menyimpan rekod.");
    }

    $stmt->close();

    // Simpan perubahan
    $conn->commit();

    // Simpan cookies selama 5 minit
    // Simpan semua medan supaya boleh diisi semula
    $cookie_data = $data;

    setcookie(
        "permohonan_cookie",
        json_encode($cookie_data),
        [
            'expires' => time() + 300,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );

    $_SESSION['mesej'] = "Maklumat berjaya disimpan.";

} catch (Exception $e) {

    $conn->rollback();

    $_SESSION['ralat'] = [
        "Ralat semasa menyimpan maklumat."
    ];
}

$conn->close();

header("Location: index.php");
exit();
?>