<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: form.php");
    exit;
}

// Ambil data & sanitize
$nama    = trim($_POST['nama_lengkap'] ?? '');
$nisn    = trim($_POST['nisn'] ?? '');
$tmpat   = trim($_POST['tempat_lahir'] ?? '');
$tgl     = trim($_POST['tanggal_lahir'] ?? '');
$jk      = trim($_POST['jenis_kelamin'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$asal    = trim($_POST['asal_sekolah'] ?? '');
$hp      = trim($_POST['no_hp'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');

$errors = [];

if ($nama === '')    $errors[] = "Nama lengkap wajib diisi.";
if ($tmpat === '')   $errors[] = "Tempat lahir wajib diisi.";
if ($tgl === '')     $errors[] = "Tanggal lahir wajib diisi.";
if ($jk === '')      $errors[] = "Jenis kelamin wajib dipilih.";
if ($alamat === '')  $errors[] = "Alamat wajib diisi.";
if ($asal === '')    $errors[] = "Asal sekolah wajib diisi.";
if (!preg_match('/^[0-9]+$/', $hp) || $hp === '') $errors[] = "Nomor HP hanya boleh angka.";
if (!in_array($jurusan, ['RPL','TKJ'])) $errors[] = "Jurusan tidak valid.";
if (!preg_match('/^[0-9]{10}$/', $nisn)) $errors[] = "NISN harus tepat 10 digit angka.";

// Cek duplikat NISN
if (empty($errors)) {
    $cek = $conn->prepare("SELECT id FROM pendaftaran WHERE nisn = ?");
    $cek->bind_param("s", $nisn);
    $cek->execute();
    $cek->store_result();
    if ($cek->num_rows > 0) {
        $errors[] = "NISN $nisn sudah terdaftar. Silakan periksa kembali.";
    }
    $cek->close();
}

if (!empty($errors)) {
    $_SESSION['error'] = implode(" ", $errors);
    header("Location: form.php");
    exit;
}

// INSERT prepared statement
$stmt = $conn->prepare(
    "INSERT INTO pendaftaran 
    (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssssssss", $nama, $nisn, $tmpat, $tgl, $jk, $alamat, $asal, $hp, $jurusan);

if ($stmt->execute()) {
    $_SESSION['hasil'] = [
        'nama'    => $nama,
        'nisn'    => $nisn,
        'jurusan' => $jurusan,
        'id'      => $stmt->insert_id
    ];
    header("Location: hasil.php");
    exit;
} else {
    $_SESSION['error'] = "Gagal menyimpan data: " . $stmt->error;
    header("Location: form.php");
}

$stmt->close();
$conn->close();
?>