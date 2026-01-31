<?php
include("../config/koneksi.php");


$pesanan = mysqli_query($koneksi, "
    SELECT h.id_pesanan, h.Total_Bayar 
    FROM header_pesanan h
    LEFT JOIN pembayaran p ON h.id_pesanan = p.id_pesanan
    WHERE p.id_pesanan IS NULL
    ORDER BY h.id_pesanan DESC
");
$metode  = mysqli_query($koneksi, "SELECT id_metode, Nama_metode FROM metode_pembayaran ORDER BY Nama_metode ASC");

if (isset($_POST['simpan'])) {
  $id_pembayaran = $_POST['id_pembayaran'];
  $id_pesanan    = $_POST['id_pesanan'];
  $id_metode     = $_POST['id_metode'];
  $tgl_bayar     = $_POST['tgl_bayar'];
  $jumlah_bayar  = $_POST['jumlah_bayar'];

  $cek = mysqli_query($koneksi, "SELECT id_pesanan FROM pembayaran WHERE id_pesanan = '$id_pesanan'");

  if (mysqli_num_rows($cek) > 0) {
    echo "<script>
                alert('error: pesanan $id_pesanan sudah memiliki data pembayaran! gunakan pesanan lain.');
                window.history.back();
              </script>";
  } else {
    $insert = mysqli_query($koneksi, "INSERT INTO pembayaran (id_pembayaran, id_pesanan, id_metode, tgl_bayar, jumlah_bayar) 
                                          VALUES ('$id_pembayaran', '$id_pesanan', '$id_metode', '$tgl_bayar', '$jumlah_bayar')");

    if ($insert) {
      echo "<script>
                    alert('data pembayaran berhasil disimpan!');
                    window.location.href='../api/pembayaran.php'; 
                  </script>";
    } else {
      echo "<script>alert('gagal menyimpan: " . mysqli_error($koneksi) . "');</script>";
    }
  }
}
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
        <main class="container py-5">

          <div class="row justify-content-center">
            <div class="col-lg-7">

              <div class="d-flex align-items-center mb-4">
                <a href="../api/pembayaran.php" class="btn btn-outline-secondary btn-sm rounded-circle me-3">
                  <i class="fas fa-arrow-left"></i>
                </a>
                <h3 class="fw-bold mb-0">tambah transaksi pembayaran</h3>
              </div>

              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                  <form action="" method="POST">

                    <div class="row g-4">
                      <div class="col-md-12">
                        <label class="form-label fw-semibold">id pembayaran</label>
                        <input type="text" name="id_pembayaran" class="form-control" placeholder="contoh: PMB51" required>
                      </div>

                      <div class="col-md-12">
                        <label class="form-label fw-semibold">pilih id pesanan</label>
                        <select name="id_pesanan" class="form-select" required>
                          <option value="" disabled selected>-- pilih pesanan --</option>
                          <?php while ($p = mysqli_fetch_assoc($pesanan)): ?>
                            <option value="<?= $p['id_pesanan']; ?>">
                              <?= $p['id_pesanan']; ?> (total tagihan: Rp <?= number_format($p['Total_Bayar'], 0, ',', '.'); ?>)
                            </option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-12">
                        <label class="form-label fw-semibold">metode pembayaran</label>
                        <select name="id_metode" class="form-select" required>
                          <option value="" disabled selected>-- pilih metode --</option>
                          <?php while ($m = mysqli_fetch_assoc($metode)): ?>
                            <option value="<?= $m['id_metode']; ?>"><?= $m['Nama_metode']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">tanggal & waktu bayar</label>
                        <input type="datetime-local" name="tgl_bayar" class="form-control" value="<?= date('Y-m-d\TH:i'); ?>" required>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">jumlah yang dibayar (rp)</label>
                        <input type="number" name="jumlah_bayar" class="form-control" placeholder="0" required>
                      </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                      <button type="reset" class="btn btn-light px-4 border">reset</button>
                      <button type="submit" name="simpan" class="btn btn-primary px-5 shadow-sm">simpan pembayaran</button>
                    </div>

                  </form>
                </div>
              </div>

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