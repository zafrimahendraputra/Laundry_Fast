<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilihan Layanan Laundry - Laundry Fast</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="../assets/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <nav  id="navbar">
        <div class="navbar">
            <div class="logo"><a href=''>LaundryFast</a></div>
            <div class="navbar">
                <ul>
                    <li><a href="index.php"><strong>HOME</strong></a></li>
                    <li><a href="user_admin.php"><strong>USER</strong></a></li>
                    <li><a href="layanan_admin.php"><strong>LAYANAN</strong></a></li>
                    <li><a href="kategori_admin.php"><strong>KATEGORI</strong></a></li>
                    <li><a href="voucher_admin.php"><strong>VOUCHER</strong></a></li>
                    <li><a href="order_admin.php"><strong>ORDER</strong></a></li>
                    <li><a href="alamat_admin.php"><strong>ALAMAT</strong></a></li>
                </ul>
            </div>
        </div>
    </nav>
</head>
<body>

<header>
<section class="content">
  <div class="row">

    <!-- Penjualan Hari Ini -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-red">
        <div class="inner">
          <?php 
          $tanggal = date('Y-m-d');
          $penjualan = mysqli_query($conn, "SELECT SUM(od.total_harga) AS total_harga 
              FROM `order` od
              JOIN `riwayat_pesanan` rp ON od.order_id = rp.order_detail
              WHERE rp.status_pesanan = 'Selesai' AND od.order_tanggal = '$tanggal'");
          $p = mysqli_fetch_assoc($penjualan);
          ?>
          <h4 style="font-weight: bolder">
            <?php echo "Rp. ".number_format($p['total_harga'])." ,-" ?>
          </h4>
          <p>Penjualan Hari Ini</p>
        </div>
        <div class="icon">
          <i class="ion ion-stats-bars"></i>
        </div>
      </div>
    </div>

    <!-- Penjualan Bulan Ini -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-blue">
        <div class="inner">
          <?php 
          $bulan = date('m');
          $penjualan = mysqli_query($conn, "SELECT SUM(od.total_harga) AS total 
              FROM `order` od
              JOIN `riwayat_pesanan` rp ON od.order_id = rp.order_detail
              WHERE rp.status_pesanan = 'Selesai' AND MONTH(od.order_tanggal) = '$bulan'");
          $p = mysqli_fetch_assoc($penjualan);
          ?>
          <h4 style="font-weight: bolder">
            <?php echo "Rp. ".number_format($p['total'])." ,-" ?>
          </h4>
          <p>Penjualan Bulan Ini</p>
        </div>
        <div class="icon">
          <i class="ion ion-stats-bars"></i>
        </div>
      </div>
    </div>

    <!-- Penjualan Tahun Ini -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-yellow">
        <div class="inner">
          <?php 
          $bulan = date('m');
          $penjualan = mysqli_query($conn, "SELECT SUM(od.total_harga) AS total 
              FROM `order` od
              JOIN `riwayat_pesanan` rp ON od.order_id = rp.order_detail
              WHERE rp.status_pesanan = 'Selesai' AND MONTH(od.order_tanggal) = '$bulan'");
          $p = mysqli_fetch_assoc($penjualan);
          ?>
          <h4 style="font-weight: bolder">
            <?php echo "Rp. ".number_format($p['total'])." ,-" ?>
          </h4>
          <p>Penjualan Tahun Ini</p>
        </div>
        <div class="icon">
          <i class="ion ion-stats-bars"></i>
        </div>
      </div>
    </div>

    <!-- Total Seluruh Penjualan -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-green">
        <div class="inner">
          <?php 
          $penjualan = mysqli_query($conn, "SELECT SUM(od.total_harga) AS total 
              FROM `order` od
              JOIN `riwayat_pesanan` rp ON od.order_id = rp.order_detail
              WHERE rp.status_pesanan = 'Selesai'");
          $p = mysqli_fetch_assoc($penjualan);
          ?>
          <h4 style="font-weight: bolder">
            <?php echo "Rp. ".number_format($p['total'])." ,-" ?>
          </h4>
          <p>Total Seluruh Penjualan</p>
        </div>
        <div class="icon">
          <i class="ion ion-stats-bars"></i>
        </div>
      </div>
    </div>

  </div>

   <!-- Data Statistik Lainnya -->
   <div class="row">

<?php 
$data = [
  ['title' => 'Jumlah Layanan', 'query' => "SELECT * FROM layanan", 'color' => 'bg-purple'],
  ['title' => 'Jumlah Kategori Layanan', 'query' => "SELECT * FROM kategori", 'color' => 'bg-purple'],
  ['title' => 'Jumlah Users', 'query' => "SELECT * FROM users", 'color' => 'bg-purple'],
  ['title' => 'Jumlah Voucher', 'query' => "SELECT * FROM voucher", 'color' => 'bg-purple'],
  ['title' => 'Jumlah Order', 'query' => "SELECT * FROM riwayat_pesanan", 'color' => 'bg-purple'],
  ['title' => 'Jumlah Alamat', 'query' => "SELECT * FROM lokasi", 'color' => 'bg-purple'],
];

foreach ($data as $d) {
  $result = mysqli_query($conn, $d['query']);
  $count = mysqli_num_rows($result);
?>
  <div class="col-lg-2 col-xs-6">
    <div class="small-box <?php echo $d['color']; ?>">
      <div class="inner">
        <h4 style="font-weight: bolder"><?php echo $count; ?></h4>
        <p><?php echo $d['title']; ?></p>
      </div>
      <div class="icon">
        <i class="ion ion-stats-bars"></i>
      </div>
    </div>
  </div>
<?php } ?>

</div>


  <!-- Grafik Penjualan -->
  <div class="row">

    <!-- Grafik Penjualan Perhari -->
    <section class="col-lg-6">
      <div class="nav-tabs-custom">
        <ul class="nav nav-tabs pull-right">
          <li class="active"><a href="#tab1" data-toggle="tab">Perhari</a></li>
          <li class="pull-left header">Grafik Penjualan Perhari</li>
        </ul>
        <div class="tab-content" style="padding: 20px">
          <div class="chart tab-pane active" id="tab1">
            <canvas id="grafik2" style="position: relative; height: 300px;"></canvas>
          </div>
        </div>
      </div>
    </section>

    <!-- Grafik Penjualan Perbulan -->
    <section class="col-lg-6">
      <div class="nav-tabs-custom">
        <ul class="nav nav-tabs pull-right">
          <li class="active"><a href="#tab1" data-toggle="tab">Perbulan</a></li>
          <li class="pull-left header">Grafik Penjualan Perbulan</li>
        </ul>
        <div class="tab-content" style="padding: 20px">
          <div class="chart tab-pane active" id="tab1">
            <canvas id="grafik1" style="position: relative; height: 300px;"></canvas>
          </div>
        </div>
      </div>
    </section>

  </div>
</section>

</header>
<footer>
    <p>&copy; 2024 Laundry Fast. All Rights Reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data untuk grafik per bulan
const ctx1 = document.getElementById('grafik1').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
        datasets: [{
            label: 'Penjualan',
            backgroundColor: 'rgba(51, 240, 113, 0.61)',
            borderColor: 'rgba(11, 246, 88, 0.61)',
            data: [
                <?php
                for ($bulan = 1; $bulan <= 12; $bulan++) {
                    $thn_ini = date('Y');
                    $penjualan = mysqli_query($conn, "
                    SELECT SUM(od.total_harga) AS total 
                    FROM `order` od
                    JOIN `riwayat_pesanan` rp ON od.order_id = rp.order_detail
                    WHERE MONTH(od.order_tanggal) = '$bulan' 
                      AND YEAR(od.order_tanggal) = '$thn_ini' 
                      AND rp.status_pesanan = 'Selesai'
                ");
                    $p = mysqli_fetch_assoc($penjualan);
                    echo $p['total'] ? $p['total'] . "," : "0,";
                }
                ?>
            ]
        }]
    }
});

// Data untuk grafik per hari
const ctx2 = document.getElementById('grafik2').getContext('2d');
new Chart(ctx2, {
    type: 'line',
    data: {
        labels: [
            <?php
            $dateBegin = strtotime("first day of this month");
            $dateEnd = strtotime("last day of this month");
            $awal = date("Y/m/d", $dateBegin);
            $akhir = date("Y/m/d", $dateEnd);
            $arsip = mysqli_query($conn, "SELECT DISTINCT order_tanggal FROM `order` WHERE date(order_tanggal) >= '$awal' AND date(order_tanggal) <= '$akhir' ORDER BY date(order_tanggal) ASC");
            while ($p = mysqli_fetch_array($arsip)) {
                echo '"' . date('d/m/Y', strtotime($p['order_tanggal'])) . '",';
            }
            ?>
        ],
        datasets: [{
            label: 'Penjualan',
            backgroundColor: 'rgba(51, 240, 113, 0.61)',
            borderColor: 'rgba(11, 246, 88, 0.61)',
            fill: false,
            data: [
                <?php
                $arsip = mysqli_query($conn, "SELECT DISTINCT order_tanggal FROM `order` WHERE date(order_tanggal) >= '$awal' AND date(order_tanggal) <= '$akhir' ORDER BY date(order_tanggal) ASC");
                while ($p = mysqli_fetch_array($arsip)) {
                    $tgl = date('Y/m/d', strtotime($p['order_tanggal']));
                    $penjualan = mysqli_query($conn, "
                    SELECT SUM(od.total_harga) AS total 
                    FROM `order` od
                    JOIN `riwayat_pesanan` rp ON od.order_id = rp.order_detail
                    WHERE DATE(od.order_tanggal) = '$tgl' 
                      AND rp.status_pesanan = 'Selesai'
                ");
                    $p = mysqli_fetch_assoc($penjualan);
                    echo $p['total'] ? $p['total'] . "," : "0,";
                }
                ?>
            ]
        }]
    }
});
</script>
</html>
