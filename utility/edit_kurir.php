<?php
include '../config/koneksi.php';

if (isset($_GET['id_kurir'])) {
  $id = mysqli_real_escape_string($koneksi, $_GET['id_kurir']);
  $query = mysqli_query($koneksi, "SELECT * FROM kurir WHERE id_kurir='$id'");
  $data = mysqli_fetch_assoc($query);

  if (!$data) {
    echo "<script>alert('data tidak ditemukan!'); window.location='kurir.php';</script>";
  }
} else {
  header("Location: kategori.php");
}

if (isset($_POST['update'])) {
  $nama   = mysqli_real_escape_string($koneksi, $_POST['Nama_Kurir']);
  $Waktu = mysqli_real_escape_string($koneksi, $_POST['Estimasi_Waktu']);

  $sql = "UPDATE kurir SET 
            Nama_Kurir='$nama',
            Estimasi_Waktu='$Waktu'
            WHERE id_kurir='$id'";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil diperbarui!'); window.location='../api/kurir.php';</script>";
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
              <h4 class="mb-0">edit kurir: <?php echo $data['id_kurir']; ?></h4>
              <a href="../api/kurir.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">nama kurir</label>
                <input type="text" name="Nama_Kurir" class="form-control" value="<?php echo $data['Nama_Kurir']; ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">estimasi waktu</label>
                <input type="text" name="Estimasi_Waktu" class="form-control" value="<?php echo $data['Estimasi_Waktu']; ?>" required>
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