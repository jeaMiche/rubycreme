<?php
// FILE: detail.php - Halaman Detail Hotel dan Daftar Kamar
require_once 'koneksi.php';

// 1. Ambil ID Hotel dari URL
$hotel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Jika ID Hotel tidak valid, arahkan kembali ke halaman utama
if ($hotel_id === 0) {
    header("Location: index.php");
    exit();
}

// 2. Ambil Data Detail Hotel
$sql_hotel = "SELECT nama, lokasi, deskripsi, gambar FROM hotels WHERE hotel_id = ?";
$stmt_hotel = $conn->prepare($sql_hotel);
$stmt_hotel->bind_param("i", $hotel_id);
$stmt_hotel->execute();
$result_hotel = $stmt_hotel->get_result();
$hotel = $result_hotel->fetch_assoc();
$stmt_hotel->close();

// Jika hotel tidak ditemukan, tampilkan pesan error
if (!$hotel) {
    die("<div class='container mt-5 alert alert-warning'>⚠️ Hotel tidak ditemukan di Ruby Crème.</div>");
}

// 3. Ambil Data Kamar yang Tersedia untuk Hotel Ini
$sql_rooms = "SELECT room_id, tipe_kamar, harga_malam, kapasitas FROM rooms WHERE hotel_id = ? ORDER BY harga_malam ASC";
$stmt_rooms = $conn->prepare($sql_rooms);
$stmt_rooms->bind_param("i", $hotel_id);
$stmt_rooms->execute();
$result_rooms = $stmt_rooms->get_result();

// Fungsi Helper untuk format Rupiah
function formatRupiah($angka)
{
    return 'IDR ' . number_format($angka, 0, ',', '.') . ' / malam';
}

// Persiapkan data hotel untuk ditampilkan
$hotel_name = htmlspecialchars($hotel['nama']);
$hotel_location = htmlspecialchars($hotel['lokasi']);
$hotel_description = nl2br(htmlspecialchars($hotel['deskripsi'])); // Mengubah newlines menjadi <br>
$hotel_image = empty($hotel['gambar'])
    ? 'https://via.placeholder.com/1200x400?text=Foto+Hotel'
    : 'images/hotel_photos/' . htmlspecialchars($hotel['gambar']); // Path gambar hotel
?>
<!DOCTYPE html>
<html lang="id">

<head>
       
    <meta charset="UTF-8">
       
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $hotel_name; ?> | Ruby Crème</title>
       
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
       
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <style>
        /* Skema Warna: Maroon (#800000) dan Cream (#fff5e0) */
        :root {
            --color-primary: #800000;
            /* Maroon/Ruby */
            --color-secondary: #fff5e0;
            /* Cream/Crème */
            --color-text-dark: #333333;
        }

        body {
            background-color: var(--color-secondary);
            /* Latar belakang Krem */
            color: var(--color-text-dark);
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
            /* Navbar Maroon */
        }

        .text-theme {
            color: var(--color-primary);
            /* Teks Maroon */
        }

        .navbar-brand,
        .nav-link {
            color: white !important;
        }

        .hero-image {
            width: 100%;
            height: 350px;
            /* Tinggi yang cukup besar untuk gambar hero */
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card {
            border: 1px solid #e0e0e0;
        }

        .room-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(128, 0, 0, 0.2);
            /* Shadow warna Maroon */
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm">
            <div class="container">
                    <a class="navbar-brand fw-bold fs-4" href="index.php"><i class="fas fa-gem me-2"></i> Ruby Crème</a>
            <a href="index.php" class="btn btn-outline-light btn-sm me-2">
                <i class="fas fa-angle-left me-1"></i> Kembali ke Daftar Hotel
            </a>
               
        </div>
    </nav>

    <div class="container my-5">
            <div class="row">
                    <div class="col-lg-12">
                           
                <img src="<?php echo $hotel_image; ?>" class="hero-image mb-4" alt="Foto Hotel <?php echo $hotel_name; ?>">

                            <h1 class="mb-2 text-theme"><?php echo $hotel_name; ?></h1>
                            <p class="lead mb-4 text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i> <?php echo $hotel_location; ?>
                                </p>

                <div class="card p-4 mb-4 bg-light shadow-sm">
                    <h2 class="h5 fw-bold text-theme"><i class="fas fa-info-circle me-2"></i> Tentang Hotel Ini:</h2>
                    <p class="text-muted small"><?php echo $hotel_description; ?></p>
                </div>
                           
                           
                <hr class="my-4">
                           
                            <h2 class="h3 fw-bold text-theme mb-4"><i class="fas fa-bed me-2"></i> Pilih Kamar Anda di Sini:</h2>
                           
                            <?php if ($result_rooms->num_rows > 0): ?>
                                    <?php while ($room = $result_rooms->fetch_assoc()): ?>
                                        <div class="card mb-3 shadow-sm room-card">
                                                <div class="card-body">
                                                        <div class="row align-items-center">
                                                                <div class="col-md-7">
                                                                        <h5 class="card-title fw-bold text-theme"><?php echo htmlspecialchars($room['tipe_kamar']); ?></h5>
                                                                        <p class="text-muted small">
                                                                                <i class="fas fa-users me-1"></i> Kapasitas Maks: <?php echo htmlspecialchars($room['kapasitas']); ?> Orang
                                                                            </p>
                                                                    </div>
                                                                <div class="col-md-5 text-end">
                                                                        <div class="h5 fw-bold text-success mb-2"><?php echo formatRupiah($room['harga_malam']); ?></div>
                                                                        <a href="booking.php?hotel_id=<?php echo $hotel_id; ?>&room_id=<?php echo $room['room_id']; ?>" class="btn btn-theme">
                                            Pesan Sekarang <i class="fas fa-chevron-right ms-1"></i>
                                        </a>
                                                                    </div>
                                                            </div>
                                                    </div>
                                            </div>
                                        <?php endwhile; ?>
                                <?php else: ?>
                                    <div class="alert alert-info text-center">
                                            <i class="fas fa-info-circle me-2"></i> Belum ada tipe kamar yang terdaftar untuk hotel ini.
                                        </div>
                                <?php endif; ?>
                       
            </div>
                </div>
    </div>

    <footer class="bg-dark text-white py-3 mt-5">
            <div class="container text-center">
                    &copy; 2025 Ruby Crème.
                </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php
    if (isset($stmt_rooms) && $stmt_rooms !== false) {
        $stmt_rooms->close();
    }
    $conn->close();
    ?>
</body>

</html>