<?php
include '../config/koneksi.php';

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman - 1) * $batas : 0;

$data_awal = mysqli_query($koneksi, "SELECT id_produk FROM produk");
$jumlah_data = mysqli_num_rows($data_awal);
$total_halaman = ceil($jumlah_data / $batas);

$query = mysqli_query($koneksi, "
    SELECT
      p.id_produk,
      p.Nama_Produk,
      p.Harga,
      p.Berat,
      p.Stok_Awal as Stok,

      k.nama_kategori as Kategori

      from produk as p
      join kategori as k on p.id_kategori = k.id_kategori
      ORDER BY p.id_produk ASC
      LIMIT $halaman_awal, $batas
    ");
$no = $halaman_awal + 1;

if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id_produk'])) {
  $id_produk = mysqli_real_escape_string($koneksi, $_GET['id_produk']);
  $hapus = "DELETE FROM produk WHERE id_produk='$id_produk'";

  if (mysqli_query($koneksi, $hapus)) {
    echo "<script>alert('data berhasil dihapus!'); window.location='produk.php';</script>";
  } else {
    echo "gagal: " . mysqli_error($koneksi);
  }
}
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
        <main class="container my-4">
          <section class="card p-3 mb-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="mb-0">Data Produk</h4>
              <a href="../utility/tambah_produk.php" class="btn btn-warning text-white">
                <i class="fas fa-plus me-2"></i>
                Tambah Produk
              </a>
            </div>

            <div class="table-responsive">
              <table class="table table-hover">
                <thead class="table-light">
                  <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Berat (kg)</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  while ($row = mysqli_fetch_assoc($query)) {
                  ?>
                    <tr>
                      <td><?php echo $no++; ?></td>
                      <td><?php echo htmlspecialchars($row['id_produk']); ?></td>
                      <td><?php echo htmlspecialchars($row['Nama_Produk']); ?></td>
                      <td><?php echo "Rp " . number_format($row['Harga'], 0, ',', '.'); ?></td>
                      <td><?php echo htmlspecialchars($row['Berat']); ?></td>
                      <td><?php echo htmlspecialchars($row['Stok']); ?></td>
                      <td><?php echo htmlspecialchars($row['Kategori']); ?></td>
                      <td>
                        <a href="../utility/edit_produk.php?id_produk=<?php echo $row['id_produk']; ?>" class="btn btn-sm btn-info text-white">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="?aksi=hapus&id_produk=<?php echo $row['id_produk']; ?>"
                          class="btn btn-sm btn-danger"
                          onclick="return confirm('yakin ingin menghapus data ini?')">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>

              <nav class="mt-3">
                <ul class="pagination justify-content-center">
                  <li class="page-item <?php if ($halaman <= 1) echo 'disabled'; ?>">
                    <a class="page-link" href="?halaman=<?php echo $halaman - 1; ?>">
                      <i class="fas fa-chevron-left"></i>
                    </a>
                  </li>

                  <?php for ($x = 1; $x <= $total_halaman; $x++): ?>
                    <li class="page-item <?php if ($halaman == $x) echo 'active'; ?>">
                      <a class="page-link" href="?halaman=<?php echo $x; ?>"><?php echo $x; ?></a>
                    </li>
                  <?php endfor; ?>

                  <li class="page-item <?php if ($halaman >= $total_halaman) echo 'disabled'; ?>">
                    <a class="page-link" href="?halaman=<?php echo $halaman + 1; ?>">
                      <i class="fas fa-chevron-right"></i>
                    </a>
                  </li>
                </ul>
              </nav>

            </div>
          </section>

        </main>
      </div>
      <?php include '../includes/footer.php'; ?>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>