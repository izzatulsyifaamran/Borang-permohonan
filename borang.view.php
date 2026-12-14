<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Biasiswa</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- BUTANG SESSION COOKIES MYSQL -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?view=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?view=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?view=mysql"
           class="btn btn-warning">
            MySQL
        </a>

    </div>

    <!-- MESEJ -->
    <?php if (!empty($mesej)): ?>
        <div class="alert alert-success">
            <?= e($mesej) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($ralat)): ?>
        <div class="alert alert-danger">
            <?php foreach ($ralat as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body p-4">

                    <h3 class="text-center text-primary fw-bold mb-4">
                        Borang Permohonan Biasiswa
                    </h3>

                    <form action="proses.php" method="POST">

                        <!-- NAMA -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Nama Penuh
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="<?= e($borang_data['nama'] ?? '') ?>">

                        </div>

                        <!-- NO KP DAN PENDAFTARAN -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">
                                    No. Kad Pengenalan
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="no_kp"
                                    class="form-control"
                                    maxlength="20"
                                    value="<?= e($borang_data['no_kp'] ?? '') ?>">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">
                                    No. Pendaftaran Pelajar
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="no_pendaftaran"
                                    class="form-control"
                                    value="<?= e($borang_data['no_pendaftaran'] ?? '') ?>">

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
                                        class="form-select">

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

                                <input
                                    type="tel"
                                    name="telefon"
                                    class="form-control"
                                    value="<?= e($borang_data['telefon'] ?? '') ?>">

                            </div>

                        </div>

                        <!-- JENIS BIASISWA -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Jenis Biasiswa Dipohon
                                <span class="text-danger">*</span>
                            </label>

                            <?php
                            $senarai_biasiswa = [
                                'Biasiswa Kecemerlangan Akademik',
                                'Biasiswa Bantuan Kewangan',
                                'Biasiswa B40',
                                'Biasiswa Yayasan',
                                'Lain-lain'
                            ];
                            ?>

                            <select name="jenis_biasiswa"
                                    class="form-select">

                                <option value="">
                                    -- Pilih Jenis Biasiswa --
                                </option>

                                <?php foreach ($senarai_biasiswa as $biasiswa): ?>

                                    <option value="<?= e($biasiswa) ?>"
                                        <?= ($borang_data['jenis_biasiswa'] ?? '') === $biasiswa
                                            ? 'selected' : '' ?>>
                                        <?= e($biasiswa) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- SEBAB -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Sebab Memohon Biasiswa
                                <span class="text-danger">*</span>
                            </label>

                            <textarea
                                name="sebab"
                                class="form-control"
                                rows="4"><?= e($borang_data['sebab'] ?? '') ?></textarea>

                        </div>

                        <!-- PROGRAM -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Program Pengajian
                                <span class="text-danger">*</span>
                            </label>

                            <?php
                            $senarai_program = [
                                'Diploma Teknologi Maklumat',
                                'Diploma Teknologi Digital',
                                'Diploma Kejuruteraan',
                                'Diploma Perakaunan',
                                'Lain-lain'
                            ];
                            ?>

                            <select name="program"
                                    class="form-select">

                                <option value="">
                                    -- Pilih Program --
                                </option>

                                <?php foreach ($senarai_program as $program): ?>

                                    <option value="<?= e($program) ?>"
                                        <?= ($borang_data['program'] ?? '') === $program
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
                                        class="form-select">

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

                                <input
                                    type="number"
                                    name="cgpa"
                                    class="form-control"
                                    min="0"
                                    max="4"
                                    step="0.01"
                                    value="<?= e($borang_data['cgpa'] ?? '') ?>">

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="text-center mt-4">

                            <button
                                type="submit"
                                class="btn btn-primary px-4">
                                Hantar Permohonan
                            </button>

                            <button
                                type="reset"
                                class="btn btn-secondary px-4">
                                Reset
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>