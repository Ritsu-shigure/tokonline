<?php
include '../config/koneksi.php';


if (isset($_POST['tambah'])) {
  $id_pemasok = mysqli_real_escape_string($koneksi, $_POST['id_pemasok']);
  $nama_pemasok   = mysqli_real_escape_string($koneksi, $_POST['Nama_pemasok']);
  $alamat = mysqli_real_escape_string($koneksi, $_POST['Alamat']);
  $kontak = mysqli_real_escape_string($koneksi, $_POST['No_Kontak']);

  $sql = "INSERT INTO pemasok (id_pemasok, Nama_Pemasok, Alamat, No_Kontak) 
            VALUES ('$id_pemasok', '$nama_pemasok', '$alamat', '$kontak')";
  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil ditambahkan!'); window.location='../api/pemasok.php';</script>";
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
              <h4 class="mb-0">tambah pemasok baru</h4>
              <a href="../api/pemasok.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-bold">id pemasok</label>
                  <input type="text" name="id_pemasok" class="form-control" placeholder="contoh: pmk16" required>
                </div>
                <div class="col-md-8 mb-3">
                  <label class="form-label fw-bold">nama pemasok</label>
                  <input type="text" name="Nama_pemasok" class="form-control" placeholder="masukkan nama pemasok" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label fw-bold">alamat</label>
                  <textarea name="Alamat" class="form-control" rows="2" placeholder="masukkan alamat pemasok" required></textarea>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label fw-bold">no kontak</label>
                  <input type="text" name="No_Kontak" class="form-control" placeholder="masukkan no kontak pemasok" required>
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