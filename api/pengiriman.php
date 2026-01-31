<?php
include("../config/koneksi.php");

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman - 1) * $batas : 0;

$data_awal = mysqli_query($koneksi, "SELECT id_pengiriman FROM pengiriman");
$jumlah_data = mysqli_num_rows($data_awal);
$total_halaman = ceil($jumlah_data / $batas);

$query = mysqli_query($koneksi, "
      SELECT
      pn.id_pengiriman,
      pn.id_pesanan,
    
      kr.id_kurir,
      kr.Nama_Kurir,
    
      pn.tgl_kirim,
      pn.no_resi,
      pn.status_kirim
    
      FROM pengiriman as pn
      join kurir as kr on kr.id_kurir = pn.id_kurir
      ORDER BY id_pengiriman ASC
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
              <h2 class="fw-bold text-dark mb-1">data pengiriman</h2>
              <p class="text-muted mb-0">kelola status dan rincian transaksi anda secara real-time</p>
            </div>
            <a href="../utility/tambah_pengiriman.php" class="btn btn-primary btn-lg shadow-sm px-4">
              <i class="fas fa-plus-circle me-2"></i>tambah pengiriman
            </a>
          </div>

          <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr class="text-secondary small text-uppercase">
                      <th class="ps-4 py-3">no</th>
                      <th>id pengiriman</th>
                      <th>id pesanan</th>
                      <th>id kurir</th>
                      <th>nama kurir</th>
                      <th>tgl kirim</th>
                      <th>no resi</th>
                      <th>status kirim</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while ($data = mysqli_fetch_array($query)): ?>
                      <tr>
                        <td class="ps-4"><?php echo $no++; ?></td>
                        <td><?php echo $data['id_pengiriman']; ?></td>
                        <td><?php echo $data['id_pesanan']; ?></td>
                        <td><?php echo $data['id_kurir']; ?></td>
                        <td><?php echo $data['Nama_Kurir']; ?></td>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-2 text-primary">
                              <i class="fas fa-calendar-check fa-fw"></i>
                            </div>
                            <div class="text-nowrap">
                              <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                                <?php echo date('d M Y', strtotime($data['tgl_kirim'])); ?>
                              </div>
                            </div>
                          </div>
                        </td>

                        <td>
                          <span class="badge bg-white text-dark border px-3 py-2 fw-medium shadow-sm">
                            <i class="fas fa-receipt me-2 text-secondary"></i>
                            <?php echo !empty($data['no_resi']) ? $data['no_resi'] : '-'; ?>
                          </span>
                        </td>

                        <td>
                          <?php
                          $status = $data['status_kirim']; // mengambil data sesuai gambar
                          $badge_class = 'bg-secondary';
                          $icon = 'fa-info-circle';

                          // pemetaan warna berdasarkan status di gambar kamu
                          switch ($status) {
                            case 'Sudah Diterima':
                              $badge_class = 'bg-success';
                              $icon = 'fa-check-double';
                              break;
                            case 'Sedang Dikirim':
                              $badge_class = 'bg-primary';
                              $icon = 'fa-truck-loading';
                              break;
                            case 'Sedang Diproses':
                              $badge_class = 'bg-info text-dark';
                              $icon = 'fa-box';
                              break;
                            case 'Menunggu Pengiriman':
                              $badge_class = 'bg-warning text-dark';
                              $icon = 'fa-clock';
                              break;
                          }
                          ?>
                          <span class="badge <?php echo $badge_class; ?> px-3 py-2 rounded-pill shadow-sm" style="font-weight: 500;">
                            <i class="fas <?php echo $icon; ?> me-1"></i>
                            <?php echo $status; ?>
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