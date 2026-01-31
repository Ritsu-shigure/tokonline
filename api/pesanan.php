<?php
include("../config/koneksi.php");

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman - 1) * $batas : 0;

$data_awal = mysqli_query($koneksi, "SELECT id_pesanan FROM header_pesanan");
$jumlah_data = mysqli_num_rows($data_awal);
$total_halaman = ceil($jumlah_data / $batas);

$query = mysqli_query($koneksi, "
      SELECT 
      h.id_pesanan,
      h.Tanggal_Pesanan,
      h.Total_Bayar,
      s.Nama_status,
      p.nama AS Nama_Pelanggan,
      p.alamat AS Alamat_Pelanggan,
      p.no_hp AS Nomor_HP
      FROM header_pesanan AS h
      JOIN pelanggan AS p ON h.ID_Pelanggan = p.id_pelanggan
      JOIN status_pesanan as s on h.id_status = s.id_status
      ORDER BY id_pesanan ASC
      LIMIT $halaman_awal, $batas
      ");

$no = $halaman_awal + 1;

$status_colors = [
    'selesai'                   => 'bg-success text-white',
    'telah diterima'            => 'bg-success text-white',
    'pembayaran terkonfirmasi'  => 'bg-primary text-white',
    'pesanan diproses'          => 'bg-warning text-dark',
    'sedang disiapkan'          => 'bg-warning text-dark',
    'menunggu pick-up kurir'    => 'bg-info text-dark',
    'dalam perjalanan'          => 'bg-info text-white',
    'sedang diantar kurir'      => 'bg-info text-white',
    'tiba di hub terdekat'      => 'bg-info text-white',
    'menunggu pembayaran'       => 'bg-secondary text-white',
    'pembayaran gagal'          => 'bg-danger text-white',
    'dibatalkan oleh pelanggan' => 'bg-danger text-white',
    'dibatalkan oleh penjual'   => 'bg-danger text-white',
    'barang dikembalikan'       => 'bg-dark text-white',
    'pengembalian dana'         => 'bg-dark text-white'
];
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../includes/header.php'; ?>

<body class="bg-light">
  <div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div class="content">
      <?php include '../includes/navbar.php'; ?>
      <div class="main">
        <main class="container-fluid px-4 my-5">
          
          <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">data pesanan</h2>
                <p class="text-muted mb-0">kelola status dan rincian transaksi anda secara real-time</p>
            </div>
            <a href="../utility/tambah_pesanan.php" class="btn btn-primary btn-lg shadow-sm px-4">
              <i class="fas fa-plus-circle me-2"></i>tambah pesanan
            </a>
          </div>

          <div class="card border-0 shadow-sm">
            <div class="card-body p-0"> 
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr class="text-secondary small text-uppercase">
                      <th class="ps-4 py-3">no</th>
                      <th>id pesanan</th>
                      <th>tanggal & waktu</th>
                      <th>total bayar</th>
                      <th class="text-center">status</th>
                      <th>pelanggan</th>
                      <th class="pe-4">alamat & kontak</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($query)) {
                        $raw_status = strtolower($row['Nama_status']);
                        // ambil class dari array, jika tidak ada pakai secondary
                        $bg_color = isset($status_colors[$raw_status]) ? $status_colors[$raw_status] : 'bg-secondary text-white';
                    ?>
                      <tr>
                        <td class="ps-4 text-muted"><?php echo $no++; ?></td>
                        <td><span class="fw-bold text-dark">#<?php echo htmlspecialchars($row['id_pesanan']); ?></span></td>
                        <td>
                            <div class="fw-medium"><?php echo date('d/m/Y', strtotime($row['Tanggal_Pesanan'])); ?></div>
                            <small class="text-muted"><?php echo date('H:i', strtotime($row['Tanggal_Pesanan'])); ?> wib</small>
                        </td>
                        <td class="fw-bold text-dark">
                            Rp <?php echo number_format($row['Total_Bayar'], 0, ',', '.'); ?>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill <?php echo $bg_color; ?> px-3 py-2 fw-medium" style="min-width: 150px;">
                                <?php echo htmlspecialchars($row['Nama_status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($row['Nama_Pelanggan']); ?></div>
                        </td>
                        <td class="pe-4">
                            <div class="small fw-medium text-primary"><i class="fas fa-phone-alt me-1"></i><?php echo htmlspecialchars($row['Nomor_HP']); ?></div>
                            <div class="small text-muted text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($row['Alamat_Pelanggan']); ?>">
                                <?php echo htmlspecialchars($row['Alamat_Pelanggan']); ?>
                            </div>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
            
            <div class="card-footer bg-white border-0 py-3 text-center">
              <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm justify-content-center mb-0">
                  <li class="page-item <?php if ($halaman <= 1) echo 'disabled'; ?>">
                    <a class="page-link shadow-none" href="?halaman=<?php echo $halaman - 1; ?>">kembali</a>
                  </li>
                  <?php for ($x = 1; $x <= $total_halaman; $x++): ?>
                    <li class="page-item <?php if ($halaman == $x) echo 'active'; ?>">
                      <a class="page-link shadow-none" href="?halaman=<?php echo $x; ?>"><?php echo $x; ?></a>
                    </li>
                  <?php endfor; ?>
                  <li class="page-item <?php if ($halaman >= $total_halaman) echo 'disabled'; ?>">
                    <a class="page-link shadow-none" href="?halaman=<?php echo $halaman + 1; ?>">lanjut</a>
                  </li>
                </ul>
              </nav>
            </div>
          </div>

        </main>
      </div>
      <?php include '../includes/footer.php'; ?>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>