<?php
include("koneksi.php");

// Mulai sesi dan pastikan user_id ada
session_start();
// Cek apakah user sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}

$userId = $_SESSION['users_id'];

// Validasi parameter layanan_id
$layanan_id = isset($_GET['layanan_id']) ? intval($_GET['layanan_id']) : 0;

if ($layanan_id === 0) {
    echo "<script>alert('ID layanan tidak valid!'); window.location.href='layanan.php';</script>";
    exit();
}

// Ambil detail layanan dari tabel `layanan`
$query = "SELECT * FROM layanan WHERE layanan_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $layanan_id);
$stmt->execute();
$result = $stmt->get_result();
$layanan = $result->fetch_assoc();

$lokasi_id = isset($_GET['lokasi_id']) ? intval($_GET['lokasi_id']) : null;

// Default koneksi database $conn (ganti sesuai konfigurasi Anda)

// Ambil detail lokasi berdasarkan user_id
if ($userId > 0) {
    $query = "SELECT * FROM lokasi WHERE lokasi_user = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $lokasi = $result->fetch_assoc();
} elseif ($lokasi_id !== null) {
    // Fallback: Ambil lokasi berdasarkan lokasi_id dari parameter GET
    $query = "SELECT * FROM lokasi WHERE lokasi_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $lokasi_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $lokasi = $result->fetch_assoc();
} else {
    $lokasi = null;
}

// Ambil semua voucher dari tabel voucher
$query = "SELECT * FROM voucher";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
$vouchers = [];
while ($row = $result->fetch_assoc()) {
    $vouchers[] = $row;
}

// Jika data layanan tidak ditemukan
if (!$layanan) {
    echo "<script>alert('Layanan tidak ditemukan!'); window.location.href='layanan.php';</script>";
    exit();
}

//mengambil foto dari foto layanan
$uploadsPath = !empty($layanan['foto_layanan']) ? 'uploads/' . htmlspecialchars($layanan['foto_layanan']) : 'uploads/default.jpg';

