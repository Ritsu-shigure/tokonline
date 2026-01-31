<?php
include '../config/koneksi.php';


if (isset($_POST['tambah'])) {
  $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
  $nama_kategori   = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

  $sql = "INSERT INTO kategori (id_kategori, nama_kategori, deskripsi) 
            VALUES ('$id_kategori', '$nama_kategori', '$deskripsi')";
  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil ditambahkan!'); window.location='../api/kategori.php';</script>";
  } else {
    echo "error: " . mysqli_error($koneksi);
  }
}

$ambil_kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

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
              <h4 class="mb-0">tambah kategori baru</h4>
              <a href="../api/kategori.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-bold">id kategori</label>
                  <input type="text" name="id_kategori" class="form-control" placeholder="contoh: KT16" required>
                </div>
                <div class="col-md-8 mb-3">
                  <label class="form-label fw-bold">nama kategori</label>
                  <input type="text" name="nama_kategori" class="form-control" placeholder="masukkan nama kategori" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label fw-bold">deskripsi</label>
                  <textarea name="deskripsi" class="form-control" rows="2" placeholder="masukkan deskripsi kategori" required></textarea>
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