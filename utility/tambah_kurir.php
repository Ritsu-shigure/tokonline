<?php
include '../config/koneksi.php';


if (isset($_POST['tambah'])) {
  $id_kurir = mysqli_real_escape_string($koneksi, $_POST['id_kurir']);
  $nama_kurir   = mysqli_real_escape_string($koneksi, $_POST['Nama_Kurir']);
  $Estimasi_Waktu = mysqli_real_escape_string($koneksi, $_POST['Estimasi_Waktu']);

  $sql = "INSERT INTO kurir (id_kurir, Nama_Kurir, Estimasi_Waktu) 
            VALUES ('$id_kurir', '$nama_kurir', '$Estimasi_Waktu')";
  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil ditambahkan!'); window.location='../api/kurir.php';</script>";
  } else {
    echo "error: " . mysqli_error($koneksi);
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
          <section class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="mb-0">tambah kurir baru</h4>
              <a href="../api/kurir.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-bold">id kurir</label>
                  <input type="text" name="id_kurir" class="form-control" placeholder="contoh: KUR16" required>
                </div>
                <div class="col-md-8 mb-3">
                  <label class="form-label fw-bold">nama kurir</label>
                  <input type="text" name="Nama_Kurir" class="form-control" placeholder="masukkan nama kurir" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label fw-bold">estimasi waktu</label>
                  <input type="text" name="Estimasi_Waktu" class="form-control" placeholder="masukkan estimasi waktu pengiriman" required>
                </div>
              </div>

              <div class="mt-4">
                <button type="submit" name="tambah" class="btn btn-warning text-white w-100 fw-bold py-2">
                  <i class="fas fa-save me-2"></i> simpan kategori
              </div>
            </form>
          </section>
        </main>
      </div>
      <?php include '../includes/footer.php'; ?>
    </div>
  </div>
</body>

</html>