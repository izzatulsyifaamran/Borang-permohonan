<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Pulang ke Kampung</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-4">

    <!-- 3 BUTTON KANAN ATAS -->

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?view=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?view=cookies"
           class="btn btn-info text-white">
            Cookies
        </a>

        <a href="index.php?view=mysql"
           class="btn btn-success">
            MySQL
        </a>

    </div>


    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body p-4">

                    <!-- TAJUK BORANG -->

                    <h3 class="text-center text-primary fw-bold mb-4">

                        Borang Permohonan Pulang ke Kampung

                    </h3>


                    <!-- MESEJ BERJAYA -->

                    <?php if (!empty($mesej)): ?>

                        <div class="alert alert-success">

                            <?= e($mesej) ?>

                        </div>

                    <?php endif; ?>


                    <!-- BORANG -->

                    <form action="proses.php"
                          method="POST"
                          novalidate>

                        <!-- NAMA PENUH -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Nama Penuh
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control <?= isset($ralat['nama']) ? 'is-invalid' : '' ?>"
                                value="<?= e($borang_data['nama'] ?? '') ?>">

                            <?php if (isset($ralat['nama'])): ?>

                                <div class="invalid-feedback">

                                    <?= e($ralat['nama']) ?>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- NO KAD PENGENALAN -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                No. Kad Pengenalan
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                name="no_kp"
                                class="form-control <?= isset($ralat['no_kp']) ? 'is-invalid' : '' ?>"
                                placeholder="Contoh: 000000000000"
                                inputmode="numeric"
                                value="<?= e($borang_data['no_kp'] ?? '') ?>">

                            <?php if (isset($ralat['no_kp'])): ?>

                                <div class="invalid-feedback">

                                    <?= e($ralat['no_kp']) ?>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- NO PENDAFTARAN -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                No. Pendaftaran Pelajar
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                name="no_pendaftaran"
                                class="form-control <?= isset($ralat['no_pendaftaran']) ? 'is-invalid' : '' ?>"
                                value="<?= e($borang_data['no_pendaftaran'] ?? '') ?>">

                            <?php if (isset($ralat['no_pendaftaran'])): ?>

                                <div class="invalid-feedback">

                                    <?= e($ralat['no_pendaftaran']) ?>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- EMAIL -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                E-mel
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                name="email"
                                class="form-control <?= isset($ralat['email']) ? 'is-invalid' : '' ?>"
                                placeholder="Contoh: pelajar@gmail.com"
                                value="<?= e($borang_data['email'] ?? '') ?>">

                            <?php if (isset($ralat['email'])): ?>

                                <div class="invalid-feedback">

                                    <?= e($ralat['email']) ?>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- TARIKH PULANG -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Tarikh Pulang
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="date"
                                name="tarikh_pulang"
                                class="form-control <?= isset($ralat['tarikh_pulang']) ? 'is-invalid' : '' ?>"
                                value="<?= e($borang_data['tarikh_pulang'] ?? '') ?>">

                            <?php if (isset($ralat['tarikh_pulang'])): ?>

                                <div class="invalid-feedback">

                                    <?= e($ralat['tarikh_pulang']) ?>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- SEBAB PULANG -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Sebab Pulang
                                <span class="text-danger">*</span>

                            </label>

                            <textarea
                                name="sebab"
                                rows="3"
                                class="form-control <?= isset($ralat['sebab']) ? 'is-invalid' : '' ?>"><?= e($borang_data['sebab'] ?? '') ?></textarea>

                            <?php if (isset($ralat['sebab'])): ?>

                                <div class="invalid-feedback">

                                    <?= e($ralat['sebab']) ?>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- SUBMIT -->

                        <div class="text-center mt-4">

                            <button
                                type="submit"
                                class="btn btn-primary px-5">

                                Submit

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