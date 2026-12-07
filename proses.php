<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fields = ['nama', 'ic', 'email', 'telefon', 'institusi', 'kursus', 'sebab'];
$old = [];
foreach ($fields as $field) {
    $old[$field] = trim($_POST[$field] ?? '');
}

$errors = [];

if ($old['nama'] === '') {
    $errors['nama'] = 'Nama penuh wajib diisi.';
} elseif (mb_strlen($old['nama']) > 100) {
    $errors['nama'] = 'Nama penuh tidak boleh melebihi 100 aksara.';
}

$icClean = preg_replace('/\D/', '', $old['ic']);
if ($old['ic'] === '') {
    $errors['ic'] = 'No. kad pengenalan wajib diisi.';
} elseif (!preg_match('/^\d{12}$/', $icClean)) {
    $errors['ic'] = 'No. kad pengenalan mesti tepat 12 digit nombor.';
}

if ($old['email'] === '') {
    $errors['email'] = 'Alamat email wajib diisi.';
} elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format alamat email tidak sah.';
} elseif (mb_strlen($old['email']) > 100) {
    $errors['email'] = 'Alamat email tidak boleh melebihi 100 aksara.';
}

$telClean = preg_replace('/[^\d+]/', '', $old['telefon']);
if ($old['telefon'] === '') {
    $errors['telefon'] = 'No. telefon wajib diisi.';
} elseif (!preg_match('/^\+?\d{9,15}$/', $telClean)) {
    $errors['telefon'] = 'No. telefon tidak sah (9 hingga 15 digit).';
}

if ($old['institusi'] === '') {
    $errors['institusi'] = 'Nama institusi wajib diisi.';
} elseif (mb_strlen($old['institusi']) > 100) {
    $errors['institusi'] = 'Nama institusi tidak boleh melebihi 100 aksara.';
}

if ($old['kursus'] === '') {
    $errors['kursus'] = 'Nama kursus wajib diisi.';
} elseif (mb_strlen($old['kursus']) > 100) {
    $errors['kursus'] = 'Nama kursus tidak boleh melebihi 100 aksara.';
}

if ($old['sebab'] === '') {
    $errors['sebab'] = 'Sebab memohon biasiswa wajib diisi.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: index.php');
    exit;
}

// Konfigurasi pangkalan data
$host = '127.0.0.1';
$dbname = 'biasiswa_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);

    $sql = "INSERT INTO permohonan (nama, ic, email, telefon, institusi, kursus, sebab)
            VALUES (:nama, :ic, :email, :telefon, :institusi, :kursus, :sebab)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama'      => $old['nama'],
        ':ic'        => $icClean,
        ':email'     => $old['email'],
        ':telefon'   => substr($telClean, 0, 15),
        ':institusi' => $old['institusi'],
        ':kursus'    => $old['kursus'],
        ':sebab'     => $old['sebab'],
    ]);

    $_SESSION['success'] = 'Permohonan biasiswa anda telah berjaya dihantar.';
    header('Location: index.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['errors'] = ['nama' => 'Ralat pangkalan data berlaku. Sila cuba lagi.'];
    $_SESSION['old'] = $old;
    header('Location: index.php');
    exit;
}