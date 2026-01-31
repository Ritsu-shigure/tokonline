<?php
include("../config/koneksi.php");

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman - 1) * $batas : 0;

$data_awal = mysqli_query($koneksi, "SELECT id_terima FROM penerimaan_stok");
$jumlah_data = mysqli_num_rows($data_awal);
$total_halaman = ceil($jumlah_data / $batas);

$query = mysqli_query($koneksi, "
      SELECT
      ps.id_terima,
    
      pk.id_pemasok,
      pk.Nama_Pemasok,
    
      pr.id_produk,
      pr.Nama_Produk,
    
      g.id_gudang,
      g.Nama_gudang,
    
      ps.tgl_terima,
      ps.kuantitas_terima
    
      from  penerimaan_stok as ps
      join pemasok as pk on pk.id_pemasok = ps.id_pemasok
      join produk as pr on pr.id_produk = ps.id_produk
      JOIN gudang as g on g.id_gudang = ps.id_gudang
      ORDER BY id_terima ASC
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
              <h2 class="fw-bold text-dark mb-1">data penerimaan stok</h2>
              <p class="text-muted mb-0">kelola status dan rincian transaksi anda secara real-time</p>
            </div>
            <a href="../utility/tambah_penerimaan_stok.php" class="btn btn-primary btn-lg shadow-sm px-4">
              <i class="fas fa-plus-circle me-2"></i>tambah penerimaan stok
            </a>
          </div>

          <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr class="text-secondary small text-uppercase">
                      <th class="ps-4 py-3">no</th>
                      <th>id terima</th>
                      <th>pemasok</th>
                      <th>produk</th>
                      <th>lokasi gudang</th>
                      <th>tgl terima</th>
                      <th>jumlah</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while ($data = mysqli_fetch_array($query)): ?>
                      <tr>
                        <td class="ps-4 text-muted small"><?php echo $no++; ?></td>

                        <td>
                          <span class="fw-bold text-primary"><?php echo $data['id_terima']; ?></span>
                        </td>

                        <td>
                          <div class="fw-bold text-dark"><?php echo $data['Nama_Pemasok']; ?></div>
                          <small class="text-muted"><?php echo $data['id_pemasok']; ?></small>
                        </td>

                        <td>
                          <div class="fw-bold text-dark"><?php echo $data['Nama_Produk']; ?></div>
                          <small class="text-secondary"><?php echo $data['id_produk']; ?></small>
                        </td>

                        <td>
                          <div class="d-flex align-items-center">
                            <i class="fas fa-warehouse me-2 text-secondary small"></i>
                            <div>
                              <div class="text-dark fw-medium" style="font-size: 0.9rem;"><?php echo $data['Nama_gudang']; ?></div>
                              <code class="x-small text-muted" style="font-size: 0.7rem;"><?php echo $data['id_gudang']; ?></code>
                            </div>
                          </div>
                        </td>

                        <td>
                          <div class="text-dark fw-medium">
                            <i class="far fa-calendar-alt me-1 text-primary"></i>
                            <?php echo date('d M Y', strtotime($data['tgl_terima'])); ?>
                          </div>
                        </td>

                        <td>
                          <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="fas fa-boxes me-1 text-primary"></i>
                            <?php echo number_format($data['kuantitas_terima'], 0, ',', '.'); ?>
                            <small class="text-muted ms-1">item</small>
                          </span>
                        </td>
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