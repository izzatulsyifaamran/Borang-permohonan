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

// Pilih halaman
$view = $_GET['view'] ?? 'form';
$allowed_views = ['form', 'session', 'cookies', 'mysql'];
if (!in_array($view, $allowed_views, true)) {
    $view = 'form';
}

// Mesej session
$mesej = $_SESSION['mesej'] ?? '';
unset($_SESSION['mesej']);

// Data session
$data_session = $_SESSION['permohonan'] ?? [];

// Data cookies
$data_cookie = [];
if (isset($_COOKIE['permohonan_cookie'])) {
    $data_cookie = json_decode($_COOKIE['permohonan_cookie'], true);
}
if (!is_array($data_cookie)) {
    $data_cookie = [];
}

// Data untuk kekalkan isi borang (Utamakan Session, jika tiada guna Cookies)
$borang_data = !empty($data_session) ? $data_session : $data_cookie;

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
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Biasiswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff0f5;
            font-family: Arial, sans-serif;
        }
        .navbar {
            background: #33bbd6;
        }
        .navbar-brand,
        .nav-link {
            color: white !important;
            font-weight: bold;
        }
        .nav-link:hover {
            color: #ffe0ef !important;
        }
        .main-container {
            max-width: 1000px;
            margin: 35px auto;
        }
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(214, 51, 132, 0.12);
        }
        h2, h3 {
            color: #339ad6;
            font-weight: bold;
        }
        .form-label {
            font-weight: bold;
            color: #555;
        }
        .form-control,
        .form-select {
            border-radius: 8px;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #33b8d6;
            box-shadow: 0 0 0 0.2rem rgba(214, 51, 132, 0.15);
        }
        .btn-pink {
            background: #333bd6;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: bold;
        }
        .btn-pink:hover {
            background: #2b87b8;
            color: white;
        }
        .section-title {
            border-bottom: 2px solid #c2e4f5;
            padding-bottom: 10px;
            margin: 25px 0 20px;
            color: #3371d6;
            font-weight: bold;
        }
        .table thead th {
            background: #d7edf8;
            color: #8a2455;
            white-space: nowrap;
        }
        .info-box {
            background: #fff0f6;
            border-left: 5px solid #338fd6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        footer {
            text-align: center;
            color: #4d94a6;
            padding: 20px;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<!-- NAVIGATION BAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            BORANG PERMOHONAN BIASISWA
        </a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Borang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?view=session">Session</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?view=cookies">Cookies</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?view=mysql">MySQL</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-container">
    <!-- MESEJ BERJAYA -->
    <?php if (!empty($mesej)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= e($mesej) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- HALAMAN BORANG -->
    <?php if ($view === 'form'): ?>
        <div class="content-card">
            <div class="text-center mb-4">
                <h2>Borang Permohonan Biasiswa</h2>
                <p class="text-muted">
                    Sila lengkapkan maklumat di bawah untuk membuat permohonan biasiswa.
                </p>
            </div>

            <form action="proses.php" method="POST" id="borangBiasiswa">
                <!-- A. MAKLUMAT PERMOHONAN -->
                <h5 class="section-title">
                    A. Maklumat Permohonan
                </h5>

                <div class="mb-3">
                    <label class="form-label">Nama Penuh</label>
                    <input type="text" name="nama"
                           class="form-control"
                           placeholder="Masukkan nama penuh"
                           value="<?= e($borang_data['nama'] ?? '') ?>"
                           required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Kad Pengenalan</label>
                        <input type="text" name="no_kp"
                               class="form-control"
                               placeholder="Contoh: 000000-00-0000"
                               maxlength="20"
                               value="<?= e($borang_data['no_kp'] ?? '') ?>"
                               required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Pendaftaran Pelajar</label>
                        <input type="text" name="no_pendaftaran"
                               class="form-control"
                               placeholder="Masukkan nombor pendaftaran"
                               value="<?= e($borang_data['no_pendaftaran'] ?? '') ?>"
                               required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jantina</label>
                        <?php $pilih_jantina = $borang_data['jantina'] ?? ''; ?>
                        <select name="jantina" class="form-select" required>
                            <option value="">-- Pilih Jantina --</option>
                            <option value="Lelaki" <?= $pilih_jantina === 'Lelaki' ? 'selected' : '' ?>>Lelaki</option>
                            <option value="Perempuan" <?= $pilih_jantina === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Telefon</label>
                        <input type="tel" name="telefon"
                               class="form-control"
                               placeholder="Contoh: 0123456789"
                               value="<?= e($borang_data['telefon'] ?? '') ?>"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Biasiswa Dipohon</label>
                    <?php $pilih_biasiswa = $borang_data['jenis_biasiswa'] ?? ''; ?>
                    <select name="jenis_biasiswa" class="form-select" required>
                        <option value="">-- Pilih Jenis Biasiswa --</option>
                        <option value="Biasiswa Kecemerlangan Akademik" <?= $pilih_biasiswa === 'Biasiswa Kecemerlangan Akademik' ? 'selected' : '' ?>>
                            Biasiswa Kecemerlangan Akademik
                        </option>
                        <option value="Biasiswa Bantuan Kewangan" <?= $pilih_biasiswa === 'Biasiswa Bantuan Kewangan' ? 'selected' : '' ?>>
                            Biasiswa Bantuan Kewangan
                        </option>
                        <option value="Biasiswa B40" <?= $pilih_biasiswa === 'Biasiswa B40' ? 'selected' : '' ?>>
                            Biasiswa B40
                        </option>
                        <option value="Biasiswa Yayasan" <?= $pilih_biasiswa === 'Biasiswa Yayasan' ? 'selected' : '' ?>>
                            Biasiswa Yayasan
                        </option>
                        <option value="Lain-lain" <?= $pilih_biasiswa === 'Lain-lain' ? 'selected' : '' ?>>
                            Lain-lain
                        </option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Sebab Memohon Biasiswa</label>
                    <textarea name="sebab"
                              class="form-control"
                              rows="4"
                              placeholder="Nyatakan sebab anda memohon biasiswa..."
                              required><?= e($borang_data['sebab'] ?? '') ?></textarea>
                </div>

                <!-- B. MAKLUMAT PENGAJIAN -->
                <h5 class="section-title">
                    B. Maklumat Pengajian
                </h5>

                <div class="mb-3">
                    <label class="form-label">Program Pengajian</label>
                    <?php $pilih_program = $borang_data['program'] ?? ''; ?>
                    <select name="program" class="form-select" required>
                        <option value="">-- Pilih Program --</option>
                        <option value="Diploma Teknologi Maklumat" <?= $pilih_program === 'Diploma Teknologi Maklumat' ? 'selected' : '' ?>>
                            Diploma Teknologi Maklumat
                        </option>
                        <option value="Diploma Teknologi Digital" <?= $pilih_program === 'Diploma Teknologi Digital' ? 'selected' : '' ?>>
                            Diploma Teknologi Digital
                        </option>
                        <option value="Diploma Kejuruteraan" <?= $pilih_program === 'Diploma Kejuruteraan' ? 'selected' : '' ?>>
                            Diploma Kejuruteraan
                        </option>
                        <option value="Diploma Perakaunan" <?= $pilih_program === 'Diploma Perakaunan' ? 'selected' : '' ?>>
                            Diploma Perakaunan
                        </option>
                        <option value="Lain-lain" <?= $pilih_program === 'Lain-lain' ? 'selected' : '' ?>>
                            Lain-lain
                        </option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Semester</label>
                        <?php $pilih_semester = (string)($borang_data['semester'] ?? ''); ?>
                        <select name="semester" class="form-select" required>
                            <option value="">-- Pilih Semester --</option>
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                                <option value="<?= $i ?>" <?= $pilih_semester === (string)$i ? 'selected' : '' ?>>
                                    Semester <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CGPA</label>
                        <input type="number" name="cgpa"
                               class="form-control"
                               min="0" max="4" step="0.01"
                               placeholder="Contoh: 3.50"
                               value="<?= e($borang_data['cgpa'] ?? '') ?>"
                               required>
                    </div>
                </div>

                <!-- BUTTON -->
                <div class="text-center">
                    <button type="submit" class="btn btn-pink">
                        Hantar Permohonan
                    </button>
                    <button type="button" id="btnReset" class="btn btn-secondary ms-2">
                        Reset
                    </button>
                </div>
            </form>
        </div>

    <!-- HALAMAN SESSION -->
    <?php elseif ($view === 'session'): ?>
        <div class="content-card">
            <h2>Maklumat Session</h2>
            <div class="info-box">
                Session menyimpan maklumat permohonan sementara sepanjang sesi penggunaan sistem.
            </div>
            <?php if (!empty($data_session)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                            <?php foreach ($data_session as $key => $value): ?>
                                <tr>
                                    <th>
                                        <?= e(ucwords(str_replace('_', ' ', $key))) ?>
                                    </th>
                                    <td>
                                        <?= nl2br(e($value)) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    Tiada data session. Sila hantar borang permohonan terlebih dahulu.
                </div>
            <?php endif; ?>
        </div>

    <!-- HALAMAN COOKIES -->
    <?php elseif ($view === 'cookies'): ?>
        <div class="content-card">
            <h2>Maklumat Cookies</h2>
            <div class="info-box">
                Cookies menyimpan ringkasan maklumat pemohon dalam pelayar selama 30 hari.
            </div>
            <?php if (!empty($data_cookie)): ?>
                <table class="table table-bordered">
                    <tbody>
                        <?php foreach ($data_cookie as $key => $value): ?>
                            <tr>
                                <th>
                                    <?= e(ucwords(str_replace('_', ' ', $key))) ?>
                                </th>
                                <td>
                                    <?= e($value) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-warning">
                    Tiada data cookies. Sila hantar borang permohonan terlebih dahulu.
                </div>
            <?php endif; ?>
        </div>

    <!-- HALAMAN MYSQL -->
    <?php elseif ($view === 'mysql'): ?>
        <div class="content-card">
            <h2>Rekod Permohonan MySQL</h2>
            <div class="info-box">
                MySQL menyimpan semua rekod permohonan secara kekal dalam database.
            </div>
            <?php if (!empty($senarai_permohonan)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>No. KP</th>
                                <th>No. Pendaftaran</th>
                                <th>Jantina</th>
                                <th>Telefon</th>
                                <th>Jenis Biasiswa</th>
                                <th>Sebab</th>
                                <th>Program</th>
                                <th>Semester</th>
                                <th>CGPA</th>
                                <th>Tarikh Permohonan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($senarai_permohonan as $row): ?>
                                <tr>
                                    <td><?= e($row['id']) ?></td>
                                    <td><?= e($row['nama']) ?></td>
                                    <td><?= e($row['no_kp']) ?></td>
                                    <td><?= e($row['no_pendaftaran']) ?></td>
                                    <td><?= e($row['jantina']) ?></td>
                                    <td><?= e($row['telefon']) ?></td>
                                    <td><?= e($row['jenis_biasiswa']) ?></td>
                                    <td><?= e($row['sebab']) ?></td>
                                    <td><?= e($row['program']) ?></td>
                                    <td><?= e($row['semester']) ?></td>
                                    <td><?= e($row['cgpa']) ?></td>
                                    <td><?= e($row['tarikh_permohonan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    Tiada rekod permohonan dalam database.
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- FOOTER -->
<footer>
    Sistem Borang Permohonan Biasiswa &copy; 2026
</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Pengesahan sebelum hantar
    document.getElementById("borangBiasiswa")?.addEventListener("submit", function(event) {
        const cgpa = parseFloat(document.querySelector('[name="cgpa"]').value);
        const semester = parseInt(document.querySelector('[name="semester"]').value);

        if (cgpa < 0 || cgpa > 4) {
            alert("CGPA mestilah antara 0.00 hingga 4.00.");
            event.preventDefault();
            return;
        }
        if (semester < 1 || semester > 6) {
            alert("Sila pilih semester yang sah.");
            event.preventDefault();
        }
    });

    // Kosongkan semua input apabila klik butang Reset
    document.getElementById("btnReset")?.addEventListener("click", function() {
        const form = document.getElementById("borangBiasiswa");
        form.querySelectorAll("input, textarea, select").forEach(function(el) {
            el.value = "";
        });
    });
</script>
</body>
</html>
<?php
$conn->close();
?>