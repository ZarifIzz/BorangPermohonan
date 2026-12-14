
<?php

// ---------- SESSION ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/'
]);

session_start();


// Tempoh Cookies: 5 minit
define('TEMPOH_COOKIES', 300);


// ---------- CLEAR SESSION ----------
if (isset($_GET['clear']) && $_GET['clear'] === 'session') {

    unset($_SESSION['data']);

    exit;
}


// Pastikan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");

    exit;
}


// ---------- AMBIL DATA BORANG ----------

$data = [

    'nama_penuh' => trim($_POST['nama_penuh'] ?? ''),

    'email' => trim($_POST['email'] ?? ''),

    'cgpa' => trim($_POST['cgpa'] ?? ''),

    'no_kp' => trim($_POST['no_kp'] ?? ''),

    'pendapatan' => trim($_POST['pendapatan'] ?? ''),

    'tarikh_mohon' => trim($_POST['tarikh_mohon'] ?? ''),

    'semester' => trim($_POST['semester'] ?? ''),

    'no_matrik' => trim($_POST['no_matrik'] ?? '')

];


// ---------- VALIDATION ----------

$errors = [];


// Nama Penuh
if ($data['nama_penuh'] === '') {

    $errors['nama_penuh'] = 'Nama penuh wajib diisi';

}


// Email
if ($data['email'] === '') {

    $errors['email'] = 'Email wajib diisi';

} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {

    $errors['email'] = 'Format email tidak sah';

}


// CGPA
if ($data['cgpa'] === '') {

    $errors['cgpa'] = 'CGPA wajib diisi';

} elseif (
    !is_numeric($data['cgpa']) ||
    $data['cgpa'] < 0 ||
    $data['cgpa'] > 4
) {

    $errors['cgpa'] = 'CGPA mestilah antara 0.00 hingga 4.00';

}


// No KP
if ($data['no_kp'] === '') {

    $errors['no_kp'] = 'No. KP wajib diisi';

} elseif (!preg_match('/^\d{6}-?\d{2}-?\d{4}$/', $data['no_kp'])) {

    $errors['no_kp'] = 'Format No. KP tidak sah';

}


// Pendapatan
if ($data['pendapatan'] === '') {

    $errors['pendapatan'] = 'Pendapatan wajib diisi';

} elseif (
    !is_numeric($data['pendapatan']) ||
    $data['pendapatan'] < 0
) {

    $errors['pendapatan'] = 'Pendapatan tidak sah';

}


// Tarikh Mohon
if ($data['tarikh_mohon'] === '') {

    $errors['tarikh_mohon'] = 'Tarikh mohon wajib diisi';

} else {

    $tarikh = DateTime::createFromFormat(
        'Y-m-d',
        $data['tarikh_mohon']
    );

    if (
        !$tarikh ||
        $tarikh->format('Y-m-d') !== $data['tarikh_mohon']
    ) {

        $errors['tarikh_mohon'] = 'Tarikh tidak sah';

    }

}


// Semester
$semester_sah = [

    'Sem 1',
    'Sem 2',
    'Sem 3',
    'Sem 4',
    'Sem 5'

];

if (!in_array($data['semester'], $semester_sah, true)) {

    $errors['semester'] = 'Sila pilih semester';

}


// No Matrik
if ($data['no_matrik'] === '') {

    $errors['no_matrik'] = 'No. matrik wajib diisi';

}


// ---------- JIKA ADA ERROR ----------

if ($errors) {

    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = $data;

    header("Location: index.php");

    exit;

}


// ---------- 1. SIMPAN DALAM SESSION ----------

$_SESSION['data'] = $data;


// ---------- 2. SIMPAN DALAM COOKIES ----------

setcookie(

    'data',

    json_encode($data),

    time() + TEMPOH_COOKIES,

    '/'

);


// ---------- 3. SIMPAN DALAM MYSQL ----------

try {

    // Connect MySQL
    $pdo = new PDO(

        "mysql:host=localhost;charset=utf8mb4",

        "root",

        ""

    );

    $pdo->setAttribute(

        PDO::ATTR_ERRMODE,

        PDO::ERRMODE_EXCEPTION

    );


    // Create Database
    $pdo->exec(
        "CREATE DATABASE IF NOT EXISTS permohonan_db"
    );

    $pdo->exec("USE permohonan_db");


    // Create Table
    $pdo->exec("

        CREATE TABLE IF NOT EXISTS permohonan (

            id INT AUTO_INCREMENT PRIMARY KEY,

            nama_penuh VARCHAR(150) NOT NULL,

            email VARCHAR(100) NOT NULL,

            cgpa DECIMAL(3,2) NOT NULL,

            no_kp VARCHAR(20) NOT NULL,

            pendapatan DECIMAL(10,2) NOT NULL,

            tarikh_mohon DATE NOT NULL,

            semester VARCHAR(10) NOT NULL,

            no_matrik VARCHAR(30) NOT NULL,

            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

        )

    ");


    // ---------- SEMAK REKOD MYSQL ----------

    $semak = $pdo->query("

        SELECT id FROM permohonan

        ORDER BY id ASC

        LIMIT 1

    ");

    $rekod = $semak->fetch(PDO::FETCH_ASSOC);


    if ($rekod) {

        // ---------- UPDATE DATA ----------

        $stmt = $pdo->prepare("

            UPDATE permohonan SET

                nama_penuh = :nama_penuh,

                email = :email,

                cgpa = :cgpa,

                no_kp = :no_kp,

                pendapatan = :pendapatan,

                tarikh_mohon = :tarikh_mohon,

                semester = :semester,

                no_matrik = :no_matrik

            WHERE id = :id

        ");

        $data['id'] = $rekod['id'];

        $stmt->execute($data);


        // Pastikan hanya satu rekod disimpan
        $padam = $pdo->prepare("

            DELETE FROM permohonan

            WHERE id != :id

        ");

        $padam->execute([

            'id' => $rekod['id']

        ]);

    } else {

        // ---------- INSERT DATA PERTAMA ----------

        $stmt = $pdo->prepare("

            INSERT INTO permohonan

            (

                nama_penuh,

                email,

                cgpa,

                no_kp,

                pendapatan,

                tarikh_mohon,

                semester,

                no_matrik

            )

            VALUES

            (

                :nama_penuh,

                :email,

                :cgpa,

                :no_kp,

                :pendapatan,

                :tarikh_mohon,

                :semester,

                :no_matrik

            )

        ");

        $stmt->execute($data);

    }


} catch (PDOException $e) {

    $_SESSION['errors'] = [

        'nama_penuh' => 'Ralat MySQL: ' . $e->getMessage()

    ];

    $_SESSION['old'] = $data;

    header("Location: index.php");

    exit;

}


// ---------- MESEJ BERJAYA ----------

$_SESSION['flash'] = 'Permohonan biasiswa berjaya dihantar!';

header("Location: index.php");

exit;

?>
