<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Biasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar bg-info">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="index.php">
            BORANG PERMOHONAN BIASISWA
        </a>
    </div>
</nav>

<div class="container py-4">

    <!-- BUTANG BOOTSTRAP DI KANAN ATAS -->
    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="index.php?view=session" class="btn btn-primary">
            Session
        </a>

        <a href="index.php?view=cookies" class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?view=mysql" class="btn btn-warning">
            MySQL
        </a>
    </div>

    <!-- MESEJ BERJAYA -->
    <?php if (!empty($mesej)): ?>
        <div class="alert alert-success">
            <?= e($mesej) ?>
        </div>
    <?php endif; ?>

    <!-- MESEJ RALAT -->
    <?php if (!empty($ralat)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($ralat as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- HALAMAN BORANG -->
    <?php if ($view === 'form'): ?>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-body p-4">

                        <h3 class="text-center text-primary fw-bold mb-4">
                            Borang Permohonan Biasiswa
                        </h3>

                        <form action="proses.php" method="POST">

                            <!-- NAMA PENUH -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Nama Penuh
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="nama"
                                       class="form-control"
                                       value="<?= e($borang_data['nama'] ?? '') ?>"
                                       required>
                            </div>

                            <!-- NO KP DAN NO PENDAFTARAN -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        No. Kad Pengenalan
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           name="no_kp"
                                           class="form-control"
                                           maxlength="20"
                                           value="<?= e($borang_data['no_kp'] ?? '') ?>"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        No. Pendaftaran Pelajar
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           name="no_pendaftaran"
                                           class="form-control"
                                           value="<?= e($borang_data['no_pendaftaran'] ?? '') ?>"
                                           required>
                                </div>
                            </div>

                            <!-- JANTINA DAN TELEFON -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        Jantina
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="jantina"
                                            class="form-select"
                                            required>
                                        <option value="">
                                            -- Pilih Jantina --
                                        </option>

                                        <option value="Lelaki"
                                            <?= ($borang_data['jantina'] ?? '') === 'Lelaki'
                                                ? 'selected' : '' ?>>
                                            Lelaki
                                        </option>

                                        <option value="Perempuan"
                                            <?= ($borang_data['jantina'] ?? '') === 'Perempuan'
                                                ? 'selected' : '' ?>>
                                            Perempuan
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        No. Telefon
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="tel"
                                           name="telefon"
                                           class="form-control"
                                           value="<?= e($borang_data['telefon'] ?? '') ?>"
                                           required>
                                </div>
                            </div>

                            <!-- JENIS BIASISWA -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Jenis Biasiswa Dipohon
                                    <span class="text-danger">*</span>
                                </label>

                                <?php
                                $pilih_biasiswa = $borang_data['jenis_biasiswa'] ?? '';

                                $senarai_biasiswa = [
                                    'Biasiswa Kecemerlangan Akademik',
                                    'Biasiswa Bantuan Kewangan',
                                    'Biasiswa B40',
                                    'Biasiswa Yayasan',
                                    'Lain-lain'
                                ];
                                ?>

                                <select name="jenis_biasiswa"
                                        class="form-select"
                                        required>
                                    <option value="">
                                        -- Pilih Jenis Biasiswa --
                                    </option>

                                    <?php foreach ($senarai_biasiswa as $biasiswa): ?>
                                        <option value="<?= e($biasiswa) ?>"
                                            <?= $pilih_biasiswa === $biasiswa
                                                ? 'selected' : '' ?>>
                                            <?= e($biasiswa) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- SEBAB MEMOHON -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Sebab Memohon Biasiswa
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea name="sebab"
                                          class="form-control"
                                          rows="4"
                                          required><?= e($borang_data['sebab'] ?? '') ?></textarea>
                            </div>

                            <!-- PROGRAM PENGAJIAN -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Program Pengajian
                                    <span class="text-danger">*</span>
                                </label>

                                <?php
                                $pilih_program = $borang_data['program'] ?? '';

                                $senarai_program = [
                                    'Diploma Teknologi Maklumat',
                                    'Diploma Teknologi Digital',
                                    'Diploma Kejuruteraan',
                                    'Diploma Perakaunan',
                                    'Lain-lain'
                                ];
                                ?>

                                <select name="program"
                                        class="form-select"
                                        required>
                                    <option value="">
                                        -- Pilih Program --
                                    </option>

                                    <?php foreach ($senarai_program as $program): ?>
                                        <option value="<?= e($program) ?>"
                                            <?= $pilih_program === $program
                                                ? 'selected' : '' ?>>
                                            <?= e($program) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- SEMESTER DAN CGPA -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        Semester
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="semester"
                                            class="form-select"
                                            required>
                                        <option value="">
                                            -- Pilih Semester --
                                        </option>

                                        <?php for ($i = 1; $i <= 6; $i++): ?>
                                            <option value="<?= $i ?>"
                                                <?= (string)($borang_data['semester'] ?? '') === (string)$i
                                                    ? 'selected' : '' ?>>
                                                Semester <?= $i ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">
                                        CGPA
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="number"
                                           name="cgpa"
                                           class="form-control"
                                           min="0"
                                           max="4"
                                           step="0.01"
                                           value="<?= e($borang_data['cgpa'] ?? '') ?>"
                                           required>
                                </div>
                            </div>

                            <!-- BUTANG HANTAR DAN RESET -->
                            <div class="text-center mt-4">
                                <button type="submit"
                                        class="btn btn-primary px-4">
                                    Hantar Permohonan
                                </button>

                                <button type="reset"
                                        class="btn btn-secondary px-4">
                                    Reset
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    <!-- HALAMAN SESSION -->
    <?php elseif ($view === 'session'): ?>

        <div class="card border-0 shadow">
            <div class="card-body p-4">
                <h4>Session</h4>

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
                    <p>Tiada data session.</p>
                <?php endif; ?>
            </div>
        </div>

    <!-- HALAMAN COOKIES -->
    <?php elseif ($view === 'cookies'): ?>

        <div class="card border-0 shadow">
            <div class="card-body p-4">
                <h4>Cookies</h4>

                <?php if (!empty($data_cookie)): ?>
                    <div class="table-responsive">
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
                    </div>
                <?php else: ?>
                    <p>Tiada data cookies.</p>
                <?php endif; ?>
            </div>
        </div>

    <!-- HALAMAN MYSQL -->
    <?php elseif ($view === 'mysql'): ?>

        <div class="card border-0 shadow">
            <div class="card-body p-4">
                <h4>MySQL</h4>

                <?php if (!empty($senarai_permohonan)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-primary">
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
                    <p>Tiada rekod MySQL.</p>
                <?php endif; ?>
            </div>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
                    