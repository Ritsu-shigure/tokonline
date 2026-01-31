<?php
include '../config/koneksi.php';

if (isset($_GET['id_kategori'])) {
  $id = mysqli_real_escape_string($koneksi, $_GET['id_kategori']);
  $query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
  $data = mysqli_fetch_assoc($query);

  if (!$data) {
    echo "<script>alert('data tidak ditemukan!'); window.location='kategori.php';</script>";
  }
} else {
  header("Location: kategori.php");
}

if (isset($_POST['update'])) {
  $nama   = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
  $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

  $sql = "UPDATE kategori SET 
            nama_kategori='$nama', 
            deskripsi='$deskripsi'
            WHERE id_kategori='$id'";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil diperbarui!'); window.location='../api/kategori.php';</script>";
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
              <h4 class="mb-0">edit kategori: <?php echo $data['id_kategori']; ?></h4>
              <a href="../api/kategori.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">nama kategori</label>
                <input type="text" name="nama_kategori" class="form-control" value="<?php echo $data['nama_kategori']; ?>" required>
              </div>
              <div class="row">
                <div class="col-md-12 mb-3"> <label class="form-label fw-bold">deskripsi</label>
                  <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="4"
                    placeholder="masukkan deskripsi lengkap kategori..."
                    required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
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