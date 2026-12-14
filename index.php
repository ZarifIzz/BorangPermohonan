<?php

// ---------- SESSION ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/'
]);

session_start();

// Ambil error dan mesej
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$flash = $_SESSION['flash'] ?? '';

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

// Escape output
function e($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}


// ---------- 1. AMBIL DATA SESSION ----------
function dariSession() {
    return $_SESSION['data'] ?? [];
}


// ---------- 2. AMBIL DATA COOKIES ----------
function dariCookies() {
    return isset($_COOKIE['data'])
        ? (json_decode($_COOKIE['data'], true) ?: [])
        : [];
}


// ---------- 3. AMBIL DATA MYSQL ----------
function dariMysql() {
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=permohonan_db;charset=utf8mb4",
            "root",
            ""
        );

        return $pdo->query(
            "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $e) {
        return [];
    }
}


// ---------- BUTANG SESSION / COOKIES / MYSQL ----------
$papar = $_GET['papar'] ?? '';

$prefill = [];
$notis = '';

$nama_papar = [
    'session' => 'Session',
    'cookies' => 'Cookies',
    'mysql' => 'MySQL'
];

if (isset($nama_papar[$papar])) {

    if ($papar === 'session') {
        $prefill = dariSession();
    }

    elseif ($papar === 'cookies') {
        $prefill = dariCookies();
    }

    elseif ($papar === 'mysql') {
        $prefill = dariMysql();
    }

    if ($prefill) {
        $notis = [
            'info',
            'Data dipaparkan daripada ' . $nama_papar[$papar]
        ];
    } else {

        if ($papar === 'session') {
            $notis = ['warning', 'Tiada data session.'];
        }

        elseif ($papar === 'cookies') {
            $notis = [
                'warning',
                'Tiada data cookies. Cookies telah tamat tempoh.'
            ];
        }

        else {
            $notis = ['warning', 'Tiada data dalam MySQL.'];
        }
    }

} else {

    // Auto isi selepas refresh
    $prefill = dariSession() ?: dariCookies();
}


// ---------- DATA UNTUK DIPAPARKAN DI BAWAH BORANG ----------
$papar_data = [];

if (isset($nama_papar[$papar])) {
    $papar_data = $prefill;
}

elseif ($flash) {
    // Paparkan data selepas Submit berjaya
    $papar_data = $prefill;
}


// ---------- PAPAR NILAI DALAM INPUT ----------
function nilai($old, $prefill, $k) {
    return e($old[$k] ?? $prefill[$k] ?? '');
}


// ---------- PAPAR ERROR ----------
function err($errors, $k) {
    return isset($errors[$k])
        ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>'
        : '';
}

function cls($errors, $k) {
    return isset($errors[$k]) ? ' is-invalid' : '';
}

$semesters = [
    'Sem 1',
    'Sem 2',
    'Sem 3',
    'Sem 4',
    'Sem 5'
];

require 'borang.view.php';