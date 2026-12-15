<?php
session_start();

// Pastikan data dihantar melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");
    exit();
}

// Ambil data borang
$nama = trim($_POST['nama'] ?? '');
$no_kp = trim($_POST['no_kp'] ?? '');
$no_pendaftaran = trim($_POST['no_pendaftaran'] ?? '');
$email = trim($_POST['email'] ?? '');
$tarikh_pulang = trim($_POST['tarikh_pulang'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');

// Simpan input
$data = [
    'nama' => $nama,
    'no_kp' => $no_kp,
    'no_pendaftaran' => $no_pendaftaran,
    'email' => $email,
    'tarikh_pulang' => $tarikh_pulang,
    'sebab' => $sebab
];

// Senarai ralat
$errors = [];

// Semak nama
if ($nama === '') {

    $errors['nama'] = "Sila isi nama penuh.";

}

// Semak kad pengenalan
if ($no_kp === '') {

    $errors['no_kp'] =
        "Sila isi nombor kad pengenalan.";

} elseif (!ctype_digit($no_kp)) {

    $errors['no_kp'] =
        "Nombor kad pengenalan mestilah angka sahaja.";

} elseif (strlen($no_kp) !== 12) {

    $errors['no_kp'] =
        "Nombor kad pengenalan mestilah 12 digit.";

}

// Semak nombor pendaftaran
if ($no_pendaftaran === '') {

    $errors['no_pendaftaran'] =
        "Sila isi nombor pendaftaran pelajar.";

}

// Semak email
if ($email === '') {

    $errors['email'] =
        "Sila isi e-mel.";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors['email'] =
        "E-mel anda tidak lengkap atau tidak sah.";

}

// Semak tarikh pulang
if ($tarikh_pulang === '') {

    $errors['tarikh_pulang'] =
        "Sila pilih tarikh pulang.";

} else {

    $tarikh = DateTime::createFromFormat(
        '!Y-m-d',
        $tarikh_pulang
    );

    if (
        !$tarikh ||
        $tarikh->format('Y-m-d') !== $tarikh_pulang
    ) {

        $errors['tarikh_pulang'] =
            "Sila masukkan tarikh pulang yang sah.";

    }
}

// Semak sebab pulang
if ($sebab === '') {

    $errors['sebab'] =
        "Sila isi sebab pulang.";

}

// Jika terdapat ralat
if (!empty($errors)) {

    $_SESSION['ralat'] = $errors;

    $_SESSION['input_lama'] = $data;

    header("Location: index.php");
    exit();
}

// Sambungan database
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "borang_pulang"
);

if ($conn->connect_error) {

    $_SESSION['ralat'] = [
        'nama' => "Sambungan database gagal."
    ];

    $_SESSION['input_lama'] = $data;

    header("Location: index.php");
    exit();
}

$conn->set_charset("utf8mb4");

// INSERT kali pertama
// UPDATE jika rekod ID 1 sudah wujud
$sql = "INSERT INTO permohonan_pulang
(
    id,
    nama,
    no_kp,
    no_pendaftaran,
    email,
    tarikh_pulang,
    sebab
)
VALUES
(
    1, ?, ?, ?, ?, ?, ?
)
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    no_kp = VALUES(no_kp),
    no_pendaftaran = VALUES(no_pendaftaran),
    email = VALUES(email),
    tarikh_pulang = VALUES(tarikh_pulang),
    sebab = VALUES(sebab)";

// Prepared statement
$stmt = $conn->prepare($sql);

if (!$stmt) {

    $_SESSION['ralat'] = [
        'nama' => "Ralat menyediakan SQL."
    ];

    $_SESSION['input_lama'] = $data;

    $conn->close();

    header("Location: index.php");
    exit();
}

// Bind parameter
$stmt->bind_param(
    "ssssss",
    $nama,
    $no_kp,
    $no_pendaftaran,
    $email,
    $tarikh_pulang,
    $sebab
);

// Simpan dalam MySQL
if ($stmt->execute()) {

    // SIMPAN SESSION
    $_SESSION['permohonan'] = $data;

    // SIMPAN COOKIES SELAMA 5 MINIT
    setcookie(
        "permohonan_cookie",
        json_encode($data),
        [
            'expires' => time() + 300,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );

    // Mesej berjaya
    $_SESSION['mesej'] =
        "Permohonan berjaya disimpan!";

} else {

    $_SESSION['ralat'] = [
        'nama' => "Data gagal disimpan."
    ];

    $_SESSION['input_lama'] = $data;

}

// Tutup sambungan
$stmt->close();
$conn->close();

// Kembali ke borang
header("Location: index.php");
exit();