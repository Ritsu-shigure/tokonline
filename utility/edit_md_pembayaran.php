<?php
include '../config/koneksi.php';

if (isset($_GET['id_metode'])) {
  $id = mysqli_real_escape_string($koneksi, $_GET['id_metode']);
  $query = mysqli_query($koneksi, "SELECT * FROM metode_pembayaran WHERE id_metode='$id'");
  $data = mysqli_fetch_assoc($query);

  if (!$data) {
    echo "<script>alert('data tidak ditemukan!'); window.location='md_pembayaran.php';</script>";
  }
} else {
  header("Location: md_pembayaran.php");
}

if (isset($_POST['update'])) {
  $nama   = mysqli_real_escape_string($koneksi, $_POST['Nama_Metode']);
  $status = mysqli_real_escape_string($koneksi, $_POST['Status_Aktif']);

  $sql = "UPDATE metode_pembayaran SET 
            Nama_Metode='$nama',
            Status_Aktif='$status'
            WHERE id_metode='$id'";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil diperbarui!'); window.location='../api/md_pembayaran.php';</script>";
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
              <h4 class="mb-0">edit metode pembayaran: <?php echo $data['id_metode']; ?></h4>
              <a href="../api/md_pembayaran.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">nama metode pembayaran</label>
                <input type="text" name="Nama_Metode" class="form-control" value="<?php echo $data['Nama_Metode']; ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">status aktif</label>
                <select name="Status_Aktif" class="form-control" required>
                  <option value="1" <?php echo ($data['Status_Aktif'] == 1) ? 'selected' : ''; ?>>aktif</option>
                  <option value="0" <?php echo ($data['Status_Aktif'] == 0) ? 'selected' : ''; ?>>non-aktif</option>
                </select>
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