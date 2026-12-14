
<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Biasiswa Pelajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-4">

<div class="row justify-content-center">

<div class="col-12 col-md-8 col-lg-10">


    <!-- BUTANG SESSION / COOKIES / MYSQL -->

    <form action="index.php" method="get" class="text-end mb-3">

        <button type="submit"
            name="papar"
            value="session"
            class="btn btn-primary">

            Session

        </button>

        <button type="submit"
            name="papar"
            value="cookies"
            class="btn btn-warning">

            Cookies

        </button>

        <button type="submit"
            name="papar"
            value="mysql"
            class="btn btn-success">

            MySQL

        </button>

    </form>


    <!-- BORANG PERMOHONAN BIASISWA -->

    <form action="proses.php" method="post" novalidate>

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white text-center py-4">

                <h3 class="mb-1">
                    BORANG PERMOHONAN BIASISWA
                </h3>

            </div>


            <div class="card-body p-4">


                <!-- FLASH MESSAGE -->

                <?php if ($flash): ?>

                    <div class="alert alert-success">
                        <?= e($flash) ?>
                    </div>

                <?php endif; ?>


                <!-- NOTIFICATION -->

                <?php if ($notis): ?>

                    <div class="alert alert-<?= e($notis[0]) ?>">
                        <?= e($notis[1]) ?>
                    </div>

                <?php endif; ?>


                <!-- NAMA PENUH -->

                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="nama_penuh"
                        class="form-control<?= cls($errors,'nama_penuh') ?>"
                        placeholder="Masukkan nama penuh"
                        value="<?= nilai($old,$prefill,'nama_penuh') ?>">

                    <?= err($errors,'nama_penuh') ?>

                </div>


                <!-- EMAIL -->

                <div class="mb-3">

                    <label class="form-label">
                        Email <span class="text-danger">*</span>
                    </label>

                    <input type="email"
                        name="email"
                        class="form-control<?= cls($errors,'email') ?>"
                        placeholder="contoh@email.com"
                        value="<?= nilai($old,$prefill,'email') ?>">

                    <?= err($errors,'email') ?>

                </div>


                <!-- CGPA -->

                <div class="mb-3">

                    <label class="form-label">
                        CGPA Terkini <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                        name="cgpa"
                        class="form-control<?= cls($errors,'cgpa') ?>"
                        placeholder="Contoh: 3.50"
                        min="0"
                        max="4"
                        step="0.01"
                        value="<?= nilai($old,$prefill,'cgpa') ?>">

                    <?= err($errors,'cgpa') ?>

                </div>


                <!-- NO KP -->

                <div class="mb-3">

                    <label class="form-label">
                        No. KP <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="no_kp"
                        class="form-control<?= cls($errors,'no_kp') ?>"
                        placeholder="Contoh: 000101-01-1234"
                        value="<?= nilai($old,$prefill,'no_kp') ?>">

                    <?= err($errors,'no_kp') ?>

                </div>


                <!-- PENDAPATAN -->

                <div class="mb-3">

                    <label class="form-label">
                        Pendapatan (RM) <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                        name="pendapatan"
                        class="form-control<?= cls($errors,'pendapatan') ?>"
                        placeholder="Contoh: 2500"
                        min="0"
                        step="0.01"
                        value="<?= nilai($old,$prefill,'pendapatan') ?>">

                    <?= err($errors,'pendapatan') ?>

                </div>


                <!-- TARIKH MOHON -->

                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Mohon <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                        name="tarikh_mohon"
                        class="form-control<?= cls($errors,'tarikh_mohon') ?>"
                        value="<?= nilai($old,$prefill,'tarikh_mohon') ?>">

                    <?= err($errors,'tarikh_mohon') ?>

                </div>


                <!-- SEMESTER -->

                <div class="mb-3">

                    <label class="form-label">
                        Semester <span class="text-danger">*</span>
                    </label>

                    <select name="semester"
                        class="form-select<?= cls($errors,'semester') ?>">

                        <option value="">
                            -- Pilih Semester --
                        </option>

                        <?php foreach ($semesters as $sem): ?>

                            <option value="<?= e($sem) ?>"
                                <?= (($old['semester'] ?? $prefill['semester'] ?? '') === $sem) ? 'selected' : '' ?>>

                                <?= e($sem) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?= err($errors,'semester') ?>

                </div>


                <!-- NO MATRIK -->

                <div class="mb-3">

                    <label class="form-label">
                        No. Matrik <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                        name="no_matrik"
                        class="form-control<?= cls($errors,'no_matrik') ?>"
                        placeholder="Masukkan nombor matrik"
                        value="<?= nilai($old,$prefill,'no_matrik') ?>">

                    <?= err($errors,'no_matrik') ?>

                </div>


                <!-- BUTTON HANTAR -->

                <button type="submit"
                    class="btn btn-dark w-100 mt-2">

                    Hantar Permohonan

                </button>


            </div>

        </div>

    </form>


</div>
</div>
</div>

</body>
</html>
