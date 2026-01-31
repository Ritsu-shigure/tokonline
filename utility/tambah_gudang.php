<?php
include '../config/koneksi.php';


if (isset($_POST['tambah'])) {
  $id_gudang = mysqli_real_escape_string($koneksi, $_POST['id_gudang']);
  $nama_gudang   = mysqli_real_escape_string($koneksi, $_POST['Nama_Gudang']);
  $alamat = mysqli_real_escape_string($koneksi, $_POST['Alamat']);

  $sql = "INSERT INTO gudang (id_gudang, Nama_Gudang, Alamat) 
            VALUES ('$id_gudang', '$nama_gudang', '$alamat')";
  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil ditambahkan!'); window.location='../api/gudang.php';</script>";
  } else {
    echo "error: " . mysqli_error($koneksi);
  }
}

$ambil_gudang = mysqli_query($koneksi, "SELECT * FROM gudang");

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
              <h4 class="mb-0">tambah gudang baru</h4>
              <a href="../api/gudang.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-bold">id gudang</label>
                  <input type="text" name="id_gudang" class="form-control" placeholder="contoh: GD16" required>
                </div>
                <div class="col-md-8 mb-3">
                  <label class="form-label fw-bold">nama gudang</label>
                  <input type="text" name="Nama_Gudang" class="form-control" placeholder="masukkan nama gudang" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label fw-bold">alamat</label>
                  <textarea name="Alamat" class="form-control" rows="2" placeholder="masukkan alamat gudang" required></textarea>
                </div>
              </div>

              <div class="mt-4">
                <button type="submit" name="tambah" class="btn btn-warning text-white w-100 fw-bold py-2">
                  <i class="fas fa-save me-2"></i> simpan gudang
                </button>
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