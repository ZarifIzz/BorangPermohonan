<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

function oldValue($field, $old) {
    return htmlspecialchars($old[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

function errorMsg($field, $errors) {
    return isset($errors[$field]) ? htmlspecialchars($errors[$field], ENT_QUOTES, 'UTF-8') : '';
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Biasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f2f4f7;
        }

        .form-container {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #243b64;
            margin-bottom: 25px;
        }

        .required {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="form-container">

        <h2>Borang Permohonan Biasiswa</h2>

        <p class="text-muted text-center">
            Sila lengkapkan semua maklumat di bawah.
        </p>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form action="proses.php" method="POST" novalidate>

            <div class="mb-3">
                <label class="form-label">
                    Nama Penuh <span class="required">*</span>
                </label>

                <input type="text" name="nama" class="form-control"
                value="<?= oldValue('nama', $old) ?>">

                <small class="text-danger">
                    <?= errorMsg('nama', $errors) ?>
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    No. Kad Pengenalan <span class="required">*</span>
                </label>

                <input type="text" name="ic" class="form-control"
                maxlength="12" inputmode="numeric"
                value="<?= oldValue('ic', $old) ?>">

                <small class="text-danger">
                    <?= errorMsg('ic', $errors) ?>
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Alamat Email <span class="required">*</span>
                </label>

                <input type="email" name="email" class="form-control"
                value="<?= oldValue('email', $old) ?>">

                <small class="text-danger">
                    <?= errorMsg('email', $errors) ?>
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    No. Telefon <span class="required">*</span>
                </label>

                <input type="text" name="telefon" class="form-control"
                maxlength="15" inputmode="tel"
                value="<?= oldValue('telefon', $old) ?>">

                <small class="text-danger">
                    <?= errorMsg('telefon', $errors) ?>
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Nama Institusi <span class="required">*</span>
                </label>

                <input type="text" name="institusi" class="form-control"
                value="<?= oldValue('institusi', $old) ?>">

                <small class="text-danger">
                    <?= errorMsg('institusi', $errors) ?>
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Nama Kursus <span class="required">*</span>
                </label>

                <input type="text" name="kursus" class="form-control"
                value="<?= oldValue('kursus', $old) ?>">

                <small class="text-danger">
                    <?= errorMsg('kursus', $errors) ?>
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Sebab Memohon Biasiswa <span class="required">*</span>
                </label>

                <textarea name="sebab" class="form-control" rows="4"><?= oldValue('sebab', $old) ?></textarea>

                <small class="text-danger">
                    <?= errorMsg('sebab', $errors) ?>
                </small>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Submit
            </button>

            <button type="reset" class="btn btn-secondary w-100 mt-2">
                Reset
            </button>

        </form>

    </div>
</div>

</body>
</html>