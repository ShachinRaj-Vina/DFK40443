<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$kaedah = $_POST['kaedah'] ?? 'session';   // butang Hantar = simpan guna Session
$data = [
    'nama'    => trim($_POST['nama'] ?? ''),
    'telefon' => trim($_POST['telefon'] ?? ''),
    'emel'    => trim($_POST['emel'] ?? ''),
];

// ---------- Validasi ----------
$errors = [];
if ($data['nama'] === '') $errors['nama'] = 'Nama wajib diisi';

if ($data['telefon'] === '') $errors['telefon'] = 'No. telefon wajib diisi';
elseif (!preg_match('/^01\d-?\d{7,8}$/', $data['telefon'])) $errors['telefon'] = 'No. telefon tidak sah (cth: 012-3456789)';

if ($data['emel'] === '') $errors['emel'] = 'Emel wajib diisi';
elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) $errors['emel'] = 'Format emel tidak sah';

if (!in_array($kaedah, ['session', 'cookies', 'mysql'], true)) $errors['nama'] = 'Kaedah simpan tidak sah';

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $data;
    header("Location: index.php");
    exit;
}

// ---------- Simpan ikut butang yang ditekan ----------
switch ($kaedah) {

    case 'session':
        $_SESSION['data'] = $data;                                  // hilang selepas tutup browser
        break;

    case 'cookies':
        setcookie('data', json_encode($data), time() + 60, '/');   // tamat selepas 60 saat
        break;

    case 'mysql':
        try {
            $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS permohonan_db");
            $pdo->exec("USE permohonan_db");
            $pdo->exec("CREATE TABLE IF NOT EXISTS permohonan (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama VARCHAR(100) NOT NULL,
                telefon VARCHAR(20) NOT NULL,
                emel VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            $stmt = $pdo->prepare("INSERT INTO permohonan (nama, telefon, emel) VALUES (:nama, :telefon, :emel)");
            $stmt->execute($data);
        } catch (PDOException $e) {
            $_SESSION['errors'] = ['nama' => 'Ralat MySQL: ' . $e->getMessage()];
            $_SESSION['old']    = $data;
            header("Location: index.php");
            exit;
        }
        break;
}

$_SESSION['kaedah'] = $kaedah;
$_SESSION['flash']  = 'Data berjaya disimpan menggunakan ' . strtoupper($kaedah);
header("Location: index.php");
exit;