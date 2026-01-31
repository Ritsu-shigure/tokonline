<?php
include '../config/koneksi.php';

if (isset($_GET['id_pelanggan'])) {
  $id = mysqli_real_escape_string($koneksi, $_GET['id_pelanggan']);
  $query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
  $data = mysqli_fetch_assoc($query);

  // jika data tidak ditemukan
  if (!$data) {
    echo "<script>alert('data tidak ditemukan!'); window.location='pelanggan.php';</script>";
  }
} else {
  header("Location: pelanggan.php");
}

if (isset($_POST['update'])) {
  $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
  $no_hp  = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

  $sql = "UPDATE pelanggan SET 
            nama='$nama', 
            alamat='$alamat', 
            no_hp='$no_hp'
            WHERE id_pelanggan='$id'";


  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil diperbarui!'); window.location='../api/pelanggan.php';</script>";
  } else {
    echo "error: " . mysqli_error($koneksi);
  }
}

$ambil_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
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
              <h4 class="mb-0">edit pelanggan: <?php echo $data['id_pelanggan']; ?></h4>
              <a href="../api/pelanggan.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">nama pelanggan</label>
                <input type="text" name="nama" class="form-control" value="<?php echo $data['nama']; ?>" required>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">alamat</label>
                  <input type="text" name="alamat" class="form-control" value="<?php echo $data['alamat']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">no hp</label>
                  <input type="text" name="no_hp" class="form-control" value="<?php echo $data['no_hp']; ?>" required>
                </div>
              </div>
              <div class="mt-3">
                <button type="submit" name="update" class="btn btn-warning text-white w-100">simpan perubahan</button>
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