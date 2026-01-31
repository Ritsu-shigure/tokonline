<?php
include '../config/koneksi.php';

if (isset($_GET['id_gudang'])) {
  $id = mysqli_real_escape_string($koneksi, $_GET['id_gudang']);
  $query = mysqli_query($koneksi, "SELECT * FROM gudang WHERE id_gudang='$id'");
  $data = mysqli_fetch_assoc($query);

  if (!$data) {
    echo "<script>alert('data tidak ditemukan!'); window.location='gudang.php';</script>";
  }
} else {
  header("Location: gudang.php");
}

if (isset($_POST['update'])) {
  $nama   = mysqli_real_escape_string($koneksi, $_POST['Nama_Gudang']);
  $alamat = mysqli_real_escape_string($koneksi, $_POST['Alamat']);

  $sql = "UPDATE gudang SET 
            Nama_Gudang='$nama', 
            Alamat='$alamat'
            WHERE id_gudang='$id'";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil diperbarui!'); window.location='../api/gudang.php';</script>";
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
              <h4 class="mb-0">edit gudang: <?php echo $data['id_gudang']; ?></h4>
              <a href="../api/gudang.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">nama gudang</label>
                <input type="text" name="Nama_Gudang" class="form-control" value="<?php echo $data['Nama_Gudang']; ?>" required>
              </div>
              <div class="row">
                <div class="col-md-12 mb-3"> <label class="form-label fw-bold">alamat</label>
                  <textarea
                    name="Alamat"
                    class="form-control"
                    rows="4"
                    placeholder="masukkan alamat lengkap gudang..."
                    required><?php echo htmlspecialchars($data['Alamat']); ?></textarea>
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