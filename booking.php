<?php
// pesan.php - Halaman Formulir Pemesanan
require_once 'koneksi.php';

// 1. Ambil ID Hotel dan Kamar dari URL
$hotel_id = isset($_GET['hotel_id']) ? (int)$_GET['hotel_id'] : 0;
$room_id = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;

if ($hotel_id === 0 || $room_id === 0) {
    die("<div class='container mt-5 alert alert-danger'>❌ Error: ID Hotel atau Kamar tidak valid.</div>");
}

// 2. Ambil Data Hotel dan Kamar untuk Ringkasan
$sql = "SELECT h.nama AS hotel_nama, h.lokasi, r.tipe_kamar, r.harga_malam 
        FROM hotels h
        JOIN rooms r ON h.hotel_id = r.hotel_id
        WHERE h.hotel_id = ? AND r.room_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $hotel_id, $room_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    die("<div class='container mt-5 alert alert-warning'>⚠️ Data kamar tidak ditemukan.</div>");
}

function formatRupiah($angka)
{
    return 'IDR ' . number_format($angka, 0, ',', '.');
}

$harga_per_malam = $data['harga_malam'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
       
    <meta charset="UTF-8">
       
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pesan Kamar | Ruby Crème</title>
       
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
                    <a href="detail.php?id=<?php echo $hotel_id; ?>" class="btn btn-outline-light btn-sm">
                <i class="fas fa-angle-left me-1"></i> Kembali ke Hotel
            </a>
                </div>
    </nav>

    <div class="container my-5">
            <h1 class="text-center text-theme mb-4">Konfirmasi Pemesanan</h1>

            <div class="row justify-content-center">
                    <div class="col-lg-8">
                           
                            <div class="card shadow-sm p-4 mb-4" style="background-color: white;">
                                    <h4 class="text-theme border-bottom pb-2"><i class="fas fa-clipboard-list me-2"></i> Ringkasan Anda</h4>
                                    <dl class="row mb-0 small">
                                            <dt class="col-sm-4 text-muted">Hotel:</dt>
                                            <dd class="col-sm-8 fw-bold"><?php echo htmlspecialchars($data['hotel_nama']); ?></dd>
                                            <dt class="col-sm-4 text-muted">Tipe Kamar:</dt>
                                            <dd class="col-sm-8 fw-bold"><?php echo htmlspecialchars($data['tipe_kamar']); ?></dd>
                                            <dt class="col-sm-4 text-muted">Harga per Malam:</dt>
                                            <dd class="col-sm-8 text-success fw-bold"><?php echo formatRupiah($harga_per_malam); ?></dd>
                                        </dl>
                    <div class="alert alert-info mt-3 small">
                        <i class="fas fa-info-circle me-1"></i> **Catatan:** Total harga akan dihitung berdasarkan tanggal *check-in* dan *check-out* yang Anda masukkan di bawah.
                    </div>
                               
                </div>

                            <div class="card shadow p-4" style="background-color: white;">
                                    <h4 class="text-theme border-bottom pb-2"><i class="fas fa-user-check me-2"></i> Lengkapi Detail Tamu</h4>

                                    <form action="prosespesan.php" method="POST" id="bookingForm">
                        <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                        <input type="hidden" name="harga_malam" id="hargaMalam" value="<?php echo $harga_per_malam; ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="namaPemesan" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="namaPemesan" name="nama_pemesan" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="checkIn" class="form-label">Tanggal Check-in</label>
                                <input type="date" class="form-control" id="checkIn" name="check_in" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="checkOut" class="form-label">Tanggal Check-out</label>
                                <input type="date" class="form-control" id="checkOut" name="check_out" required>
                            </div>
                        </div>

                        <div class="alert alert-success mt-3" role="alert">
                            Total Biaya untuk <span id="nightCount" class="fw-bold">0</span> malam:
                            <span class="fw-bold fs-5" id="totalHarga">IDR 0</span>
                        </div>

                                            <button type="submit" class="btn btn-theme w-100 mt-3 fs-5">
                            <i class="fas fa-calendar-check me-2"></i> Selesaikan Pemesanan
                        </button>
                                       
                    </form>
                                </div>
                        </div>
                </div>
    </div>

    <footer class="bg-dark text-white py-3 mt-5">
            <div class="container text-center">
                    &copy; 2025 Ruby Crème.
                </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkInInput = document.getElementById('checkIn');
            const checkOutInput = document.getElementById('checkOut');
            const hargaMalam = parseFloat(document.getElementById('hargaMalam').value);
            const totalHargaSpan = document.getElementById('totalHarga');
            const nightCountSpan = document.getElementById('nightCount');

            // Fungsi untuk menghitung hari dan total harga
            function calculateTotal() {
                const checkInDate = new Date(checkInInput.value);
                const checkOutDate = new Date(checkOutInput.value);

                if (checkInDate && checkOutDate && checkOutDate > checkInDate) {
                    // Hitung selisih hari (dalam milidetik)
                    const diffTime = Math.abs(checkOutDate - checkInDate);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                    const total = diffDays * hargaMalam;

                    // Format ke Rupiah
                    const formattedTotal = total.toLocaleString('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0
                    });

                    nightCountSpan.textContent = diffDays;
                    totalHargaSpan.textContent = formattedTotal;
                } else {
                    nightCountSpan.textContent = 0;
                    totalHargaSpan.textContent = 'IDR 0';
                }
            }

            // Listener untuk update tanggal dan harga
            checkInInput.addEventListener('change', function() {
                // Pastikan checkOut minimum adalah hari setelah checkIn
                const nextDay = new Date(this.value);
                nextDay.setDate(nextDay.getDate() + 1);
                checkOutInput.setAttribute('min', nextDay.toISOString().split('T')[0]);
                calculateTotal();
            });

            checkOutInput.addEventListener('change', calculateTotal);
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>