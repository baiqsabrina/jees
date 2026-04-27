<?php
require 'koneksi.php';
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $nama          = $_POST['namaInput'];
    $nim           = $_POST['NIM'];

    if (!$nama || !$nim) {
        echo "<script>alert('Semua field harus diisi.'); window.location.href='bebe.php';</script>";
        exit();
    }
    $stmt = $koneksi->prepare("INSERT INTO mahasiswa (nama, nim) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama, $nim);

    if ($stmt->execute()){
        echo "<script>alert('Data berhasil disimpan.'); window.location.href='bebe.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data, seilahkan coba lagi: " . $stmt->error . "'); window.location.href='bebe.php';</script>";
    }

    $stmt->close();
} else {
    header("Location: bebe.php");
    exit();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>