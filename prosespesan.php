<?php
session_start();
require_once 'koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); // Jika diakses tanpa POST, kembalikan ke halaman utama
    exit();
}

// Ambil dan bersihkan input
$room_id = (int)$_POST['room_id'];
$harga_malam = (int)$_POST['harga_malam'];
$nama_pemesan = htmlspecialchars($_POST['nama_pemesan']);
$email = htmlspecialchars($_POST['email']);
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];

// 1. Validasi Tanggal dan Hitung Total Harga
$date_in = new DateTime($check_in);
$date_out = new DateTime($check_out);
$interval = $date_in->diff($date_out);
$nights = $interval->days;

if ($nights <= 0) {
    die("<div class='container mt-5 alert alert-danger'>❌ Tanggal check-out harus setelah tanggal check-in.</div>");
}

$total_harga = $nights * $harga_malam;

// 2. Simpan ke Database
$sql = "INSERT INTO bookings (room_id, nama_pemesan, email, check_in, check_out, total_harga, status) 
        VALUES (?, ?, ?, ?, ?, ?, 'pending')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issssi", $room_id, $nama_pemesan, $email, $check_in, $check_out, $total_harga);

if ($stmt->execute()) {
    $booking_id = $stmt->insert_id;
    // Redirect ke halaman sukses
    header("Location: success.php?booking_id=$booking_id");
    exit();
} else {
    // Tampilkan error jika penyimpanan gagal
    die("<div class='container mt-5 alert alert-danger'>❌ Pemesanan gagal disimpan. Error: " . $conn->error . "</div>");
}

$stmt->close();
$conn->close();
?>