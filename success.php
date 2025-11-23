<?php
// FILE: success.php
require_once 'koneksi.php'; 

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
$message = "Pemesanan Anda berhasil! Kami sedang memproses pesanan Anda.";

if ($booking_id > 0) {
    $message .= " Nomor Pesanan Anda: #<strong>" . $booking_id . "</strong>. Silakan tunggu konfirmasi dari Admin kami.";
} else {
    $message = "Terima kasih, pemesanan Anda berhasil diajukan.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Sukses | Ruby Crème</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /* Skema Warna: Maroon (#800000) dan Cream (#fff5e0) */
        :root { --color-primary: #800000; --color-secondary: #fff5e0; }
        body { background-color: var(--color-secondary); }
        .navbar-custom { background-color: var(--color-primary); }
        .navbar-brand { color: white !important; }
        .card-success { border: 2px solid var(--color-primary); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php"><i class="fas fa-gem me-2"></i> Ruby Crème</a>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card p-5 text-center card-success">
                <i class="fas fa-check-circle text-success mb-3" style="font-size: 4rem;"></i>
                <h1 class="text-theme">Pemesanan Berhasil!</h1>
                <p class="lead mb-4"><?php echo $message; ?></p>
                <a href="index.php" class="btn btn-theme mt-3">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white py-3 mt-5 fixed-bottom">
    <div class="container text-center"> &copy; 2025 Ruby Crème. </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>