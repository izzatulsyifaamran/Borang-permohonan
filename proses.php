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

// Pastikan permintaan menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Ambil data borang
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

// Simpan data dalam session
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

// Validasi
$errors = [];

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

if (!in_array($jantina, ['Lelaki', 'Perempuan'], true)) {
    $errors[] = "Sila pilih jantina yang sah.";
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
    $_SESSION['ralat'] = $errors;

    $conn->close();

    header("Location: index.php");
    exit();
}

// Tukar jenis data
$semester = (int)$semester;
$cgpa = (float)$cgpa;

// INSERT pertama, UPDATE selepas itu
// ID tetap 1 memastikan rekod sama dikemas kini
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
VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)

ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    no_kp = VALUES(no_kp),
    no_pendaftaran = VALUES(no_pendaftaran),
    jantina = VALUES(jantina),
    telefon = VALUES(telefon),
    jenis_biasiswa = VALUES(jenis_biasiswa),
    sebab = VALUES(sebab),
    program = VALUES(program),
    semester = VALUES(semester),
    cgpa = VALUES(cgpa)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $_SESSION['ralat'] = [
        "Ralat menyediakan arahan SQL."
    ];

    $conn->close();

    header("Location: index.php");
    exit();
}

// Bind parameter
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

// Jalankan SQL
if ($stmt->execute()) {

    // Simpan cookies
    $cookie_data = [
        'nama' => $nama,
        'no_pendaftaran' => $no_pendaftaran,
        'jenis_biasiswa' => $jenis_biasiswa
    ];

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

    $_SESSION['mesej'] =
        "Maklumat permohonan berjaya disimpan.";

} else {

    $_SESSION['ralat'] = [
        "Ralat semasa menyimpan data dalam database."
    ];
}

// Tutup sambungan
$stmt->close();
$conn->close();

// Kembali ke borang
header("Location: index.php");
exit();
?>