// Ambil jumlah koin pengguna dari tabel `coin`
$query = "SELECT jumlah_coin FROM coin WHERE coin_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$userCoin = $user ? $user['jumlah_coin'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Laundry Fast</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/payment.css">
</head>
<body>
    <div class="checkout-container">
        <div class="kembali">
            <a href="layanan.php" class="icon_kembali">
                <i class="fa-solid fa-backward"></i>
            </a> 
        </div>
        <div class="product-details">
            <div class="product-info-container">
                <a target="_blank" href="<?php echo $uploadsPath; ?>">
                    <img class="product-uploads" src="<?php echo $uploadsPath; ?>" alt="Foto Layanan">
                </a>
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($layanan['nama_layanan']); ?></h3>
                    <p>Keterangan: <?php echo htmlspecialchars($layanan['keterangan']); ?></p>
                    <p>Harga: <span class="price">Rp<?php echo number_format($layanan['harga'], 0, ',', '.'); ?></span></p>
                </div>
            </div>
        </div>        

        <form action="order_proses.php" method="POST">
            <input type="hidden" name="layanan_id" value="<?php echo htmlspecialchars($layanan_id); ?>">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($userId); ?>">
            <input type="hidden" name="total_harga" id="total-harga-input" value="<?php echo htmlspecialchars($layanan['harga']); ?>">

            <div class="location">
                <h3><i class="fas fa-map-marker-alt"></i> Lokasi Pengiriman</h3>
                <?php if ($lokasi): ?>
                    <p><?php echo htmlspecialchars($lokasi['jalan']); ?> <?php echo htmlspecialchars($lokasi['desa']); ?> <?php echo htmlspecialchars($lokasi['kecamatan']); ?> <?php echo htmlspecialchars($lokasi['kabupaten']); ?> <?php echo htmlspecialchars($lokasi['kode_pos']); ?></p>
                <?php else: ?>
                    <p>Lokasi tidak tersedia.</p>
                <?php endif; ?>
            </div>

            <div class="location">
                <h3><i class="fas fa-weight"></i> Berat Laundry (kg)</h3>
                <input type="number" id="weight-input" name="weight" value="1" min="1" onchange="updateTotal()">
            </div>

            <div class="voucher">
                <h3><i class="fas fa-ticket-alt"></i> Voucher</h3>
                <select name="voucher" id="voucher-select">
                    <option value="none">---</option>
                    <?php if (!empty($vouchers)): ?>
                        <?php foreach ($vouchers as $voucher): ?>
                            <option value="<?php echo htmlspecialchars($voucher['voucher_id']); ?>" 
                                    data-discount="<?php echo htmlspecialchars($voucher['diskon']); ?>">
                                <?php echo htmlspecialchars($voucher['deskripsi']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="none" disabled>Voucher tidak tersedia</option>
                    <?php endif; ?>
                </select>
                <input type="hidden" id="voucher-discount" name="voucher_discount" value="0">
            </div>

            <div class="coins">
                <h3><i class="fas fa-coins"></i> Tukarkan Koin</h3>
                <label class="switch">
                    <input type="checkbox" id="use-coins-checkbox" onchange="updateTotal()">
                    <span class="slider round"></span>
                </label>
                <p>Koin Anda: <strong id="user-coins"><?php echo $userCoin; ?></strong></p>
                <input type="hidden" name="use_coins" value="0">
            </div>

            <div class="payment-method">
                <h3><i class="fas fa-credit-card"></i> Metode Pembayaran</h3>
                <select name="payment" id="payment-select">
                    <option value="cod">COD (Bayar di Tempat)</option>
                    <option value="gateway">Payment Gateway</option>
                </select>
            </div>

            <div class="total-payment">
                <div class="total">
                    <p><strong>Harga Laundry</strong></p>
                    <p><strong class="total-harga">Rp<?php echo number_format($layanan['harga'], 0, ',', '.'); ?></strong></p>
                </div>
            </div>

            <div class="total-payment">
                <div class="total">
                    <p><strong>Diskon Koin</strong></p>
                    <p>
                        <strong class="total-coin">
                            <span class="coin-discount">-Rp<span id="coin-deduction">0</span></span>
                        </strong>
                    </p>
                </div>
            </div>

            <div class="total-payment">
                <div class="total">
                    <p><strong>Total Pembayaran</strong></p>
                    <p><strong class="total-price">Rp<?php echo number_format($layanan['harga'], 0, ',', '.'); ?></strong></p>
                </div>
            </div>

            <div class="checkout-btn">
                <button type="submit" name="checkout">Checkout</button>
            </div>
        </form>
    </div>

    <script>
        function updateTotal() {
            const useCoinsCheckbox = document.getElementById("use-coins-checkbox");
            const coinDeductionSpan = document.getElementById("coin-deduction");
            const userCoins = parseInt(document.getElementById("user-coins").innerText);
            const basePrice = <?php echo $layanan['harga']; ?>; // Harga dasar per kg
            const voucherSelect = document.getElementById("voucher-select");
            const voucherDiscountInput = document.getElementById("voucher-discount");
            const totalPriceElement = document.querySelector(".total-price");
            const totalPriceInput = document.getElementById("total-harga-input");
            const weightInput = document.getElementById("weight-input");

            // Ambil nilai berat
            const weight = parseInt(weightInput.value) || 1;

            // Hitung harga berdasarkan berat
            const laundryPrice = basePrice * weight;

            // Ambil persentase diskon dari voucher
            const selectedVoucher = voucherSelect.options[voucherSelect.selectedIndex];
            const discountPercentage = parseFloat(selectedVoucher.getAttribute("data-discount")) || 0;

            // Hitung diskon
            const voucherDiscount = (discountPercentage / 100) * laundryPrice;
            voucherDiscountInput.value = voucherDiscount.toFixed(2); // Simpan diskon ke input hidden

            // Hitung pengurangan koin
            let coinDeduction = 0;
            if (useCoinsCheckbox.checked) {
                coinDeduction = Math.min(userCoins, laundryPrice - voucherDiscount);
            }

            // Hitung total harga akhir
            const totalPrice = laundryPrice - voucherDiscount - coinDeduction;

            // Perbarui UI
            coinDeductionSpan.innerText = coinDeduction.toLocaleString();
            totalPriceElement.innerText = "Rp" + totalPrice.toLocaleString();
            totalPriceInput.value = totalPrice;
            document.querySelector("input[name='use_coins']").value = useCoinsCheckbox.checked ? coinDeduction : 0;
        }

        // Trigger updateTotal ketika berat berubah
        document.getElementById("voucher-select").addEventListener("change", updateTotal);
        document.getElementById("weight-input").addEventListener("change", updateTotal);
    </script>
</body>
</html>
