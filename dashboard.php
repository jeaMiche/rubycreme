<?php
// FILE: admin/dashboard.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require_once '../koneksi.php'; 

// 1. Logika Approve/Reject
if (isset($_GET['action']) && isset($_GET['booking_id'])) {
    $action = $_GET['action'];
    $booking_id = (int)$_GET['booking_id'];
    $new_status = ($action === 'approve') ? 'approved' : 'rejected';

    $update_sql = "UPDATE bookings SET status = ? WHERE booking_id = ?";
    $stmt_update = $conn->prepare($update_sql);
    $stmt_update->bind_param("si", $new_status, $booking_id);
    $stmt_update->execute();
    $stmt_update->close();
    
    header("Location: dashboard.php?msg=success");
    exit();
}

// 2. Ambil Semua Data Pesanan
$sql = "SELECT b.*, r.tipe_kamar, h.nama AS hotel_nama 
        FROM bookings b
        JOIN rooms r ON b.room_id = r.room_id
        JOIN hotels h ON r.hotel_id = h.hotel_id
        ORDER BY b.tanggal_pesan DESC";

$result = $conn->query($sql);

function formatRupiah($angka) { return 'IDR ' . number_format($angka, 0, ',', '.'); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Dashboard | Ruby Crème</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --color-primary: #800000; }
        .navbar-custom { background-color: var(--color-primary); }
        .text-theme { color: var(--color-primary); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="dashboard.php"><i class="fas fa-cogs me-2"></i> Admin Panel</a>
        <a href="logout.php" class="btn btn-outline-light btn-sm">
            Logout <i class="fas fa-sign-out-alt ms-1"></i>
        </a>
    </div>
</nav>
<div class="container mt-5">
    <h2 class="text-theme">Manajemen Pesanan Hotel</h2>
    <hr>
    
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
        <div class="alert alert-success">Status pesanan berhasil diperbarui!</div>
    <?php endif; ?>

    <table class="table table-bordered table-striped table-sm">
        <thead class="bg-light">
            <tr>
                <th>ID</th>
                <th>Pemesan</th>
                <th>Hotel & Kamar</th>
                <th>Check In/Out</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['booking_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_pemesan']); ?> (<?php echo htmlspecialchars($row['email']); ?>)</td>
                        <td><?php echo htmlspecialchars($row['hotel_nama']); ?> - <?php echo htmlspecialchars($row['tipe_kamar']); ?></td>
                        <td><?php echo $row['check_in']; ?> s/d <?php echo $row['check_out']; ?></td>
                        <td><?php echo formatRupiah($row['total_harga']); ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo $row['status'] === 'approved' ? 'success' : ($row['status'] === 'rejected' ? 'danger' : 'warning'); 
                            ?>"><?php echo strtoupper($row['status']); ?></span>
                        </td>
                        <td>
                            <?php if ($row['status'] === 'pending'): ?>
                                <a href="dashboard.php?action=approve&booking_id=<?php echo $row['booking_id']; ?>" class="btn btn-sm btn-success">Approve</a>
                                <a href="dashboard.php?action=reject&booking_id=<?php echo $row['booking_id']; ?>" class="btn btn-sm btn-danger">Reject</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">Tidak ada pesanan yang masuk.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php $conn->close(); ?>