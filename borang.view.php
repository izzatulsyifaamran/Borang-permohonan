<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Biasiswa</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVIGATION BAR -->
<nav class="navbar bg-info">
    <div class="container">

        <a class="navbar-brand text-white fw-bold"
           href="index.php">
            BORANG PERMOHONAN BIASISWA
        </a>

        <div class="d-flex flex-wrap gap-3">

            <a class="nav-link text-white fw-bold"
               href="index.php">Borang</a>

            <a class="nav-link text-white fw-bold"
               href="index.php?view=session">Session</a>

            <a class="nav-link text-white fw-bold"
               href="index.php?view=cookies">Cookies</a>

            <a class="nav-link text-white fw-bold"
               href="index.php?view=mysql">MySQL</a>

        </div>
    </div>
</nav>


<div class="container py-5">

    <!-- MESEJ BERJAYA -->
    <?php if (!empty($mesej)): ?>

        <div class="alert alert-success">
            <?= e($mesej) ?>
        </div>

    <?php endif; ?>


    <!-- MESEJ RALAT -->
    <?php if (!empty($ralat)): ?>

        <div class="alert alert-danger">

            <h5>Permohonan Tidak Berjaya</h5>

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

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">

                <h2 class="text-primary fw-bold">
                    Borang Permohonan Biasiswa
                </h2>

                <p class="text-muted">
                    Sila lengkapkan maklumat di bawah
                    untuk membuat permohonan biasiswa.
                </p>

            </div>


            <form action="proses.php"
                  method="POST"
                  id="borangBiasiswa">

                <!-- A. MAKLUMAT PERMOHONAN -->
                <h5 class="text-primary fw-bold border-bottom pb-2 mt-4 mb-3">
                    A. Maklumat Permohonan
                </h5>


                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Nama Penuh
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama penuh"
                        value="<?= e($borang_data['nama'] ?? '') ?>">

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            No. Kad Pengenalan
                        </label>

                        <input
                            type="text"
                            name="no_kp"
                            class="form-control"
                            placeholder="Contoh: 000000-00-0000"
                            maxlength="20"
                            value="<?= e($borang_data['no_kp'] ?? '') ?>">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            No. Pendaftaran Pelajar
                        </label>

                        <input
                            type="text"
                            name="no_pendaftaran"
                            class="form-control"
                            placeholder="Masukkan nombor pendaftaran"
                            value="<?= e($borang_data['no_pendaftaran'] ?? '') ?>">

                    </div>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Jantina
                        </label>

                        <?php
                        $pilih_jantina = $borang_data['jantina'] ?? '';
                        ?>

                        <select name="jantina" class="form-select">

                            <option value="">
                                -- Pilih Jantina --
                            </option>

                            <option value="Lelaki"
                                <?= $pilih_jantina === 'Lelaki'
                                    ? 'selected' : '' ?>>
                                Lelaki
                            </option>

                            <option value="Perempuan"
                                <?= $pilih_jantina === 'Perempuan'
                                    ? 'selected' : '' ?>>
                                Perempuan
                            </option>

                        </select>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            No. Telefon
                        </label>

                        <input
                            type="tel"
                            name="telefon"
                            class="form-control"
                            placeholder="Contoh: 0123456789"
                            value="<?= e($borang_data['telefon'] ?? '') ?>">

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Jenis Biasiswa Dipohon
                    </label>

                    <?php
                    $pilih_biasiswa =
                        $borang_data['jenis_biasiswa'] ?? '';
                    ?>

                    <select name="jenis_biasiswa" class="form-select">

                        <option value="">
                            -- Pilih Jenis Biasiswa --
                        </option>

                        <option value="Biasiswa Kecemerlangan Akademik"
                            <?= $pilih_biasiswa === 'Biasiswa Kecemerlangan Akademik'
                                ? 'selected' : '' ?>>
                            Biasiswa Kecemerlangan Akademik
                        </option>

                        <option value="Biasiswa Bantuan Kewangan"
                            <?= $pilih_biasiswa === 'Biasiswa Bantuan Kewangan'
                                ? 'selected' : '' ?>>
                            Biasiswa Bantuan Kewangan
                        </option>

                        <option value="Biasiswa B40"
                            <?= $pilih_biasiswa === 'Biasiswa B40'
                                ? 'selected' : '' ?>>
                            Biasiswa B40
                        </option>

                        <option value="Biasiswa Yayasan"
                            <?= $pilih_biasiswa === 'Biasiswa Yayasan'
                                ? 'selected' : '' ?>>
                            Biasiswa Yayasan
                        </option>

                        <option value="Lain-lain"
                            <?= $pilih_biasiswa === 'Lain-lain'
                                ? 'selected' : '' ?>>
                            Lain-lain
                        </option>

                    </select>

                </div>


                <div class="mb-4">

                    <label class="form-label fw-bold">
                        Sebab Memohon Biasiswa
                    </label>

                    <textarea
                        name="sebab"
                        class="form-control"
                        rows="4"
                        placeholder="Nyatakan sebab anda memohon biasiswa..."><?= e($borang_data['sebab'] ?? '') ?></textarea>

                </div>


                <!-- B. MAKLUMAT PENGAJIAN -->
                <h5 class="text-primary fw-bold border-bottom pb-2 mt-4 mb-3">
                    B. Maklumat Pengajian
                </h5>


                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Program Pengajian
                    </label>

                    <?php
                    $pilih_program = $borang_data['program'] ?? '';
                    ?>

                    <select name="program" class="form-select">

                        <option value="">
                            -- Pilih Program --
                        </option>

                        <option value="Diploma Teknologi Maklumat"
                            <?= $pilih_program === 'Diploma Teknologi Maklumat'
                                ? 'selected' : '' ?>>
                            Diploma Teknologi Maklumat
                        </option>

                        <option value="Diploma Teknologi Digital"
                            <?= $pilih_program === 'Diploma Teknologi Digital'
                                ? 'selected' : '' ?>>
                            Diploma Teknologi Digital
                        </option>

                        <option value="Diploma Kejuruteraan"
                            <?= $pilih_program === 'Diploma Kejuruteraan'
                                ? 'selected' : '' ?>>
                            Diploma Kejuruteraan
                        </option>

                        <option value="Diploma Perakaunan"
                            <?= $pilih_program === 'Diploma Perakaunan'
                                ? 'selected' : '' ?>>
                            Diploma Perakaunan
                        </option>

                        <option value="Lain-lain"
                            <?= $pilih_program === 'Lain-lain'
                                ? 'selected' : '' ?>>
                            Lain-lain
                        </option>

                    </select>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Semester
                        </label>

                        <?php
                        $pilih_semester =
                            (string)($borang_data['semester'] ?? '');
                        ?>

                        <select name="semester" class="form-select">

                            <option value="">
                                -- Pilih Semester --
                            </option>

                            <?php for ($i = 1; $i <= 6; $i++): ?>

                                <option value="<?= $i ?>"
                                    <?= $pilih_semester === (string)$i
                                        ? 'selected' : '' ?>>
                                    Semester <?= $i ?>
                                </option>

                            <?php endfor; ?>

                        </select>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            CGPA
                        </label>

                        <input
                            type="number"
                            name="cgpa"
                            class="form-control"
                            min="0"
                            max="4"
                            step="0.01"
                            placeholder="Contoh: 3.50"
                            value="<?= e($borang_data['cgpa'] ?? '') ?>">

                    </div>

                </div>


                <!-- BUTTON -->
                <div class="text-center mt-4">

                    <button
                        type="submit"
                        class="btn btn-primary px-4 py-2 fw-bold">
                        Hantar Permohonan
                    </button>

                    <button
                        type="reset"
                        class="btn btn-secondary px-4 py-2 ms-2">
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

    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <h2 class="text-primary fw-bold">
                Maklumat Session
            </h2>

            <div class="alert alert-info">
                Session menyimpan maklumat permohonan sementara
                sepanjang sesi penggunaan sistem.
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
                    Tiada data session.
                    Sila hantar borang permohonan terlebih dahulu.
                </div>

            <?php endif; ?>

        </div>

    </div>


    <!-- HALAMAN COOKIES -->
    <?php elseif ($view === 'cookies'): ?>

    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <h2 class="text-primary fw-bold">
                Maklumat Cookies
            </h2>

            <div class="alert alert-info">
                Cookies menyimpan ringkasan maklumat pemohon
                dalam pelayar selama 5 minit.
            </div>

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

                <div class="alert alert-warning">
                    Tiada data cookies.
                    Sila hantar borang permohonan terlebih dahulu.
                </div>

            <?php endif; ?>

        </div>

    </div>


    <!-- HALAMAN MYSQL -->
    <?php elseif ($view === 'mysql'): ?>

    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <h2 class="text-primary fw-bold">
                Rekod Permohonan MySQL
            </h2>

            <div class="alert alert-info">
                MySQL menyimpan semua rekod permohonan
                secara kekal dalam database.
            </div>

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

                <div class="alert alert-warning">
                    Tiada rekod permohonan dalam database.
                </div>

            <?php endif; ?>

        </div>

    </div>

    <?php endif; ?>

</div>


<!-- FOOTER -->
<footer class="text-center text-secondary py-4">
    Sistem Borang Permohonan Biasiswa &copy; 2026
</footer>

</body>
</html>