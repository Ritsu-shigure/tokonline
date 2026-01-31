<?php
include '../config/koneksi.php';

if (isset($_GET['id_pemasok'])) {
  $id = mysqli_real_escape_string($koneksi, $_GET['id_pemasok']);
  $query = mysqli_query($koneksi, "SELECT * FROM pemasok WHERE id_pemasok='$id'");
  $data = mysqli_fetch_assoc($query);

  if (!$data) {
    echo "<script>alert('data tidak ditemukan!'); window.location='pemasok.php';</script>";
  }
} else {
  header("Location: kategori.php");
}

if (isset($_POST['update'])) {
  $nama   = mysqli_real_escape_string($koneksi, $_POST['Nama_pemasok']);
  $alamat = mysqli_real_escape_string($koneksi, $_POST['Alamat']);
  $kontak = mysqli_real_escape_string($koneksi, $_POST['NO_Kontak']);

  $sql = "UPDATE pemasok SET 
            Nama_Pemasok='$nama',
            Alamat='$alamat',
            No_Kontak='$kontak'
            WHERE id_pemasok='$id'";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil diperbarui!'); window.location='../api/pemasok.php';</script>";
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
              <h4 class="mb-0">edit pemasok: <?php echo $data['id_pemasok']; ?></h4>
              <a href="../api/pemasok.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">nama pemasok</label>
                <input type="text" name="Nama_pemasok" class="form-control" value="<?php echo $data['Nama_Pemasok']; ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">alamat</label>
                <input type="text" name="Alamat" class="form-control" value="<?php echo $data['Alamat']; ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">no kontak</label>
                <input type="text" name="NO_Kontak" class="form-control" value="<?php echo $data['No_Kontak']; ?>" required>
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