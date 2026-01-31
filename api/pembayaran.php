<?php
include("../config/koneksi.php");

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman - 1) * $batas : 0;

$data_awal = mysqli_query($koneksi, "SELECT id_pembayaran FROM pembayaran");
$jumlah_data = mysqli_num_rows($data_awal);
$total_halaman = ceil($jumlah_data / $batas);

$query = mysqli_query($koneksi, "
      select 
      p.id_pembayaran,
      p.id_pesanan,
      m.id_metode,
      m.Nama_metode,
      p.tgl_bayar,
      p.jumlah_bayar

      FROM pembayaran as p
      join metode_pembayaran as m on m.id_metode = p.id_metode
      ORDER BY id_pesanan ASC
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
              <h2 class="fw-bold text-dark mb-1">data pembayaran</h2>
              <p class="text-muted mb-0">kelola status dan rincian transaksi anda secara real-time</p>
            </div>
            <a href="../utility/tambah_pembayaran.php" class="btn btn-primary btn-lg shadow-sm px-4">
              <i class="fas fa-plus-circle me-2"></i>tambah pembayaran
            </a>
          </div>

          <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr class="text-secondary small text-uppercase">
                      <th class="ps-4 py-3">no</th>
                      <th>id pembayaran</th>
                      <th>id pesanan</th>
                      <th>id metode</th>
                      <th>metode pembayaran</th>
                      <th>tgl bayar</th>
                      <th>jumlah bayar</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while ($data = mysqli_fetch_array($query)): ?>
                      <tr>
                        <td class="ps-4"><?php echo $no++; ?></td>
                        <td><?php echo $data['id_pembayaran']; ?></td>
                        <td><?php echo $data['id_pesanan']; ?></td>
                        <td><?php echo $data['id_metode']; ?></td>
                        <td><?php echo $data['Nama_metode']; ?></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-3 text-primary">
                              <i class="far fa-calendar-alt fa-fw"></i>
                            </div>
                            <div>
                              <div class="fw-bold text-dark">
                                <?php echo date('d M Y', strtotime($data['tgl_bayar'])); ?>
                              </div>
                              <small class="text-muted">
                                <i class="far fa-clock me-1"></i><?php echo date('H:i', strtotime($data['tgl_bayar'])); ?> wib
                              </small>
                            </div>
                          </div>
                        </td>
                        <td>Rp <?php echo number_format($data['jumlah_bayar'], 0, ',', '.'); ?></td>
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