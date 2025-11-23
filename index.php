<?php
// FILE: index.php
require_once 'koneksi.php';

$sql = "SELECT hotel_id, nama, lokasi, harga_mulai, gambar FROM hotels ORDER BY harga_mulai ASC";
$result = $conn->query($sql);

function formatRupiah($angka)
{
    if ($angka === null) return 'N/A';
    return 'IDR ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
       
    <meta charset="UTF-8">
       
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ruby Crème - Eksklusif Stays</title>
       
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
       
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <style>
        /* Skema Warna: Maroon (#800000) dan Cream (#fff5e0) */
        :root {
            --color-primary: #800000;
            --color-secondary: #fff5e0;
        }

        body {
            background-color: var(--color-secondary);
        }

        .hotel-card-img {
            height: 200px;
            object-fit: cover;
        }

        .btn-theme {
            background-color: var(--color-primary);
            border: none;
            color: white;
            font-weight: 700;
        }

        .btn-theme:hover {
            background-color: #6a0000;
            color: white;
        }

        .navbar-custom {
            background-color: var(--color-primary);
        }

        .text-theme {
            color: var(--color-primary);
        }

        .navbar-brand,
        .nav-link {
            color: white !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm">
            <div class="container">
                    <a class="navbar-brand fw-bold fs-4" href="index.php"><i class="fas fa-gem me-2"></i> Ruby Crème</a>
                    <a href="admin/dashboard.php" class="btn btn-outline-light btn-sm"><i class="fas fa-user-shield me-1"></i> Admin Area</a>
                </div>
    </nav>

    <div class="container my-5">
            <h1 class="mb-4 text-center text-theme">Selamat Datang di Ruby Crème!</h1>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    <?php if ($result->num_rows > 0): ?>
                            <?php while ($hotel = $result->fetch_assoc()):
                                $image_src = empty($hotel['gambar']) ? 'https://via.placeholder.com/600x400?text=Ruby+Creme' : 'images/hotel_photos/' . htmlspecialchars($hotel['gambar']);
                                 ?>
                                <div class="col">
                                        <div class="card h-100 shadow-sm">
                                                <img src="<?php echo $image_src; ?>" class="card-img-top hotel-card-img" alt="Foto Hotel <?php echo htmlspecialchars($hotel['nama']); ?>">
                                                <div class="card-body d-flex flex-column">
                                                        <h5 class="card-title fw-bold text-theme"><?php echo htmlspecialchars($hotel['nama']); ?></h5>
                                                        <p class="card-text text-muted small"><i class="fas fa-map-marker-alt me-1"></i> <?php echo htmlspecialchars($hotel['lokasi']); ?></p>
                                                        <p class="mt-auto">Mulai dari: <span class="fw-bold text-success"><?php echo formatRupiah($hotel['harga_mulai']); ?></span></p>
                                                        <a href="detail.php?id=<?php echo $hotel['hotel_id']; ?>" class="btn btn-theme w-100 mt-2">
                                                                Lihat Kamar <i class="fas fa-arrow-circle-right ms-1"></i>
                                                            </a>
                                                    </div>
                                            </div>
                                    </div>
                                <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12">
                    <div class="alert alert-warning text-center">Belum ada hotel yang terdaftar.</div>
                </div>
                        <?php endif; ?>
                </div>
    </div>

    <footer class="bg-dark text-white py-3 mt-5">
            <div class="container text-center"> &copy; 2025 Ruby Crème. </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php $conn->close(); ?>