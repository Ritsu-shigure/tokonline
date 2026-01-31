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
      d.id_produk, 
      d.kuantitas
      FROM header_pesanan h
      JOIN detail_pesanan d ON h.id_pesanan = d.id_pesanan
      ORDER BY h.Tanggal_Pesanan DESC, h.id_pesanan ASC
      LIMIT $halaman_awal, $batas
      ");

$no = $halaman_awal + 1;

?>

<!DOCTYPE html>
<html lang="en">
<?php include '../includes/header.php'; ?>

<body>
  <div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div class="content">
      <?php include '../includes/navbar.php'; ?>
      <div class="main">
        <main class="container-fluid px-4 my-5">

          <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
              <h2 class="fw-bold text-dark mb-1">laporan penjualan</h2>
              <p class="text-muted mb-0">kelola status dan rincian transaksi anda secara real-time</p>
            </div>
          </div>

          <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr class="text-secondary small text-uppercase">
                      <th class="ps-4 py-3">no</th>
                      <th>id pesanan</th>
                      <th>tanggal pesanan</th>
                      <th>total bayar</th>
                      <th>id produk</th>
                      <th>kuantitas</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while ($data = mysqli_fetch_array($query)): ?>
                      <tr>
                        <td class="ps-4"><?php echo $no++; ?></td>
                        <td><?php echo $data['id_pesanan']; ?></td>
                        <td><?php echo $data['Tanggal_Pesanan']; ?></td>
                        <td>Rp <?php echo number_format($data['Total_Bayar'], 0, ',', '.'); ?></td>
                        <td><?php echo $data['id_produk']; ?></td>
                        <td><?php echo $data['kuantitas']; ?></td>
                      </tr>
                    <?php endwhile; ?>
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