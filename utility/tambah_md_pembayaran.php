<?php
include '../config/koneksi.php';


if (isset($_POST['tambah'])) {
  $id_metode = mysqli_real_escape_string($koneksi, $_POST['id_metode']);
  $nama_metode   = mysqli_real_escape_string($koneksi, $_POST['Nama_Metode']);
  $status_aktif = mysqli_real_escape_string($koneksi, $_POST['Status_Aktif']);

  $sql = "INSERT INTO metode_pembayaran (id_metode, Nama_Metode, Status_Aktif) 
            VALUES ('$id_metode', '$nama_metode', '$status_aktif')";
  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil ditambahkan!'); window.location='../api/md_pembayaran.php';</script>";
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
              <h4 class="mb-0">tambah metode pembayaran baru</h4>
              <a href="../api/md_pembayaran.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-bold">id metode pembayaran</label>
                  <input type="text" name="id_metode" class="form-control" placeholder="contoh: MP16" required>
                </div>
                <div class="col-md-8 mb-3">
                  <label class="form-label fw-bold">nama metode pembayaran</label>
                  <input type="text" name="Nama_Metode" class="form-control" placeholder="masukkan nama metode pembayaran" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label fw-bold">status aktif</label>
                  <select name="Status_Aktif" class="form-control" required>
                    <option value="1">aktif</option>
                    <option value="0">non-aktif</option>
                  </select>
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